<?php

namespace App\Http\Controllers;

use App\Models\ShippingCompanies;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Validation\ValidatesRequests;

class ShippingcompaniesController extends Controller
{
    use ValidatesRequests;

    private function deleteImageIfExists($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function details(ShippingCompanies $company)
    {
        return view('admin.ShippingCompanies.details', compact('company'));
    }
    public function index()
    {
        $ShippingCompanies = ShippingCompanies::latest()->get();
        return view('admin.ShippingCompanies.index', compact('ShippingCompanies'));
    }

    public function create()
    {
        $user = auth()->user();
        return view('admin.ShippingCompanies.create', compact('user'));
    }
    public function store(Request $request)
    {
        $user = auth()->user();
        $existingcompany = ShippingCompanies::where('user_id', $user->id)
            ->where('added', false) 
            ->first();

        if ($existingcompany) {
            session()->flash('flash_message', 'لديك بالفعل طلب انضمام قيد المراجعة.');
            return redirect()->route('ShippingCompanies.show', $existingcompany);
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
        $company = new ShippingCompanies;
        $company->user_id     = auth()->user()->id;
        $company->first_name  = auth()->user()->first_name;
        $company->father_name = auth()->user()->father_name;
        $company->GF_name     = auth()->user()->GF_name;
        $company->surname     = auth()->user()->surname;
        $company->gender      = auth()->user()->gender;
        $company->phone       = auth()->user()->phone;
        $company->email       = auth()->user()->email;
        $company->country     = auth()->user()->country;
        $company->city        = auth()->user()->city;
        $company->street      = auth()->user()->street;
        $company->note        = auth()->user()->note;
        $company->zip_code    = auth()->user()->zip_code;

       

        $company->paypal_email     = $request->paypal_email;
        $company->payment_token    = $request->payment_token;
        $company->kurimi_account   = $request->kurimi_account;
        $company->jaip_account     = $request->jaip_account;

        if ($request->hasFile('front_view')) {
            $company->front_view = $request->file('front_view')->store('ShippingCompanies/frontViews', 'public');
        }

        if ($request->hasFile('back_view')) {
            $company->back_view = $request->file('back_view')->store('ShippingCompanies/backViews', 'public');
        }

        $company->save();

        session()->flash('flash_message', 'تم تقديم طلبك بنجاح');
        return redirect(route('ShippingCompanies.show', $company));
    }

    public function show(ShippingCompanies $company)
    {
        return view('admin.ShippingCompanies.show', compact('company'));
    }
    public function edit(ShippingCompanies $company)
    {
        $user = auth()->user();

        return view('admin.ShippingCompanies.edit', compact('user', 'company'));
    }
    public function update(Request $request, ShippingCompanies $company)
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

        $company->user_id     = auth()->user()->id;
        $company->first_name  = auth()->user()->first_name;
        $company->father_name = auth()->user()->father_name;
        $company->GF_name     = auth()->user()->GF_name;
        $company->surname     = auth()->user()->surname;
        $company->gender      = auth()->user()->gender;
        $company->phone       = auth()->user()->phone;
        $company->email       = auth()->user()->email;
        $company->country     = auth()->user()->country;
        $company->city        = auth()->user()->city;
        $company->street      = auth()->user()->street;
        $company->note        = auth()->user()->note;
        $company->zip_code    = auth()->user()->zip_code;

       

        $company->paypal_email     = $request->paypal_email;
        $company->payment_token    = $request->payment_token;
        $company->kurimi_account   = $request->kurimi_account;
        $company->jaip_account     = $request->jaip_account;


        if ($request->hasFile('front_view')) {
            $this->deleteImageIfExists($company->front_view);

            $company->front_view = $request->file('front_view')->store('ShippingCompanies/frontViews', 'public');
        }

        if ($request->hasFile('back_view')) {
            $this->deleteImageIfExists($company->back_view);
            $company->back_view = $request->file('back_view')->store('ShippingCompanies/backViews', 'public');
        }

        $company->save();


        session()->flash('flash_message', 'تم تعديل بيانات شركة الشحن بنجاح');
        return redirect(route('ShippingCompanies.show', $company));
    }
    public function destroy(ShippingCompanies $company)
    {
        $this->deleteImageIfExists($company->front_view);
        $this->deleteImageIfExists($company->back_view);
        $company->delete();

        session()->flash('flash_message', 'تم حذف شركة الشحن بنجاح');
        return redirect()->route('ShippingCompanies.index');
    }
}
