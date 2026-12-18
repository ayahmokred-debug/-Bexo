<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct()
    {
        //
    }
    public function addToCart(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);
        $product = Product::find($request->id);
        
        if (auth()->user()->ProductsInCart->contains($product)) {
            $newQuantity = $request->quantity + auth()->user()->ProductsInCart()->where('product_id', $product->id)->first()->pivot->quantity;
            if ($newQuantity > $product->quantity) {
                return response()->json([
                    'message' => 'عذرًا، تجاوزت الكمية المتوفرة. أقصى كمية مسموحة هي ' .
                        ($product->quantity - auth()->user()
                            ->ProductsInCart()
                            ->where('product_id', $product->id)
                            ->first()
                            ->pivot
                            ->quantity)
                ], 422);
            } else {
                auth()->user()->ProductsInCart()->updateExistingPivot($product->id, ['quantity' => $newQuantity]);
            }
        } else {
            auth()->user()->ProductsInCart()->attach($request->id, ['quantity' => $request->quantity]);
        }
        $cartCount  = auth()->user()->ProductsInCart()->count();
        return response()->json(['product' => $cartCount]);
    }
    public function viewCart()
    {
        $items = auth()->user()->ProductsInCart;
        $total = $items->sum(function ($item) {
            return $item->pivot->quantity * $item->price;
        });

        return view('cart', compact('items', 'total'));
    }
    public function removeOne(Product $product)
    {
        $oldQuntity = auth()->user()->ProductsInCart()->where('product_id', $product->id)->first()->pivot->quantity;
        if ($oldQuntity > 1) {
            auth()->user()->ProductsInCart()->updateExistingPivot($product->id, ['quantity' => --$oldQuntity]);
        } else {
            auth()->user()->ProductsInCart()->detach($product->id);
        }
        return redirect()->back();
    }
    public function removeAll(Product $product)
    {
        auth()->user()->ProductsInCart()->detach($product->id);
        return redirect()->back();
    }
}
