<?php

namespace App\Http\Controllers;

use App\Models\AgroProduct;
use App\Models\Coffee_Type;
use App\Models\Deliveries;
use App\Models\Delivery_representative;
use App\Models\Honey_Type;
use App\Models\Product;
use App\Models\Purchases;
use App\Models\Seller;
use App\Models\Shipping;
use App\Models\ShippingCompanies;
use App\Models\User;
use App\Notifications\ApplicationStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{

    private function deleteImageIfExists($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public function index()
    {
        $users                    = User::count();
        $products                 = Product::count();
        $sellers                  = Seller::count();
        $deliveries               = Deliveries::count();
        $honey_types              = Honey_Type::count();
        $coffee_types             = Coffee_Type::count();
        $agroProduct              = AgroProduct::count();
        $purchases                = Purchases::count();
        $Delivery_representatives = Delivery_representative::count();
        $shippings                = Shipping::count();
        $shippingcompanies        = ShippingCompanies::count();

        return view('admin.index', compact('users', 'products', 'sellers', 'deliveries', 'honey_types', 'coffee_types', 'agroProduct', 'purchases', 'Delivery_representatives', 'shippings', 'shippingcompanies'));
    }

    public function approveSeller($id)
    {
        $seller = Seller::findOrFail($id);
        $seller->added = true;
        $seller->save();
        if ($seller->user) {
            $seller->user->admin_level = 1;
            $seller->user->save();
            $seller->user->notify(new ApplicationStatusNotification('approved', 'seller'));
        }

        session()->flash('flash_message', ' تم قبول التاجر بنجاح');
        return redirect()->route('admin.sellers.index');
    }

    public function rejectSeller($id)
    {

        $seller = Seller::findOrFail($id);
        $user = $seller->user;
        $this->deleteImageIfExists($seller->brand_photo);
        $this->deleteImageIfExists($seller->front_view);
        $this->deleteImageIfExists($seller->back_view);
        $seller->delete();
        if ($user) {
            $user->notify(new ApplicationStatusNotification('rejected', 'seller'));
        }
        session()->flash('flash_message', ' تم رفض التاجر');
        return redirect()->route('admin.sellers.index');
    }

    public function approveShippingCompanies($id)
    {
        $company = ShippingCompanies::findOrFail($id);
        $company->added = true;
        $company->save();
        if ($company->user) {
            $company->user->admin_level = 2;
            $company->user->save();
            $company->user->notify(new ApplicationStatusNotification('approved', 'company'));
        }

        session()->flash('flash_message', ' تم قبول شركة الشحن بنجاح');
        return redirect()->route('admin.sellers.index');
    }

    public function rejectShippingCompanies($id)
    {

        $company = ShippingCompanies::findOrFail($id);
        $user = $company->user;
        $this->deleteImageIfExists($company->brand_photo);
        $this->deleteImageIfExists($company->front_view);
        $this->deleteImageIfExists($company->back_view);
        $company->delete();
        if ($user) {
            $user->notify(new ApplicationStatusNotification('rejected', 'company'));
        }
        session()->flash('flash_message', ' تم رفض شركة الشحن');
        return redirect()->route('admin.sellers.index');
    }

    public function approveDeliveryRepresentative($id)
    {
        $delivery = Delivery_representative::findOrFail($id);
        $delivery->added = true;
        $delivery->save();
        if ($delivery->user) {
            $delivery->user->admin_level = 3;
            $delivery->user->save();
            $delivery->user->notify(new ApplicationStatusNotification('approved', 'delivery'));
        }
        session()->flash('flash_message', ' تم قبول الموصل بنجاح');
        return redirect()->route('admin.deliveries.index');
    }

    public function rejectDeliveryRepresentative($id)
    {
        $delivery = Delivery_representative::findOrFail($id);
        $user = $delivery->user;
        $this->deleteImageIfExists($delivery->front_view);
        $this->deleteImageIfExists($delivery->back_view);
        $delivery->delete();
        if ($user) {
            $user->notify(new ApplicationStatusNotification('rejected', 'delivery'));
        }

        session()->flash('flash_message', ' تم رفض الموصل');
        return redirect()->route('admin.deliveries.index');
    }

    public function purchases()
    {
        $purchases = Purchases::with('user')->paginate(20);
        return view('admin.purchases', compact('purchases'));
    }

    public function purchaseShow(Purchases $purchase)
    {
        $purchase->load('user', 'items.product');
        return view('admin.purchase-details', compact('purchase'));
    }
}
