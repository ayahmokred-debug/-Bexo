@extends('layouts.mymain')
@section('head')
    <style>
        .container {
            width: 60% !important;
        }

        .carousel {
            width: 70% !important;
            height: 100% !important;
        }

        .text {
            font-size: 14px !important;
            margin-top: 3px !important;
            color: #7d5341 !important;
            font-weight: 500 !important;
            opacity: 0.8 !important;
        }

        .text-L {
            color: #7d5341;
            font-weight: bold;
            margin-right: 0px;
        }

        .myIconBtn {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #644117;
            cursor: pointer;
            transition: all 0.3s ease;
            transform: scale(0.9);
            font-size: 30px;
        }

        .myIconBtn:hover {
            transform: scale(1);
            box-shadow: 0 0 0 4px rgba(237, 112, 58, 0.2);
        }

        .myIconBtn:hover i {
            animation: pulse 1.5s infinite;
        }

        .qtyBox {
            display: flex;
            align-items: center;
            justify-content: center;

        }

        .qtyInput {
            width: 60px;
            text-align: center;
            border: none;
            border-bottom: 2px solid #d2b29c;
            border-radius: 0;
            box-shadow: none !important;
            outline: none !important;
            background: transparent;
            color: #7d5341;
            font-weight: bold;
            font-size: 16px;
        }

        .qtyInput:focus {
            border-bottom: 2px solid #7d5341;
            box-shadow: none !important;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
            }
        }

        @media (max-width: 576px) {
            .container {
                width: 90% !important;

            }

            .carousel {
                width: 100% !important;
                height: 100% !important;
            }

            .score {
                font-size: 15px !important;
            }

            .text {
                font-size: 11px !important;
            }

            .text-L {
                font-size: 12px !important;
            }
        }
    </style>
@endsection
@section('main')
    <div class="container">
        <div class="row justify-content-center">
            <div class="card">
                <div id="carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
                    <div class="carousel-inner ">
                        @foreach ($product->images as $image)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}" data-bs-interval="2000">
                                <a href="#">
                                    <img src="{{ asset('storage/' . $image->path) }}"
                                        class="carousel-img d-block w-100 h-100" style="" alt="...">
                                </a>
                            </div>
                        @endforeach
                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
                <br>
                <div class="card-body mt-2">
                    <h5 class="lead mt-3"><b style="color: #7d5341; font-weight: bold;">{{ $product->name }}</b></h5>

                    <div>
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
                        <div class="text">
                            {{ number_format($ratersPercentage, 1) }}% من المستخدمين قيموا المنتج
                        </div>

                        <table class="table table-stribed">
                            <tr>
                                <td></td>
                            </tr>
                            <tr>
                                @if ($product->agroProduct != null)
                                    <td>
                                        <div class="text-L">
                                            {{ $product->agroProduct->type }}
                                        </div>
                                    </td>
                                @endif
                                @if ($product->honeyType != null)
                                    <td>
                                        <div class="text-L">
                                            {{ $product->honeyType->type }}
                                        </div>
                                    </td>
                                @endif
                                @if ($product->coffeeType != null)
                                    <td>
                                        <div class="text-L ">
                                            {{ $product->coffeeType->type }}
                                        </div>
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>
                                    <div class="text-L text-right">
                                        <span>الفوائد: </span>
                                        <br> {{ $product->benefits }}
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="text-L text-right">
                                        <span>التحذيرات : </span>
                                        <br> {{ $product->warnings }}
                                    </div>
                                </td>

                            </tr>
                            <tr>
                                <td>
                                    <div class="text-L text-right">
                                        <span>القيم الغذائية: </span>
                                        <br>{{ $product->ntritional_values }}
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="text-L text-right">
                                        {{ $product->additional_detils }}
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="priceBox">
                                            @if ($product->discount > 0)
                                                <span style="color: red; text-decoration: line-through;font-size: 10px ">
                                                    {{ $product->price }}$
                                                </span>
                                                <span style="color: #7d5341; font-weight: bold; margin-right: 10px;">
                                                    {{ number_format($offer_price, 2) }}$
                                                </span>
                                            @else
                                                <span style="color: #7d5341; font-weight: bold;">
                                                    {{ $product->price }}$
                                                </span>
                                            @endif
                                        </div>
                                        @auth
                                            <div class="form text-center mb-2">
                                                <input id="productId" type="hidden" value="{{ $product->id }}">
                                                <div class="qtyBox">
                                                    <input type="number" class="qtyInput" id="quantity" name="quantity"
                                                        value="1" min="1" max="{{ $product->quantity }}" required>

                                                    <a href="#" class="myIconBtn addCart">
                                                        <i class="bi bi-cart-plus-fill"></i>
                                                    </a>
                                                </div>

                                            </div>
                                        @endauth
                                    </div>
                                </td>
                            </tr>

                        </table>
                        <div class="mt-3">
                            @auth

                                <div class="text"> قيم المنتج </div>

                                @if (auth()->user()->rated($product))
                                    <div class="rating">
                                        <span
                                            class="rating-star {{ auth()->user()->productRating($product)->value == 5 ? 'checked' : '' }}"
                                            data-value=5></span>
                                        <span
                                            class="rating-star {{ auth()->user()->productRating($product)->value == 4 ? 'checked' : '' }}"
                                            data-value=4></span>
                                        <span
                                            class="rating-star {{ auth()->user()->productRating($product)->value == 3 ? 'checked' : '' }}"
                                            data-value=3></span>
                                        <span
                                            class="rating-star {{ auth()->user()->productRating($product)->value == 2 ? 'checked' : '' }}"
                                            data-value=2></span>
                                        <span
                                            class="rating-star {{ auth()->user()->productRating($product)->value == 1 ? 'checked' : '' }}"
                                            data-value=1></span>
                                    </div>
                                @else
                                    <div class="rating">
                                        <span class="rating-star" data-value=5></span>
                                        <span class="rating-star" data-value=4></span>
                                        <span class="rating-star" data-value=3></span>
                                        <span class="rating-star" data-value=2></span>
                                        <span class="rating-star" data-value=1></span>
                                    </div>
                                @endif

                            @endauth

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $('.rating-star').click(function() {

            var submitstar = $(this).attr('data-value');

            $.ajax({
                type: 'post',
                url: "{{ route('product.rate', $product->id) }}",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    value: submitstar
                },
                success: function() {

                    setTimeout(function() {
                        location.reload();
                    }, 250);
                    toastr.success('شكراً لتقييمك');

                },
                error: function() {
                    toastr.error('حدث خطأ ما');
                },
            });
        });
    </script>
    <script>
        $('.addCart').on('click', function(event) {
            var token = '{{ Session::token() }}';
            var url = "{{ route('cart.add') }}";
            event.preventDefault();
            var productId = $(this).parents(".form").find("#productId").val()
            var quantity = $(this).parents(".form").find("#quantity").val()

            $.ajax({
                method: 'POST',
                url: url,
                data: {
                    quantity: quantity,
                    id: productId,
                    _token: token
                },
                success: function(data) {
                    toastr.success('تمت الإضافة للسلة بنجاح');
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        toastr.warning(xhr.responseJSON.message);
                    } else {
                        toastr.error('حدث خطأ غير متوقع');
                    }
                }
            })
        });
    </script>
@endsection
