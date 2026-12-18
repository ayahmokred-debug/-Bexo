<?php

namespace App\Http\Controllers;

use App\Models\Offers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Validation\ValidatesRequests;

class OffersController extends Controller
{
    use ValidatesRequests;

    private function deleteImageIfExists($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function details(Offers $offer)
    {
        return view('admin.offers.details', compact('offer'));
    }

    public function index()
    {
        $offers = Offers::latest()->get();
        return view('admin.offers.index', compact('offers'));
    }

    public function create()
    {
        $user = auth()->user();
        return view('admin.offers.create', compact('user'));
    }

    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'product_id' => 'required',
                'seller_id'  => 'required',

                'discount'   => 'required',

                'offer_img' => 'required|image|max:2048',
            ]
        );

        $offer = new Offers;
        $offer->discount     = $request->discount;
        $product = Product::findOrFail($request->product_id);
        $offer->offer_price = $product->price - ($product->price * ($offer->discount / 100));
        $offer->product_id   = $request->product_id;
        $offer->seller_id    = $request->seller_id;

        if ($request->hasFile('offer_img')) {
            $offer->offer_img = $request->file('offer_img')->store('offers', 'public');
        }

        $offer->save();

        session()->flash('flash_message', 'تم إضافة العرض بنجاح');
        return redirect(route('offers.show', $offer));
    }

    public function show(Offers $offer)
    {
        return view('admin.offers.show', compact('offer'));
    }

    public function edit(Offers $offer)
    {
        $user = auth()->user();

        return view('admin.offers.edit', compact('user', 'offer'));
    }

    public function update(Request $request, Offers $offer)
    {
        $this->validate(
            $request,
            [
                'product_id' => 'required',
                'seller_id'  => 'required',

                'discount' => 'required|numeric|min:1|max:100',

                'offer_img' => 'nullable|image|max:2048',
            ]
        );
        $offer->discount     = $request->discount;
        $product = Product::findOrFail($request->product_id);
        $offer->offer_price = $product->price - ($product->price * ($offer->discount / 100));

        $offer->product_id   = $request->product_id;
        $offer->seller_id    = $request->seller_id;


        if ($request->hasFile('offer_img')) {
            $this->deleteImageIfExists($offer->offer_img);

            $offer->offer_img = $request->file('offer_img')->store('offers', 'public');
        }

        $offer->save();

        session()->flash('flash_message', 'تم تعديل بيانات العرض بنجاح');
        return redirect(route('offers.show', $offer));
    }
    
    public function destroy(Offers $offer)
    {
        $this->deleteImageIfExists($offer->offer_img);
        $offer->delete();

        session()->flash('flash_message', 'تم حذف العرض بنجاح');
        return redirect()->route('offers.index');
    }
}
