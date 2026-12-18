@extends('layouts.mymain')

@section('head')
    <style>
        @media (max-width: 576px) {
            body {
                font-size: 12px;
            }

        }
    </style>
@endsection
@section('main')
    <div class="container">
        <div class="row justify-content-center">

            @if (session('message'))
                <script>
                    toastr.success('تمت عملية الشراء بنجاح');
                </script>
            @endif
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        @if ($items->count())
                            <table class="table">
                                <thead class="thead-light">
                                    <tr>
                                        <th scope="col">العنوان</th>
                                        <th scope="col">السعر</th>
                                        <th scope="col">الكمية</th>
                                        <th scope="col">الاجمالي</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                @php($totalPrice = 0)
                                @foreach ($items as $item)
                                    @php($totalPrice += $item->price * $item->pivot->quantity)
                                    <tbody>
                                        <tr>
                                            <th scope="row">{{ $item->name }}</th>
                                            <td>{{ $item->price }}$</td>
                                            <td>{{ $item->pivot->quantity }}</td>
                                            <td>{{ $item->price * $item->pivot->quantity }}$</td>
                                            <td>
                                                <div class="d-flex gap-1 justify-content-end flex-nowrap">
                                                    <form style="float:right"
                                                        action="{{ route('cart.remove_one', $item->id) }}" method="post">
                                                        @csrf
                                                        <button class="btn btn-outline-warning btn-sm" type="submit">
                                                            <i class="bi bi-dash-circle"></i>
                                                        </button>
                                                    </form>
                                                    <form style="float:right;"
                                                        action="{{ route('cart.remove_all', $item->id) }}" method="post">
                                                        @csrf
                                                        <button class="btn btn-outline-danger btn-sm" type="submit">
                                                            <i class="bi bi-trash"></i></button>
                                                    </form>


                                                </div>
                                            </td>
                                        </tr>
                                        </tdody>
                                @endforeach
                            </table>
                            <h6 class="mb-5">المجموع النهائي : {{ $totalPrice }}$</h6>
                            <div class="d-inline-block " id="paypal-button-container"></div>
                            <br>
                            <a href="{{ route('credit.checkout') }}" class=" btn btn-warning"
                                style="padding: 9px ;width: 200px">
                                <span> <b>البطاقة الائتمانية</b></span>
                                <i class="bi bi-credit-card"></i>
                            </a>
                        @else
                            <div class="alert alert-warning text-center">
                                لايوجد منتجات في السلة
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script
        src="https://www.paypal.com/sdk/js?client-id=ASHuQmdTEE3MApBY4n1IORED1iv6vcmfoy9U-ArBEkbth4N1f5sBINhSJIXlB24aZYpIk_nXkfZ7KCD2&currency=USD">
    </script>
    <script>
        paypal.Buttons({
            style: {
                layout: 'vertical',
                color: 'gold',
                shape: 'rect',
                label: 'paypal',
            },
            createOrder: (data, actions) => {
                return fetch('/api/paypal/create-payment', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'

                    },
                    body: JSON.stringify({
                        'userId': "{{ auth()->user()->id }}",
                    })
                }).then(function(res) {
                    return res.json();
                }).then(function(orderData) {
                    return orderData.id;
                });
            },
            onApprove: (data, actions) => {
                return fetch('/api/paypal/execute-payment', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'

                    },
                    body: JSON.stringify({
                        orderId: data.orderID,
                        userId: "{{ auth()->user()->id }}",
                    })
                }).then(function(res) {
                    return res.json();
                }).then(function(orderData) {
                    toastr.success('تمت عملية الدفع بنجاح');

                });
            }
        }).render('#paypal-button-container');
    </script>
    
@endsection
