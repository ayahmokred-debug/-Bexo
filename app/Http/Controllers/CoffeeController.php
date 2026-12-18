<?php

namespace App\Http\Controllers;

use App\Models\CoffeeType;
use App\Models\Offers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;

class CoffeeController extends Controller
{
    use ValidatesRequests;
    public function allcoffee()
    {
        $products = Product::whereIn('coffee_type_id', CoffeeType::pluck('id'))
            ->paginate(20);

        $offers = Offers::whereIn('product_id', $products->pluck('id'))
            ->get();

        $title = '';

        return view('coffeeTypes.index', compact('products', 'offers', 'title'));
    }
    public function result(CoffeeType $coffee)
    {
        $products= $coffee->products()->paginate(20);
        $offers = Offers::whereHas('product', function ($q) use ($coffee) {
            $q->where('coffee_type_id', $coffee->id);
        })->get();
        $title= 'منتجات القهوة التابعة لنوع : '. $coffee->type;
        return view('gallery',compact('products','title', 'offers'));
    }
    public function list()
    {
        $types= CoffeeType::all()->sortBy('name');
        $title='أنواع القهوة ';
        return view('coffeeTypes.index' ,compact('types','title'));
    }
    public function search(Request $request)
    {
        $term = $request->term;

        $products = Product::whereNotNull('coffee_type_id')
            ->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('benefits', 'like', "%{$term}%");
            })
            ->orWhereHas('coffeeType', function ($q) use ($term) {
                $q->where('type', 'like', "%{$term}%");
            })
            ->paginate(20);
        $offers = Offers::whereHas('product', function ($q) use ($term) {
            $q->whereNotNull('coffee_type_id')
                ->where(function ($q2) use ($term) {
                    $q2->where('name', 'like', "%{$term}%")
                        ->orWhere('benefits', 'like', "%{$term}%");
                })
                ->orWhereHas('coffeeType', function ($q3) use ($term) {
                    $q3->where('type', 'like', "%{$term}%");
                });
        })->get();
        $title='نتائج البحث عن قهوة  : ' .$request->term;
        return view('coffeeTypes.index' ,compact('products','title', 'offers'));
    }
    public function index() {
        $types=CoffeeType::all();
        return view('admin.coffeeTypes.index', compact('types'));
    }
    public function create() {
        return view('admin.coffeeTypes.create');
    }
    public function store(Request $request) {
        $this->validate($request ,['name'=>'required']);
        $coffee= new CoffeeType;
        $coffee->name=$request->name;
        $coffee->description=$request->description;
        $coffee->save();
        session()->flash('flash_message','تم إضافة نوع القهوة  بنجاح');
        return redirect(route('coffeeTypes.index'));

    }
    public function edit(CoffeeType $coffee){
        return view('admin.coffeeTypes.edit', compact('coffee'));
    }
    public function update(Request $request , CoffeeType $coffee){

        $this->validate($request ,['name'=>'required']);
       
        $coffee->name=$request->name;
        $coffee->description=$request->description;
        $coffee->save();
        session()->flash('flash_message','تم تعديل نوع القهوة بنجاح');
        return redirect(route('coffeeTypes.index'));
    }
    public function destroy(CoffeeType $coffee){
        $coffee->delete();
        session()->flash('flash_message','تم حذف نوع القهوة بنجاح');
        return redirect(route('coffeeTypes.index'));
    }
}
