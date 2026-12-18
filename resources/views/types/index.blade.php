@extends('layouts.mymain')

@section('head')
    <style>
        body {
            overflow: hidden;
        }

        main {
            margin: auto !important;
            text-align: center !important;
            justify-content: center !important;
            align-items: center !important;
        }

        .Mycontainer {

            position: absolute;
            border-radius: 50%;
            width: min(30vw, 306px);
            height: min(30vw, 306px);
            transform: translate(-50%, -50%);
            animation: rotate_3922 1.2s linear infinite;
            background-color: #b69159;
       margin-top: -30px;
        }

        .Mycontainer span {
            position: absolute;
            border-radius: 50%;
            height: 100%;
            width: 100%;
            transform: translate(-50%, -50%);
            top: 50%;
            left: 50%;
            background-color: #b69159;
            background-image: linear-gradient(#b69159, #ecd196, #7d5341);
        }

        .Mycontainer span:nth-of-type(1) {
            filter: blur(5px);
        }

        .Mycontainer span:nth-of-type(2) {
            filter: blur(10px);
        }

        .Mycontainer span:nth-of-type(3) {
            filter: blur(25px);
        }

        .Mycontainer span:nth-of-type(4) {
            filter: blur(50px);
        }

        .Mycontainer::after {
            content: "";
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            background-color: #f5f0e2;
            border: solid 5px #f5f0e2;
            border-radius: 50%;
        }

        .text {
            font-size: 25px !important;
            color: #7d5341 !important;
            font-weight: bolder !important;
            opacity: 0.8 !important;
            position: relative;
            margin: 0;
            margin-top: 280px;
            z-index: 5;
        }

        @keyframes rotate_3922 {
            from {
                transform: translate(-50%, -50%) rotate(0deg);
            }
            to {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        .circles {
          
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            justify-items: center;
            align-items: center;
            align-items: center;
            gap: 20px;
            width: 100%;
            height: 100vh;
            padding-top: 60px;
            gap: 30px;
            position: relative;
        }

        .circle-box {

            position: relative;
            width: min(30vw, 306px);
            display: flex;
            flex-direction: column;
            align-items: center;
            height: min(30vw, 306px) !important;
            padding-bottom: 35px !important;
    margin-top: -30px;
        }

        .circle-box .Mycontainer {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .center-img {
            position: absolute;
            top: 50% !important;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 95%;
            height: 95%;
            border-radius: 50%;
            z-index: 10;
              margin-top: -30px;
        }

        @media (max-width: 800px) {

            .text {
                margin-top: 200px;
                z-index: 5;
            }

            .center-img {

                width: 90% !important;
                height: 90% !important;
            }
        }

        @media (max-width: 576px) {


            .circles {

                margin-top: 55px !important;
                flex-direction: column !important;
                justify-content: center !important;
                align-items: center !important;
                height: auto !important;
                padding: 20px 0 !important;
                gap: 65px !important;
                display: flex !important;
            }

            .Mycontainer {
                margin-top: 55px !important;

            }

            .circle-box {
                width: 150px !important;
                height: 150px !important;
                position: relative !important;
                display: flex;
                flex-direction: column;
                align-items: center;
                padding-bottom: 0 !important;
            }

            .circle-box .Mycontainer {
                width: 150px !important;
                height: 150px !important;
                top: 50% !important;
                left: 50% !important;

            }

            .text {
                margin-top: 205px !important;
                font-size: 20px !important;
                z-index: 5;

            }

            .Mycontainer span {
                width: 100% !important;
                height: 100% !important;
            }

            .center-img {
                margin-top: 55px !important;
                width: 90% !important;
                height: 90% !important;
            }
        }
    </style>
@endsection

@section('main')
    <div class="circles">

        <div class="circle-box">

            <a href="{{route('allcoffee')}}">
                <img src="{{ asset('coffee.jpg') }}" class="center-img" alt="">
            </a>

            <div class="Mycontainer">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
            <a href="{{route('allcoffee')}}"class="text">منتجات القهوة</a> 
        </div>
        <div class="circle-box">
            <a href="{{route('allhoney')}}"><img src="{{ asset('honey.jpg') }}" class="center-img" alt=""></a>
            <div class="Mycontainer">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
            <a href="{{route('allhoney')}}" class="text">منتجات العسل</a>
        </div>
        <div class="circle-box">
            <a href="{{route('allAgro')}}"><img src="{{ asset('V.jpg') }}" class="center-img" alt=""></a>

            <div class="Mycontainer">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
            </div>
           <a href="{{route('allAgro')}}" class="text">المنتجات الزراعية</a>
        </div>
    </div>
    @endsection
