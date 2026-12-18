@extends('layouts.mymain')

@section('search')
    <form action="{{ route('search') }}" method="GET" class="search-form">
        <div class="search-input-wrapper ">
            <button type="submit" class="btn">
                <i class="bi bi-search-heart search-icon-left"></i>
            </button>
            <input type="text" class="search-input-field" name="term" placeholder="ابحث عن منتج ...">
        </div>
    </form>
@endsection
@section('title')
    {{ $title }}
@endsection
@section('Carousel')
    @if ($offers->count())
        <div id="carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
            <div class="carousel-inner ">
                @foreach ($offers as $offer)
                    @if ($offer->product->count() > 0)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}" data-bs-interval="2000">
                            <a href="{{route('product.details',$offer->product)}}">
                                <img src="{{ asset('storage/' . $offer->offer_img) }}"
                                    class="carousel-img d-block w-100 h-100" style="" alt="...">
                            </a>
                        </div>
                    @endif
                @endforeach
                <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    @endif

@endsection
@section('main')

    @if ($products->count())
        <div class="Mycards">
            @foreach ($products as $product)
                @if ($product->quantity > 0)
                    <div class="Mycard">
                        <div class="Mycard__shine"></div>
                        <div class="Mycard__glow"></div>
                        <div class="Mycard__content">
                            @if ($product->created_at->gt(now()->subMonth()))
                                <div class="Mycard__badge">NEW</div>
                            @endif

                            <div style="--bg-color: #a78bfa" class="Mycard__image">
                             
                                    @if ($product->images->first())
                                        <img src="{{ asset('storage/' . $product->images->first()->path) }}" alt="">
                                    @endif
                               
                            </div>
                            <div class="Mycard__text">

                                <p class="Mycard__title">{{ $product->name }}</p>

                                @if ($product->agroProduct != null)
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
                                @endif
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
                            <div class="Mycard__footer">
                                <div class="Mycard__price">{{ $product->price }}$</div>
                                <div class="Mycard__button">
                                    <a href="{{route('product.details',$product)}}" style="color: white"><i class="bi bi-chevron-double-left" title="تفاصيل المنتج"></i></a>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="alert text-center"><b style="color: #5D4037">لا توجد منتجات في المتجر</b></div>
    @endif
@endsection
