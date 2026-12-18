<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use App\Models\Seller_types;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;

class SellersController extends Controller
{
    use ValidatesRequests;

    private function deleteImageIfExists($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function details(Seller $seller)
    {
        return view('admin.sellers.details', compact('seller'));
    }
    public function index()
    {
        $sellers = Seller::all();
        return view('admin.sellers.index', compact('sellers'));
    }

    public function create()
    {
        $user = auth()->user();
        $type = Seller_types::all();
        return view('admin.sellers.create', compact('user', 'type'));
    }
    public function store(Request $request)
    {
        $user = auth()->user();
        $existingSeller = Seller::where('user_id', $user->id)
            ->where('added', false) 
            ->first();

        if ($existingSeller) {
            session()->flash('flash_message', 'لديك بالفعل طلب انضمام قيد المراجعة.');
            return redirect()->route('sellers.show', $existingSeller);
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

                'business_account' => 'required',

                'brand_name'       => 'required',
                'brand_photo'      => 'required|image|max:2048',

                'front_view'       => 'required|image|max:2048',
                'back_view'        => 'required|image|max:2048',


                'PayPal_email'     => 'nullable',
                'Payment_token'    => 'nullable',
                'Kurimi_account'   => 'required',
            ]
        );

        $seller = new Seller;
        $seller->user_id     = auth()->user()->id;
        $seller->first_name  = auth()->user()->first_name;
        $seller->father_name = auth()->user()->father_name;
        $seller->GF_name     = auth()->user()->GF_name;
        $seller->surname     = auth()->user()->surname;
        $seller->gender      = auth()->user()->gender;
        $seller->phone       = auth()->user()->phone;
        $seller->email       = auth()->user()->email;
        $seller->country     = auth()->user()->country;
        $seller->city        = auth()->user()->city;
        $seller->street      = auth()->user()->street;
        $seller->note        = auth()->user()->note;
        $seller->zip_code    = auth()->user()->zip_code;

        $seller->business_account = $request->business_account;
        $seller->brand_name       = $request->brand_name;

        $seller->PayPal_email     = $request->PayPal_email;
        $seller->Payment_token    = $request->Payment_token;
        $seller->Kurimi_account   = $request->Kurimi_account;
        $seller->Jaip_account     = $request->Jaip_account;

        if ($request->hasFile('brand_photo')) {
            $seller->brand_photo = $request->file('brand_photo')->store('sellers/brandPhotos', 'public');
        }

        if ($request->hasFile('front_view')) {
            $seller->front_view = $request->file('front_view')->store('sellers/frontViews', 'public');
        }

        if ($request->hasFile('back_view')) {
            $seller->back_view = $request->file('back_view')->store('sellers/backViews', 'public');
        }

        $seller->save();
        $seller->types()->attach($request->types);

        session()->flash('flash_message', 'تم تقديم طلبك بنجاح');
        return redirect(route('sellers.show', $seller));
    }

    public function show(Seller $seller)
    {
        return view('admin.sellers.show', compact('seller'));
    }
    public function edit(Seller $seller)
    {
        $user = auth()->user();
        $type = Seller_types::all();

        return view('admin.sellers.edit', compact('user', 'type', 'seller'));
    }
    public function update(Request $request, Seller $seller)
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

                'business_account' => 'required',

                'brand_name'       => 'required',
                'brand_photo'      => 'nullable|image|max:2048',

                'front_view'       => 'nullable|image|max:2048',
                'back_view'        => 'nullable|image|max:2048',


                'PayPal_email'     => 'nullable',
                'Payment_token'    => 'nullable',
                'Kurimi_account'   => 'nullable',
                'Jaip_account'     => 'nullable',
            ]
        );

        $seller->user_id     = auth()->user()->id;
        $seller->first_name  = auth()->user()->first_name;
        $seller->father_name = auth()->user()->father_name;
        $seller->GF_name     = auth()->user()->GF_name;
        $seller->surname     = auth()->user()->surname;
        $seller->gender      = auth()->user()->gender;
        $seller->phone       = auth()->user()->phone;
        $seller->email       = auth()->user()->email;
        $seller->country     = auth()->user()->country;
        $seller->city        = auth()->user()->city;
        $seller->street      = auth()->user()->street;
        $seller->note        = auth()->user()->note;
        $seller->zip_code    = auth()->user()->zip_code;

        $seller->business_account = $request->business_account;
        $seller->brand_name       = $request->brand_name;

        $seller->PayPal_email     = $request->PayPal_email;
        $seller->Payment_token    = $request->Payment_token;
        $seller->Kurimi_account   = $request->Kurimi_account;
        $seller->Jaip_account     = $request->Jaip_account;

        if ($request->hasFile('brand_photo')) {
            $this->deleteImageIfExists($seller->brand_photo);

            $seller->brand_photo = $request->file('brand_photo')->store('sellers/brandPhotos', 'public');
        }

        if ($request->hasFile('front_view')) {
            $this->deleteImageIfExists($seller->front_view);

            $seller->front_view = $request->file('front_view')->store('sellers/frontViews', 'public');
        }

        if ($request->hasFile('back_view')) {
            $this->deleteImageIfExists($seller->back_view);
            $seller->back_view = $request->file('back_view')->store('sellers/backViews', 'public');
        }

        $seller->save();
        $seller->types()->sync($request->types);


        session()->flash('flash_message', 'تم تعديل بيانات التاجر بنجاح');
        return redirect(route('sellers.show', $seller));
    }

    public function destroy(Seller $seller)
    {
        $this->deleteImageIfExists($seller->brand_photo);
        $this->deleteImageIfExists($seller->front_view);
        $this->deleteImageIfExists($seller->back_view);
        $seller->delete();

        session()->flash('flash_message', 'تم حذف التاجر بنجاح');
        return redirect()->route('sellers.index');
    }
}
