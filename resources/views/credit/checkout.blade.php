@extends('layouts.mymain')

@section('head')
    <style>
        .StripeElement {
            box-sizing: border-box;
            height: 40px;
            padding: 10px 12px;
            border: 1px solid transparent;
            border-radius: 4px;
            background-color: white;
            box-shadow: 0 1px 3px 0 #e6ebf1;
            -webkit-transition: box-shadow 150ms ease;
            transition: box-shadow 150ms ease;
        }

        .StripeElement--focus {
            box-shadow: 0 1px 3px 0 #cfd7df;
        }

        .StripeElement--invalid {
            border-color: #fa755a;
        }

        .StripeElement--webkit-autofill {
            background-color: #fefde5 !important;
        }
    </style>
@endsection

@section('main')
    <div class="container">
        <div class="row justify-content-center">
               <div id="success" style="display: none;" class="col-md-8 text-center h3 bg-info p-4 text-light rounded">تمت
                عملية الشراء بنجاح</div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('products.purchase') }}"
                            class="card-form mt-3 mb-3">
                            @csrf
                            <input type="hidden" name="payment_method" class="payment-method">
                            <input class="card_holder_name StripeElement mb-3"style="width: 50%;" name="card_holder_name" placeholder="Card holder name"
                                required>
                            
                                <div class="mb-3 d-flex justify-content-center">
                                <div id="card-element" style="width: 80%;" class="StripeElement"></div>
                            </div>
                            <div id="card-errors" role="alert"></div>
                            <div class="form-group mt-3">
                                <button type="submit" class="btn  btn-warning pay">
                                    دفع {{$total}}$ <span class="icon" hidden><i class="bi bi-arrow-repeat"></i></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        let stripe = Stripe("{{ env('STRIPE_KEY') }}")
        let elements = stripe.elements()
        let style = {
            base: {
                color: '#32325d',
                fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                fontSmoothing: 'antialiased',
                fontSize: '16px',
                '::placeholder': {
                    color: '#aab7c4'
                }
            },
            invalid: {
                color: '#fa755a',
                iconColor: '#fa755a'
            }
        }
        let card = elements.create('card', {
            style: style
        })
        card.mount('#card-element')
        let paymentMethod = null
        $('.card-form').on('submit', function(e) {
            $('button.pay').attr('disabled', true)
            if (paymentMethod) {
                return true
            }
            stripe.confirmCardSetup(
                "{{ $intent->client_secret }}", {
                    payment_method: {
                        card: card,
                        billing_details: {
                            name: $('.card_holder_name').val()
                        }
                    }
                }
            ).then(function(result) {
                if (result.error) {
                   toastr.error('هناك خطاء في المعلومات المدخلة يرجىء التأكد من البيانات واعادة المحاولة')
                    $('button.pay').removeAttr('disabled')
                } else {
                    paymentMethod = result.setupIntent.payment_method
                    $('.payment-method').val(paymentMethod)
                    $('.card-form').submit()
                    $('span.icon').removeAttr('hidden')
                    $('button.pay').attr('disabled',true)
                }
            })
            return false
        })
    </script>
@endsection
