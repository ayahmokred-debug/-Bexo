<?php

namespace App\Http\Controllers;

use App\Models\Purchases;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderMail;
use App\Models\Orders;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Stripe\Refund;
use Stripe\Stripe;


class PaymentController extends Controller
{
    private $provider;
    function __construct()
    {
        $this->provider = new PayPalClient;
        $this->provider->setApiCredentials(config('paypal'));
    }

    public function sentOrderMail($order, $user)
    {
        Mail::to($user->email)->send(new OrderMail($order, $user));
    }

    public function createPayment(Request $request)
    {
        $this->provider->setAccessToken(
            $this->provider->getAccessToken()
        );
        $data = json_decode($request->getContent(), true);
        $products = User::find($data['userId'])->productsInCart;
        $total = 0;

        foreach ($products as $product) {
            $total += $product->price * $product->pivot->quantity;
        }
        $order = $this->provider->createOrder([
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'amount' => [
                        'currency_code' => "USD",
                        'value' => $total
                    ],
                    'description' => 'Order Description'
                ]
            ],
        ]);

        return response()->json($order);
    }
    public function executePayment(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $result = $this->provider->capturePaymentOrder($data['orderId']);

        if ($result['status'] === 'COMPLETED') {

            $captureId = $result['purchase_units'][0]['payments']['captures'][0]['id'];

            $user = User::find($data['userId']);
            $products = $user->productsInCart;
            $total = 0;

            foreach ($products as $product) {
                $total += $product->price * $product->pivot->quantity;
            }

            $order = Orders::create([
                'user_id' => $user->id,
                'total' => $total,
                'payment_method' => 'paypal',
                'paypal_capture_id' => $captureId,
            ]);

            $this->sentOrderMail($order, $user);

            foreach ($products as $product) {
                $productPrice = $product->price;
                $purchaseTime = Carbon::now();
                $user->productsInCart()->updateExistingPivot($product->id, ['bought' => true, 'price' => $productPrice, 'created_at' => $purchaseTime]);
                $product->save();
            }
            return response()->json([
                'status' => 'success'
            ]);
        }
        return response()->json([
            'status' => 'error',
            'message' => 'فشلت عملية الدفع'
        ], 400);
    }
    public function refund($id)
    {
        $order = Orders::findOrFail($id);
        if ($order->refund_status === 'refunded') {
            return back()->with('error', 'تم استرداد هذا المبلغ مسبقاً.');
        }

        $refund = $this->provider->refundCapturedPayment($order->paypal_capture_id, [
            'amount' => [
                'value' => $order->total,
                'currency_code' => 'USD'
            ]
        ]);

        if (isset($refund['status']) && $refund['status'] === 'COMPLETED') {

            $order->refund_status = 'refunded';
            $order->refunded_amount = $order->total;
            $order->save();

            return back()->with('success', 'تم استرداد المبلغ بنجاح.');
        }

        return back()->with('error', 'فشلت عملية الاسترداد.');
    }

    public function creditCheckout(Request $request)
    {
        $intent = auth()->user()->createSetupIntent();
        $userId = auth()->user()->id;
        $products = User::find($userId)->productsInCart;
        $total = 0;
        foreach ($products as $product) {
            $total += $product->price * $product->pivot->quantity;
        }

        return view('credit.checkout', compact('intent', 'total'));
    }
    public function purchase(Request $request)
    {
        $user = $request->user();
        $products = $user->productsInCart;

        $total = 0;
        foreach ($products as $product) {
            $total += $product->price * $product->pivot->quantity;
        }

        Orders::create([
            'user_id' => $user->id,
            'total' => $total,
            'payment_method' => 'stripe',
            'refund_status' => 'not_refunded',
        ]);

        foreach ($products as $product) {
            $user->productsInCart()->updateExistingPivot(
                $product->id,
                ['bought' => true]
            );
        }

        return redirect('/cart')->with('toast_success', 'تمت عملية الشراء بنجاح');
    }

    public function refundCard($orderId)
    {
        $order = Orders::findOrFail($orderId);

        if ($order->refund_status === 'refunded') {
            return back()->with('error', 'تم استرداد هذا المبلغ مسبقاً.');
        }
        if ($order->payment_method !== 'stripe' || !$order->stripe_charge_id) {
            return back()->with('error', 'لا يوجد عملية دفع بالبطاقة لهذه الطلبية.');
        }

        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $refund = Refund::create([
                'charge' => $order->stripe_charge_id,
                'amount' => intval(round($order->total * 100)),
            ]);

            $order->refund_status = 'refunded';
            $order->refunded_amount = $order->total;
            $order->save();

            return back()->with('success', 'تم استرداد المبلغ من البطاقة بنجاح.');
        } catch (\Exception $e) {
            return back()->with('error', 'خطأ أثناء الاسترداد: ' . $e->getMessage());
        }
    }

    public function myProduct()
    {
        $userId = auth()->user()->id;
        $myProducts = User::find($userId)->userProduct;
        return view('product.myProduct', compact('myProducts'));
    }

    public function allProduct()
    {
        $allProducts = Purchases::with(['user', 'product'])->where('bought', true)->get();
        return view('admin.products.allProduct', compact('allProducts'));
    }
}
