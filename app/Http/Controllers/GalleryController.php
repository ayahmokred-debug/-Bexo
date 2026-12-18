<?php

namespace App\Http\Controllers;

use App\Models\Offers;
use App\Models\Product;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $offers= Offers::all();
        $products = Product::with('images', 'agroProduct', 'honeyType', 'coffeeType')
            ->paginate(24);
        $title = '';
        return view('gallery', compact('offers','products', 'title'));
    }
    
    public function search(Request $request)
    {
        $term = $request->term;
        $offers = Offers::whereHas('product', function ($q) use ($term) {
            $q->where(function ($q2) use ($term) {
                $q2->where('name', 'like', "%{$term}%")
                    ->orWhere('benefits', 'like', "%{$term}%");
            })
                ->orWhereHas('coffeeType', function ($q3) use ($term) {
                    $q3->where('type', 'like', "%{$term}%");
                });
        })->paginate(20);
        $products = Product::query()
            ->where('name', 'like', "%$term%")

            ->orWhereHas('honeyType', function ($q) use ($term) {
                $q->where('type', 'like', "%$term%");
            })

            ->orWhereHas('coffeeType', function ($q) use ($term) {
                $q->where('type', 'like', "%$term%");
            })

          ->orWhereHas('agroProduct', function ($q) use ($term) {
                $q->where('name', 'like', "%$term%");
            })

            ->paginate(20);
            
        $title = 'نتائج البحث عن : ' . $request->term;
        return view('gallery', compact('products', 'title', 'offers'));
    }
}
