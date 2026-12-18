@extends('layouts.mymain')
@section('head')
    <style>
        *{
            text-align: right;
            justify-content: right;
            align-items: right;
        }
    </style>
@endsection
@section('main')
    <div class="container">
        <div class="d-flex justify-content-center row">
            <div class="col-md-10">
                @if ($myProducts->count())
                    @foreach ($myProducts as $product)
                        <div class="row p-2 mt-3 bg-white border rounded">
                            <div class="col-md-3 mt-1"><img class="img-fluid img-responsive rounded product-image"
                                    src="{{ asset('storage/' . $product->images->first()->path) }}"></div>
                            <div class="col-md-6 my-auto mt-3">
                                <h5><a style="color: #7d5341" href="{{ route('product.details', $product) }}">{{ $product->name }}</a></h5>
                                <div class="d-flex flex-row">
                                    <div class="ratings ms-2">
                                        <span class="score">
                                            <div class="score-wrap">
                                                <span class="stars-active" style="width: {{ $product->rate() * 20 }}%">
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                </span>
                                                <span class="stars-inactive">
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                                </span>
                                            </div>
                                        </span>
                                    </div>
                                </div>
                                <div class=" mb-1 spec-1">
                                    <span>@if ($product->agroProduct != null)
                                    <a href="{{route('agroProduct.show',$product->agroProduct)}}" class="text-muted Mycard__description" data-abc="true">

                                        {{ $product->agroProduct->type }}
                                    </a>
                                @endif
                                @if ($product->honeyType != null)
                                    <a href="{{route('honey.show',$product->honeyType)}}" class="text-muted Mycard__description" data-abc="true">

                                        {{ $product->honeyType->type }}
                                    </a>
                                @endif
                                @if ($product->coffeeType != null)
                                    <a href="{{route('coffee.show',$product->coffeeType )}}" class="text-muted Mycard__description" data-abc="true">

                                        {{ $product->coffeeType->type }}
                                    </a>
                                @endif</span></div>
                                <div class="mt-1 mb-1 spec-1"><span>تاريخ الشراء:
                                        {{ $product->pivot->created_at->diffForHumans() }}<br></span></div>
                                <p class="text-justify text-truncate para mb-0">الكمية:
                                    {{ $product->pivot->quantity }}<br><br></p>
                            </div>
                            <div class="align-items-center align-content-center col-md-3 border-left mx-auto">
                                <div class="d-flex flex-row align-items-center">
                                    <h4 class="mr-1"> {{ $product->pivot->price }}$</span>
                                </div>
                                <h6 style="color: #7d5341">الاجمالي: {{ $product->pivot->quantity * $product->pivot->price }}$</h6>
                                <div class="d-flex flex-column mt-4"><a href="{{ route('product.details', $product) }}"
                                        class="btn btn-outline-warning btn-sm">تفاصيل المنتج</a></div>
                            </div>
                        </div>
                        <br>
                    @endforeach
                @else
                    <div class="alert text-center alert-warning mx-auto mt-3">
                        لا يوجد مشتريات بعد
                    </div>
                @endif


            </div>
        </div>
    </div>
@endsection
