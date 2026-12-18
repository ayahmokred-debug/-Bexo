<?php

namespace App\Http\Controllers;

use App\Models\AgroProduct;
use App\Models\Offers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Stripe\Service\Climate\ProductService;

class AgroProductController extends Controller
{
    use ValidatesRequests;
    public function allAgro()
    {
        $products = Product::whereIn('agro_product_id', AgroProduct::pluck('id'))
            ->paginate(20);

        $offers = Offers::whereIn('product_id', $products->pluck('id'))
            ->get();

        $title = '';

        return view('agroproducts.index', compact('products', 'offers', 'title'));
    }
    public function result(AgroProduct $agroProduct)
    {

        $products = $agroProduct->products()->paginate(20);
        $offers = Offers::whereHas('product', function ($q) use ($agroProduct) {
            $q->where('agro_product_id', $agroProduct->id);
        })->get();
        $title = 'المنتجات التابعة لنوع : ' . $agroProduct->type;
        return view('gallery', compact('products', 'title', 'offers'));
    }
    public function list()
    {
        $types = AgroProduct::all()->sortBy('name');
        $title = 'أنواع المنتجات';
        return view('agroproducts.index', compact('types', 'title'));
    }
    public function search(Request $request)
    {
        $term = $request->term;

        $products = Product::whereNotNull('agro_product_id')
            ->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('benefits', 'like', "%{$term}%");
            })
            ->orWhereHas('agroProduct', function ($q) use ($term) {
                $q->where('type', 'like', "%{$term}%");
            })
            ->paginate(20);
        $offers = Offers::whereHas('product', function ($q) use ($term) {
            $q->whereNotNull('agro_product_id')
                ->where(function ($q2) use ($term) {
                    $q2->where('name', 'like', "%{$term}%")
                        ->orWhere('benefits', 'like', "%{$term}%");
                })
                ->orWhereHas('agroProduct', function ($q3) use ($term) {
                    $q3->where('type', 'like', "%{$term}%");
                });
        })->get();
        $title = 'نتائج البحث عن منتج : ' . $request->term;
        return view('agroproducts.index', compact('products', 'title', 'offers'));
    }
    public function index()
    {
        $types = AgroProduct::all();
        return view('admin.agroproducts.index', compact('types'));
    }
    public function create()
    {
        return view('admin.agroproducts.create');
    }
    public function store(Request $request)
    {
        $this->validate($request, ['name' => 'required']);
        $product = new AgroProduct;
        $product->name = $request->name;
        $product->description = $request->description;
        $product->save();
        session()->flash('flash_message', 'تم إضافة نوع المنتج  بنجاح');
        return redirect(route('agroproducts.index'));
    }
    public function edit(AgroProduct $product)
    {
        return view('admin.agroproducts.edit', compact('product'));
    }
    public function update(Request $request, AgroProduct $product)
    {

        $this->validate($request, ['name' => 'required']);

        $product->name = $request->name;
        $product->description = $request->description;
        $product->save();
        session()->flash('flash_message', 'تم تعديل نوع المنتج بنجاح');
        return redirect(route('agroproducts.index'));
    }
    public function destroy(AgroProduct $product)
    {
        $product->delete();
        session()->flash('flash_message', 'تم حذف نوع المنتج بنجاح');
        return redirect(route('agroproducts.index'));
    }
}
