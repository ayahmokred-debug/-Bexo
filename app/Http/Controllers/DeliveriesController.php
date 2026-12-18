<?php

namespace App\Http\Controllers;

use App\Models\Delivery_representative;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Validation\ValidatesRequests;

class DeliveriesController extends Controller
{
    use ValidatesRequests;

    private function deleteImageIfExists($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function details(Delivery_representative $delivery)
    {
        return view('admin.deliveries.details', compact('delivery'));
    }
    
    public function index()
    {
        $deliveries = Delivery_representative::latest()->get();
        return view('admin.deliveries.index', compact('deliveries'));
    }

    public function create()
    {
        $user = auth()->user();
        return view('admin.deliveries.create', compact('user'));
    }
    public function store(Request $request)
    {
        $user = auth()->user();
        $existingDelivery = Delivery_representative::where('user_id', $user->id)
            ->where('added', false) 
            ->first();

        if ($existingDelivery) {
            session()->flash('flash_message', 'لديك بالفعل طلب انضمامك قيد المراجعة.');
            return redirect()->route('deliveries.show', $existingDelivery);
        }

        $this->validate(
            $request,
            [
                'first_name'       => 'required',
                'father_name'      => 'required',
                'GF_name'          => 'required',
                'surname'          => 'required',

                'gender'           => 'required',
                'phone'            => 'required',
                'email'            => 'required',

                'country'          => 'required',
                'city'             => 'required',
                'street'           => 'required',
                'note'             => 'nullable',
                'zip_code'         => 'nullable',

                'front_view'       => 'required|image|max:2048',
                'back_view'        => 'required|image|max:2048',


                'paypal_email'     => 'nullable',
                'payment_token'    => 'nullable',
                'kurimi_account'   => 'required',
                'jaip_account'     => 'nullable',
            ]
        );

        $delivery = new Delivery_representative;
        $delivery->user_id     = auth()->user()->id;
        $delivery->first_name  = auth()->user()->first_name;
        $delivery->father_name = auth()->user()->father_name;
        $delivery->GF_name     = auth()->user()->GF_name;
        $delivery->surname     = auth()->user()->surname;
        $delivery->gender      = auth()->user()->gender;
        $delivery->phone       = auth()->user()->phone;
        $delivery->email       = auth()->user()->email;
        $delivery->country     = auth()->user()->country;
        $delivery->city        = auth()->user()->city;
        $delivery->street      = auth()->user()->street;
        $delivery->note        = auth()->user()->note;
        $delivery->zip_code    = auth()->user()->zip_code;

        $delivery->paypal_email     = $request->paypal_email;
        $delivery->payment_token    = $request->payment_token;
        $delivery->kurimi_account   = $request->kurimi_account;
        $delivery->jaip_account     = $request->jaip_account;

        if ($request->hasFile('front_view')) {
            $delivery->front_view = $request->file('front_view')->store('DeliveryRepresentatives/frontViews', 'public');
        }

        if ($request->hasFile('back_view')) {
            $delivery->back_view = $request->file('back_view')->store('DeliveryRepresentatives/backViews', 'public');
        }

        $delivery->save();

        session()->flash('flash_message', 'تم تقديم طلبك بنجاح');
        return redirect(route('deliveries.show', $delivery));
    }

    public function show(Delivery_representative $delivery)
    {
        return view('admin.deliveries.show', compact('delivery'));
    }

    public function edit(Delivery_representative $delivery)
    {
        $user = auth()->user();

        return view('admin.deliveries.edit', compact('user', 'delivery'));
    }

    public function update(Request $request, Delivery_representative $delivery)
    {
        $this->validate(
            $request,
            [
                'first_name'       => 'required',
                'father_name'      => 'required',
                'GF_name'          => 'required',
                'surname'          => 'required',

                'gender'           => 'required',
                'phone'            => 'required',
                'email'            => 'required',

                'country'          => 'required',
                'city'             => 'required',
                'street'           => 'required',
                'note'             => 'nullable',
                'zip_code'         => 'nullable',

                'front_view'       => 'nullable|image|max:2048',
                'back_view'        => 'nullable|image|max:2048',


                'paypal_email'     => 'nullable',
                'payment_token'    => 'nullable',
                'kurimi_account'   => 'nullable',
                'jaip_account'     => 'nullable',
            ]
        );

        $delivery->user_id     = auth()->user()->id;
        $delivery->first_name  = auth()->user()->first_name;
        $delivery->father_name = auth()->user()->father_name;
        $delivery->GF_name     = auth()->user()->GF_name;
        $delivery->surname     = auth()->user()->surname;
        $delivery->gender      = auth()->user()->gender;
        $delivery->phone       = auth()->user()->phone;
        $delivery->email       = auth()->user()->email;
        $delivery->country     = auth()->user()->country;
        $delivery->city        = auth()->user()->city;
        $delivery->street      = auth()->user()->street;
        $delivery->note        = auth()->user()->note;
        $delivery->zip_code    = auth()->user()->zip_code;

        $delivery->paypal_email     = $request->paypal_email;
        $delivery->payment_token    = $request->payment_token;
        $delivery->kurimi_account   = $request->kurimi_account;
        $delivery->jaip_account     = $request->jaip_account;

        if ($request->hasFile('front_view')) {
            $this->deleteImageIfExists($delivery->front_view);

            $delivery->front_view = $request->file('front_view')->store('DeliveryRepresentatives/frontViews', 'public');
        }

        if ($request->hasFile('back_view')) {
            $this->deleteImageIfExists($delivery->back_view);
            $delivery->back_view = $request->file('back_view')->store('DeliveryRepresentatives/backViews', 'public');
        }

        $delivery->save();

        session()->flash('flash_message', 'تم تعديل بيانات الموصل بنجاح');
        return redirect(route('deliveries.show', $delivery));
    }

    public function destroy(Delivery_representative $delivery)
    {
        $this->deleteImageIfExists($delivery->front_view);
        $this->deleteImageIfExists($delivery->back_view);
        $delivery->delete();

        session()->flash('flash_message', 'تم حذف الموصل بنجاح');
        return redirect()->route('deliveries.index');
    }
}
