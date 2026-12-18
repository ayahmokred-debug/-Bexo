<?php

namespace App\Http\Controllers;

use App\Models\HoneyType;
use App\Models\Offers;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;

class HoneyController extends Controller
{
    use ValidatesRequests;
    public function allhoney()
    {
        $products = Product::whereIn('honey_type_id', HoneyType::pluck('id'))
            ->paginate(20);

        $offers = Offers::whereIn('product_id', $products->pluck('id'))
            ->get();

        $title = '';

        return view('honeyTypes.index', compact('products', 'offers', 'title'));
    }
    public function result(HoneyType $honey)
    {
     
        $products= $honey->products()->paginate(20);
        $offers = Offers::whereHas('product', function ($q) use ($honey) {
            $q->where('honey_type_id', $honey->id);
        })->get();
        $title= 'منتجات العسل التابعة لنوع : '. $honey->type;
        return view('gallery',compact('products','title', 'offers'));
    }

    public function list()
    {
        $typs= HoneyType::all()->sortBy('name');
        $title='أنواع العسل';
        return view('honeyTypes.index' ,compact('typs','title'));
    }

    public function search(Request $request)
    {
        $term = $request->term;

        $products = Product::whereNotNull('honey_type_id')
            ->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('benefits', 'like', "%{$term}%");
            })
            ->orWhereHas('honeyType', function ($q) use ($term) {
                $q->where('type', 'like', "%{$term}%");
            })
            ->paginate(20);
        $offers = Offers::whereHas('product', function ($q) use ($term) {
            $q->whereNotNull('honey_type_id')
                ->where(function ($q2) use ($term) {
                    $q2->where('name', 'like', "%{$term}%")
                        ->orWhere('benefits', 'like', "%{$term}%");
                })
                ->orWhereHas('honeyType', function ($q3) use ($term) {
                    $q3->where('type', 'like', "%{$term}%");
                });
        })->get();
        $title='نتائج البحث عن عسل : ' .$request->term;
        return view('honeyTypes.index' ,compact('products','title', 'offers'));
    }

    public function index() {
        $types=HoneyType::all();
        return view('admin.honeyTypes.index', compact('types'));
    }

    public function create() {
        return view('admin.honeyTypes.create');
    }

    public function store(Request $request) {
        $this->validate($request ,['name'=>'required']);
        $honey= new HoneyType;
        $honey->name=$request->name;
        $honey->description=$request->description;
        $honey->save();
        session()->flash('flash_message','تم إضافة نوع العسل  بنجاح');
        return redirect(route('honeyTypes.index'));

    }

    public function edit(HoneyType $honey){
        return view('admin.honeyTypes.edit', compact('honey'));
    }

    public function update(Request $request , HoneyType $honey){

        $this->validate($request ,['name'=>'required']);
       
        $honey->name=$request->name;
        $honey->description=$request->description;
        $honey->save();
        session()->flash('flash_message','تم تعديل نوع العسل بنجاح');
        return redirect(route('honeyTypes.index'));
    }
    
    public function destroy(HoneyType $honey){
        $honey->delete();
        session()->flash('flash_message','تم حذف نوع العسل بنجاح');
        return redirect(route('honeyTypes.index'));
    }
}


