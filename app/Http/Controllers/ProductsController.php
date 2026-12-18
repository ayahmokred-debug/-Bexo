<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\AgroProduct;
use App\Models\CoffeeType;
use App\Models\HoneyType;
use App\Models\priceRating;
use App\Models\Product;
use App\Models\ProductImages;
use App\Models\ProductRatings;
use App\Models\QualityRating;
use App\Models\Seller;
use App\Models\Seller_types;
use App\Models\TasteRating;
use App\Models\User;
use App\Rules\NoBadWords;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;

class ProductsController extends Controller
{
    use ValidatesRequests;
    use ImageUploadTrait;

    public function details(Product $product)
    {
        $product->load('images');
        $productfind = NULL;

        if (Auth::check()) {
            $productfind = auth()->user()->rateproduct()->where('product_id', $product->id)->first();
        }
        
        $ratersCount = $product->Productratings()->count();
        $totalUsers  = User::count();

        $ratersPercentage = 0;

        if ($totalUsers > 0) {
            $ratersPercentage = ($ratersCount / $totalUsers) * 100;
        }

        $offer_price = $product->price - ($product->price * ($product->discount / 100));
        return view('product.details', compact('product', 'productfind', 'offer_price', 'ratersPercentage'));
    }
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $coffeeType = CoffeeType::all();
        $honeyType = HoneyType::all();
        $agroProduct = AgroProduct::all();
        $seller_type = Seller_types::all();
        $sellers = Seller::all();

        return view('admin.product.create', compact('coffeeType', 'honeyType', 'agroProduct', 'seller_type', 'sellers'));
    }

    public function store(StoreProductRequest $request)
    {
        $this->validate(
            $request,
            [
                'name'              => 'required',

                'honey_type_id'     => 'nullable',
                'coffee_type_id'    => 'nullable',
                'agro_products_id'  => 'nullable',

                'video'             => 'required|file|mimetypes:video/mp4,video/webm,video/quicktime|max:51200',

                'product_seller'    => 'required',
                'certificates'      => 'required',
                'tests'             => 'required',

                'production_date'   => 'date|required',
                'expiry_date'       => 'date|required|after:production_date',

                'benefits'          => 'required',
                'warnings'          => 'required',
                'ntritional_values' => 'required',
                'additional_detils' => 'nullable',

                'product_weight'    => 'numeric|required',

                'quantity'          => 'required',
                'price'             => 'numeric|required',
                'discount'          => 'numeric|nullable',

                'media.*'           => 'nullable|file|max:10240',
            ],
            [
                'production_date.required' => 'تاريخ الإنتاج مطلوب.',
                'production_date.date'     => 'يجب أن يكون تاريخ الإنتاج صالحًا.',
                'expiry_date.required'     => 'تاريخ الانتهاء مطلوب.',
                'expiry_date.date'         => 'يجب أن يكون تاريخ الانتهاء صالحًا.',
                'expiry_date.after'        => 'يجب أن يكون تاريخ الانتهاء بعد تاريخ الإنتاج.',
                'video.required'           => 'يجب رفع فيديو للمنتج.',
                'video.mimetypes'          => 'يُسمح فقط برفع فيديوهات بصيغ mp4 أو webm أو mov.',
                'video.max'                => 'يجب ألا يتجاوز حجم الفيديو 50 ميغابايت.',
            ]
        );

        $product = new Product;

        $product->name = $request->name;

        $product->honey_type_id = $request->honey_type_id;
        $product->coffee_type_id = $request->coffee_type_id;
        $product->agro_products_id = $request->agro_products_id;

        $product->product_seller = $request->product_seller;
        $product->certificates = $request->certificates;
        $product->tests = $request->tests;

        $product->production_date = $request->production_date;
        $product->expiry_date = $request->expiry_date;

        $product->benefits = $request->benefits;
        $product->warnings = $request->warnings;
        $product->ntritional_values = $request->ntritional_values;
        $product->additional_detils = $request->additional_detils;

        $product->product_weight = $request->product_weight;
        $product->quantity = $request->quantity;

        $product->price = $request->price;
        $product->discount = $request->discount;

        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $video_name = time() . '-' . $video->getClientOriginalName();
            $video->storeAs('public/product/videos/', $video_name);
            $product->video = 'product/videos/' . $video_name;
        }
        $product->save();

        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $extension = strtolower($file->getClientOriginalExtension());

                if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $path = $this->uploadImage($file);

                    ProductImages::create([
                        'product_id' => $product->id,
                        'path'       => $path,
                        'type'       => 'image',
                    ]);
                } elseif (in_array($extension, ['mp4', 'webm', 'mov'])) {
                    $video_name = time() . '-' . $file->getClientOriginalName();
                    $file->storeAs('public/product/videos/', $video_name);

                    ProductImages::create([
                        'product_id' => $product->id,
                        'path'       => 'product/videos/' . $video_name,
                        'type'       => 'video',
                    ]);
                }
            }
        }

        session()->flash('flash_message', 'تمت إضافة المنتج بنجاح');
        return redirect(route('products.show', $product));
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $coffeeType = CoffeeType::all();
        $honeyType = HoneyType::all();
        $agroProduct = AgroProduct::all();
        $seller_type = Seller_types::all();
        $sellers = Seller::all();

        return view('admin.product.edit', compact('coffeeType', 'honeyType', 'agroProduct', 'seller_type', 'sellers'));
    }
    public function update(StoreProductRequest $request, Product $product)
    {
        $this->validate(
            $request,
            [
                'name'              => 'required',

                'honey_type_id'     => 'nullable',
                'coffee_type_id'    => 'nullable',
                'agro_products_id'  => 'nullable',

                'video'             => ($product->video ? 'nullable' : 'required') . '|file|mimetypes:video/mp4,video/webm,video/quicktime|max:51200',

                'product_seller'    => 'required',
                'certificates'      => 'required',
                'tests'             => 'required',

                'production_date'   => 'date|required',
                'expiry_date'       => 'date|required|after:production_date',

                'benefits'          => 'required',
                'warnings'          => 'required',
                'ntritional_values' => 'required',
                'additional_detils' => 'nullable',

                'product_weight'    => 'numeric|required',

                'quantity'          => 'required',
                'price'             => 'numeric|required',
                'discount'          => 'numeric|nullable',

                'media.*'           => 'nullable|file|max:10240',
                'delete_old_media'  => 'nullable|boolean',
            ],
            [
                'production_date.required' => 'تاريخ الإنتاج مطلوب.',
                'production_date.date'     => 'يجب أن يكون تاريخ الإنتاج صالحًا.',
                'expiry_date.required'     => 'تاريخ الانتهاء مطلوب.',
                'expiry_date.date'         => 'يجب أن يكون تاريخ الانتهاء صالحًا.',
                'expiry_date.after'        => 'يجب أن يكون تاريخ الانتهاء بعد تاريخ الإنتاج.',
                'video.required'           => 'يجب رفع فيديو للمنتج.',
                'video.mimetypes'          => 'يُسمح فقط برفع فيديوهات بصيغ mp4 أو webm أو mov.',
                'video.max'                => 'يجب ألا يتجاوز حجم الفيديو 50 ميغابايت.',

            ]
        );

        $product->name = $request->name;

        $product->honey_type_id = $request->honey_type_id;
        $product->coffee_type_id = $request->coffee_type_id;
        $product->agro_products_id = $request->agro_products_id;

        $product->product_seller = $request->product_seller;
        $product->certificates = $request->certificates;
        $product->tests = $request->tests;

        $product->production_date = $request->production_date;
        $product->expiry_date = $request->expiry_date;

        $product->benefits = $request->benefits;
        $product->warnings = $request->warnings;
        $product->ntritional_values = $request->ntritional_values;
        $product->additional_detils = $request->additional_detils;

        $product->product_weight = $request->product_weight;
        $product->quantity = $request->quantity;

        $product->price = $request->price;
        $product->discount = $request->discount;

        if ($request->hasFile('video')) {
            Storage::disk('public')->delete($product->video);
            $video = $request->file('video');
            $video_name = time() . '-' . $video->getClientOriginalName();
            $video->storeAs('public/product/videos/', $video_name);
            $product->video = 'product/videos/' . $video_name;
        }

        $product->save();

        if ($request->boolean('delete_old_media')) {
            foreach ($product->images as $media) {
                Storage::delete('public/' . $media->path);
                $media->delete();
            }
        }

        if ($request->hasFile('media')) {
            foreach ($request->file('media') as $file) {
                $extension = strtolower($file->getClientOriginalExtension());

                if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $path = $this->uploadImage($file);

                    ProductImages::create([
                        'product_id' => $product->id,
                        'path'       => $path,
                        'type'       => 'image',
                    ]);
                } elseif (in_array($extension, ['mp4', 'webm', 'mov'])) {
                    $video_name = time() . '-' . $file->getClientOriginalName();
                    $file->storeAs('public/product/videos/', $video_name);

                    ProductImages::create([
                        'product_id' => $product->id,
                        'path'       => 'product/videos/' . $video_name,
                        'type'       => 'video',
                    ]);
                }
            }
        }

        session()->flash('flash_message', 'تمت تعديل بيانات المنتج بنجاح');
        return redirect(route('products.show', $product));
    }
    public function destroy(Product $product)
    {

        foreach ($product->images as $media) {
            Storage::delete('public/' . $media->path);
        }
        $product->delete();

        session()->flash('flash_message', 'تم حذف المنتج بنجاح');
        return redirect(route('products.index'));
    }
    public function rateProduct(Product $product, Request $request)
    {
        $request->validate([
            'value' => 'required|integer|min:1|max:5',
            'comment' => ['nullable', 'string', 'max:500', new NoBadWords],
        ]);

        if (auth()->user()->rated($product)) {
            $rating = ProductRatings::where(['user_id' => auth()->user()->id, 'product_id' => $product->id])->first();
            $rating->value = $request->value;
            $rating->comment = $request->comment;
            $rating->save();
        } else {
            $rating = new ProductRatings;
            $rating->user_id = auth()->user()->id;
            $rating->product_id = $product->id;
            $rating->value = $request->value;
            $rating->comment = $request->comment;

            $rating->save();
        }

        return back()->with('rating_success', 'شكراً لتقييمك');
    }
    private function rate(Product $product, Request $request, $modelClass, $relationMethod)
    {
        $request->validate([
            'value' => 'required|integer|min:1|max:1',
        ]);

        if (auth()->user()->$relationMethod($product)) {
            $rating = $modelClass::where([
                'user_id' => auth()->user()->id,
                'product_id' => $product->id
            ])->first();
            $rating->value = $request->value;
            $rating->save();
        } else {
            $rating = new $modelClass();
            $rating->user_id = auth()->user()->id;
            $rating->product_id = $product->id;
            $rating->value = $request->value;
            $rating->save();
        }

        return back();
    }

    public function ratePrice(Product $product, Request $request)
    {
        return $this->rate($product, $request, PriceRating::class, 'ratedPrice');
    }

    public function rateQuality(Product $product, Request $request)
    {
        return $this->rate($product, $request, QualityRating::class, 'ratedQuality');
    }

    public function rateTaste(Product $product, Request $request)
    {
        return $this->rate($product, $request, TasteRating::class, 'ratedTaste');
    }
}
