<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function homepage()
    {
        return view('store.homepage');
    }

    public function products(Request $request)
    {
        $query = Product::with(['images', 'coffeeType', 'honeyType', 'agroProduct', 'seller', 'Productratings']);

        if ($request->has('search') && !empty($request->search)) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && !empty($request->category)) {
            switch ($request->category) {
                case 'coffee':
                    $query->whereNotNull('coffee_type_id');
                    break;
                case 'honey':
                    $query->whereNotNull('honey_type_id');
                    break;
                case 'agricultural':
                    $query->whereNotNull('agro_product_id');
                    break;
            }
        }

        $products = $query->paginate(12);

        return view('store.products', compact('products'));
    }

    public function productDetails(Product $product)
    {
        $product->load(['images', 'coffeeType', 'honeyType', 'agroProduct', 'seller', 'Productratings.user']);

        return view('store.product-details', compact('product'));
    }
}
