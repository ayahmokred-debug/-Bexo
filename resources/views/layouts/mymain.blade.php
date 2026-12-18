<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title> Bexo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"
        integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('Bootstrap/font/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('build/assets/app-DBiyb8jX.css') }}">
    <link rel="stylesheet" href="{{ asset('Bootstrap/css/bootstrap.min.css') }}">

    <style>
        :root {
            --brown: #7d5341;
            --bubble: #f5f0e2;
            --bg: #F4EEDC;
            --bg2: #f5f0e2;
            --shadow: rgba(0, 0, 0, 0.08);
            --browna: #8D6E63;
            --honey: #FFC300;
            --browna-dark: #5D4037;
            --soft-beige: #FCF7E8;
            --dark-browna: #5D4037;
            --color-text: #4a4a4a;
            --shadow-light: rgba(0, 0, 0, 0.08);
            --banner-width: 600px;
            --banner-height: 250px;
            --soft-beige-Mycard: #FCF7E8;
            --dark-browna: #5D4037;
        }

        * {
            font-family: 'Times New Roman', Times, serif !important;
        }

        body {
            background: var(--bg2);
            margin-bottom: 100px;


        }

        main {
            margin-top: 80px !important;
            margin-left: auto !important;
            margin-bottom: 0 !important;
            margin-right: auto !important;
            text-align: center !important;

        }

        a {
            text-decoration: none !important;
        }

        .navbar {
            background-color: var(--brown);
            position: fixed;
            z-index: 11111;
            box-shadow: 0 2px 10px var(--brown), 0 0 5px rgba(0, 0, 0, 0.05);
            margin-top: px;
            width: 100%;
            top: 0;
        }

        .dropdown-icon {
            font-size: 1.7rem;
            color: #f5f0e2;
        }

        .dropdown-menu {
            position: absolute !important;
            inset: auto !important;
            transform: translate3d(0, 0, 0) !important;
            z-index: 99999 !important;
        }

        .navdropdown {
            overflow: visible !important;
        }

        .logo-icon {
            width: 90px;
            height: auto;
        }

        .search-input-wrapper {
            display: flex;
            align-items: center;
            width: 100%;
            height: 40px;
            border: 2px solid var(--browna);
            border-radius: 40px;
            background-color: #f5f0e2;
            margin: 1px;
            padding: 10px;
        }

        .search-input-field {
            flex-grow: 1;
            border: none;
            outline: none;
            background: none;
            font-size: 1rem;
            color: var(--browna);
            margin-right: 2px;
            text-align: right;
        }

        .search-input-field:focus {

            outline: none !important;
            box-shadow: none !important;
            border-color: transparent !important;

        }

        .search-input-field::placeholder {
            color: rgba(93, 64, 55, 0.6);
        }

        .search-icon-left {
            font-size: 1.2rem;
            color: var(--browna);
            margin-left: 1px;
        }

        .brand-logo-container {
            display: flex;
            align-items: center;
            gap: 5px;

        }

        /*Footer Nav*/
        .nav-container {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 70px;
            z-index: 9999;
        }

        .nav-bg {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 70px;
            z-index: 0 !important;
            fill: var(--brown);
            pointer-events: none;
        }

        .nav-items {
            position: absolute;
            bottom: -5;
            left: 0;
            width: 100%;
            height: 80px;
            display: flex;
            z-index: 99999 !important;
            justify-content: space-around;
            align-items: center;
        }

        .nav-btn {
            width: 70px;
            background: none;
            border: 0;
            left: 0;
            font-size: 20px;
            color: #f5f0e2;
            transition: .35s;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .nav-btn span {

            font-size: 12px;
        }

        .nav-btn a {
            margin-bottom: -10px;

        }

        .nav-btn.active {
            color: var(--brown);
            transform: translateY(-22px);
            font-size: 30px;
        }

        .nav-btn.active span {
            display: none;
        }

        .nav-btn. {
            transition: none !important;
            transform: none !important;
        }

        footer {
            position: fixed;
            width: 100%;
            bottom: 0;
            left: 0;
            z-index: 1111;

        }

        /*Account Mneu*/
        .sidebar {
            width: 200px;
            background-color: #7d5341;
            background-image: linear-gradient(139deg,
                    #2b1d0d 0%,
                    #2b1d0d 0%,
                    #7d5341 100%);

            border-radius: 10px;
            padding: 15px 0px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 1111111;
        }

        .sidebar .separator {
            border-top: 1.5px solid #3f2012;
        }

        .sidebar .list {
            list-style-type: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 0px 10px;
        }

        .sidebar .list .element {
            display: flex;
            align-items: center;
            color: #f6b15c;
            gap: 10px;
            transition: all 0.3s ease-out;
            padding: 4px 7px;
            border-radius: 6px;
            cursor: pointer;
        }

        .sidebar .list .element a {
            display: flex;
            align-items: center;
            color: #f6b15c;
            gap: 10px;
            transition: all 0.3s ease-out;
            padding: 4px 7px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .sidebar .list .element i {

            transition: all 0.3s ease-out;
            color: #f6b15c;
        }

        .sidebar .list .element .label {
            font-weight: 600;
        }

        .sidebar .list .element:hover {
            background-color: #f6b15c;
            color: #2b1d0d;
            transform: translate(1px, -1px);
        }

        .sidebar .list .element:hover a,
        .sidebar .list .element:hover i {
            color: #2b1d0d;
        }

        .sidebar .list .delete:hover {
            background-color: #8e2a2a !important;
        }

        .sidebar .list .delete:hover a,
        .sidebar .list .delete:hover i {
            color: #f6b15c !important;
        }

        .sidebar .list .element:active {
            transform: scale(0.99);
        }

        .sidebar .list:not(:last-child) .element:hover i {
            stroke: #ffffff;
        }

        .sidebar .list:last-child i {
            stroke: #f6b15c;
        }

        .sidebar .list:last-child .element {
            color: #f6b15c;
        }

        .sidebar .list:last-child .element:hover {
            background-color: #2b1d0d;
        }

        .sidebar .list:last-child .element:hover a,
        .sidebar .list:last-child .element:hover i {
            color: #f6b15c;
        }

        /* Mycard */
        .Mycards {


            justify-content: center;
            align-items: center;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            width: 100%;
            padding: 15px;
        }

        .Mycard {
            --Mycard-bg: #ffffff;
            --Mycard-accent: #644117;
            --Mycard-text: #3b301e;
            --Mycard-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            display: inline-block;
            width: 100%;
            max-width: 180px;
            height: 284px;
            background: var(--Mycard-bg);
            border-radius: 20px;
            position: relative;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: var(--Mycard-shadow);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen,
                Ubuntu, Cantarell, sans-serif;
            text-align: center;
            margin-bottom: 12px;


        }

        .Mycard__shine {
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg,
                    rgba(255, 255, 255, 0) 40%,
                    rgba(255, 255, 255, 0.8) 50%,
                    rgba(255, 255, 255, 0) 60%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .Mycard__glow {
            position: absolute;
            inset: -10px;
            background: radial-gradient(circle at 50% 0%,
                    rgba(237, 144, 58, 0.3) 0%,
                    rgba(155, 63, 38, 0) 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .Mycard__content {
            padding: 1.25em;
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 0.75em;
            position: relative;
            z-index: 2;
        }

        .Mycard__badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: #10b981;
            color: white;
            padding: 0.25em 0.5em;
            border-radius: 999px;
            font-size: 0.7em;
            font-weight: 600;
            transform: scale(0.8);
            opacity: 0;
            transition: all 0.4s ease 0.1s;
        }

        .Mycard__image {
            width: 100%;
            height: 200px;
            background: linear-gradient(45deg, #7d5341, #f6b15c);
            border-radius: 12px;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;

        }

        .Mycard__image::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 30% 30%,
                    rgba(255, 255, 255, 0.1) 0%,
                    transparent 30%),
                repeating-linear-gradient(45deg,
                    rgba(246, 159, 92, 0.1) 0px,
                    rgba(246, 159, 92, 0.1) 2px,
                    transparent 2px,
                    transparent 4px);
            opacity: 0.5;
        }

        .Mycard__text {
            display: flex;
            flex-direction: column;
            gap: 0.25em;
        }

        .Mycard__title {
            color: var(--Mycard-text);
            font-size: 1.0em;
            margin: 0;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .Mycard__description {
            color: var(--Mycard-text);
            font-size: 0.75em;
            margin: 0;
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        .Mycard__footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .Mycard__price {
            color: var(--Mycard-text);
            font-weight: 700;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        .Mycard__button {
            width: 28px;
            height: 28px;
            background: var(--Mycard-accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            transform: scale(0.9);
        }

        .Mycard:hover {
            transform: translateY(-10px);
            box-shadow:
                0 20px 25px -5px rgba(0, 0, 0, 0.1),
                0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: rgba(237, 165, 58, 0.2);
        }

        .Mycard:hover .Mycard__shine {
            opacity: 1;
            animation: shine 3s infinite;
        }

        .Mycard:hover .Mycard__glow {
            opacity: 1;
        }

        .Mycard:hover .Mycard__badge {
            transform: scale(1);
            opacity: 1;
            z-index: 1;
        }

        .Mycard:hover .Mycard__image {
            transform: translateY(-5px) scale(1.03);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .Mycard:hover .Mycard__title {
            color: var(--Mycard-accent);
            transform: translateX(2px);
        }

        .Mycard:hover .Mycard__description {
            opacity: 1;
            transform: translateX(2px);
        }

        .Mycard:hover .Mycard__price {
            color: var(--Mycard-accent);
            transform: translateX(2px);
        }

        .Mycard:hover .Mycard__button {
            transform: scale(1);
            box-shadow: 0 0 0 4px rgba(237, 112, 58, 0.2);
        }

        .Mycard:hover .Mycard__button i {
            animation: pulse 1.5s infinite;
        }

        .Mycard:active {
            transform: translateY(-5px) scale(0.98);
        }

        /*Raiting*/
        .score {
            display: block;
            position: relative;
            font-size: 16px;
            overflow: hidden;
        }

        .score-wrap {
            display: inline-block;
            position: relative;
            height: 19px;
        }

        .score .stars-active {
            color: #FFD700;
            position: relative;
            display: block;
            overflow: hidden;
            z-index: 10;
            white-space: nowrap;
        }

        .score .stars-inactive {
            color: #2b1d0d4a;
            position: absolute;
            top: 0;
            left: 0;
        }

        .rating {
            display: inline-block;
            position: relative;
            font-size: 20px;
            overflow: hidden;
        }

        .rating-star {
            padding: 0 5px;
            margin: 0;
            display: block;
            float: left;
            cursor: pointer;
        }

        .rating-star:after {
            position: relative;
            font-family: 'bootstrap-icons';
            content: '\F586';
            color: #2b1d0d4a;
        }

        .rating-star.checked~.rating-star:after,
        .rating-star.checked:after {
            content: '\F586';
            color: #FFD700;
        }

        .rating:hover .rating-star:after {
            content: '\F586';
            color: #2b1d0d4a;
        }

        .rating-star:hover~.rating-star:after,
        .rating .rating-star:hover:after {
            content: '\F586';
            color: #FFD700;
        }

        .carousel {
            text-align: center;
            justify-content: center;
            align-items: center;
            margin: 0 auto;
            margin-top: 20px !important;
            margin-bottom: -50px;
            border-radius: 15px !important;
            width: 50% !important;
            height: 500px !important;
            background: none !important;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1) !important;
            position: relative !important;
            overflow: hidden;

        }

        .carousel-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }


        #toast-container {
            z-index: 9999999 !important;

        }


        #toast-container>div {
            background-color: #8a5e45 !important;
            color: #f8f1e7 !important;

            box-shadow:
                0 0 0 2px rgba(245, 225, 195, 0.3),
                0 10px 25px rgba(0, 0, 0, 0.35) !important;


        }

        @keyframes shine {
            0% {
                background-position: -100% 0;
            }

            100% {
                background-position: 200% 0;
            }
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
            .nav-item {
                font-size: 0.9rem !important;
            }

            .logo-icon {
                width: 80px !important;
            }

            .search-input-wrapper {
                width: 100% !important;
                padding: 0 !important;
                height: 32px;
            }

            .search-input-field {
                font-size: 0.7rem;
            }

            .Mycards {
                display: grid !important;
                gap: 2px !important;
                grid-template-columns: repeat(auto-fill, minmax(86px, 1fr));
            }

            .Mycard {
                width: 100% !important;
                max-width: 90px !important;
                height: 155px !important;
                border-radius: 12px !important;
            }

            .Mycard__content {
                padding: 0.55em !important;
                gap: 0.35em !important;
            }

            .Mycard__image {
                height: 70px !important;
                border-radius: 6px !important;
            }

            .Mycard__title {
                font-size: 0.50em !important;
                font-weight: 600 !important;
                line-height: 1.1 !important;
            }

            .Mycard__description {
                font-size: 0.48em !important;
                opacity: 0.6 !important;
                line-height: 1.1 !important;
            }

            .Mycard__price {
                font-size: 0.55em !important;
                font-weight: 600 !important;
            }

            .Mycard__button {
                width: 18px !important;
                height: 18px !important;
            }

            .Mycard__button i {
                font-size: 10px !important;
                line-height: 1 !important;
                vertical-align: middle !important;
            }

            .Mycard__badge {
                padding: 0.25em 0.5em;
                font-size: 0.4em;
                font-weight: 300;
            }

            .score {
                font-size: 10px !important;
            }

            .carousel {
                width: 98% !important;
                height: 300px !important;
            }

            .carousel-img {
                width: 100% !important;
                height: 100% !important;
            }
        }
    </style>
    @yield('head')
</head>

<body>

    <div>
        <nav class=" navbar">
            <div class="container-fluid ">
                <div class="">
                    <a href="/"><img src="{{ asset('logo.png') }}" alt="Nabta Logo" class="logo-icon"></a>
                </div>

                <div>
                    @yield('search')
                </div>

                <div>
                    <ul class="navbar-nav list-inline"style="text-align-last: right">

                        @guest
                            <div class="navdropdown">
                                <li class="nav-item dropdown justify-content-right" dir="ltr">
                                    <a id="navbarDropdown" href="#" class="nav-link" data-bs-toggle="dropdown">
                                        <i class="bi bi-person-circle dropdown-icon"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right px-2 text-right mt-2 ">
                                        <div class="pb-1 border-t border-gray-200">
                                            <div class="mt-3  ">
                                                <x-responsive-nav-link style="color: #5D4037;font-size: 15px"
                                                    href="{{ route('login') }}" @click.prevent="$root.submit();">
                                                    {{ __('تسجيل الدخول') }}

                                                </x-responsive-nav-link>


                                                <div class="border-t border-gray-200"></div>

                                                @if (Route::has('register'))
                                                    <x-responsive-nav-link style="color: #5D4037;font-size: 15px"
                                                        href="{{ route('register') }}" @click.prevent="$root.submit();">
                                                        {{ __('إنشاء حساب') }}
                                                    </x-responsive-nav-link>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </div>
                        @else
                            <li class="nav-item justify-content-left">

                                <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions"
                                    aria-controls="offcanvasWithBothOptions" href="#" class="nav-link">
                                    <img class="h-10 w-10 rounded-full object-cover"
                                        src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}">
                                </a>

                                <div dir="rtl" class=" sidebar  offcanvas offcanvas-start"data-bs-scroll="true"
                                    tabindex="-1" id="offcanvasWithBothOptions"
                                    aria-labelledby="offcanvasWithBothOptionsLabel">

                                    <div class="offcanvas-header">

                                        @can('update-books')
                                            <a href="" class="dropdown-item">
                                                <b>لوحة الادارة</b>
                                            </a>
                                        @endcan

                                        <div class="flex items-center px-4 "class="offcanvas-title"
                                            id="offcanvasWithBothOptionsLabel">

                                            <button type="button" data-bs-dismiss="offcanvas" aria-label="Close">
                                                <img class="h-10 w-10 rounded-full object-cover"
                                                    src="{{ Auth::user()->profile_photo_url }}"
                                                    alt="{{ Auth::user()->name }}">
                                            </button>
                                            <div>
                                                <div class="font-medium text-base" style="margin-right:10px;color: #fff">
                                                    {{ Auth::user()->name }}
                                                    {{ Auth::user()->surname }}
                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                    <div class=" offcanvas-body ">

                                        <ul class="list">

                                            <li class="element">
                                                <a class="nav-link "href="{{ route('profile.show') }}"
                                                    :active="request()->routeIs('profile.show')">
                                                    <i class="bi bi-person-circle"></i>
                                                    {{ __('الملف الشخصي') }}
                                                </a>

                                                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                                    <x-responsive-nav-link href="{{ route('api-tokens.index') }}"
                                                        :active="request()->routeIs('api-tokens.index')">
                                                        {{ __('API Tokens') }}
                                                    </x-responsive-nav-link>
                                                @endif
                                            </li>

                                        </ul>

                                        <br>
                                        <div class="separator"></div>
                                        <br>

                                        <ul class="list">

                                            <li class="element delete">
                                                <form method="POST" action="{{ route('logout') }}" x-data>

                                                    <a class="nav-link " href="{{ route('logout') }}"
                                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                                        <i class="bi bi-box-arrow-left"></i>
                                                        @csrf
                                                        {{ __('تسجيل الخروج') }}
                                                    </a>

                                                </form>
                                            </li>

                                        </ul>

                                        <br>
                                        <div class="separator"></div>

                                        <br>
                                        <ul class="list">

                                            <li class="element">
                                                <a class="nav-link" href="">
                                                    <i class="bi bi-globe-americas"></i>
                                                    about
                                                </a>
                                            </li>

                                            <li class="element">
                                                <a class="nav-link" href="">
                                                    <i class="bi bi-people"></i>
                                                    Team Access
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <main>
        <h5 class=" mx-3 text-right"><b style="color: #5D4037">@yield('title')</b></h5>
        <section class="mb-5 container">
            @yield('Carousel')
        </section>
        @yield('main')
    </main>
    </div>

    <footer>
        <div class="nav-container">

            <svg class="nav-bg" width="100%" height="100%" viewBox="0 0 100 -5">
                <path d="" id="bubblePath"></path>
            </svg>

            <div class="nav-items">

                <a href="{{ route('cart.view') }}"
                    class="nav-btn {{ request()->is('cart') || request()->is('checkout') ? 'active' : '' }}"
                    data-i="0">
                    <i class="bi bi-cart4"></i>
                    <span>السلة</span>
                </a>



                <a href="{{ route('Types') }}"
                    class="nav-btn {{ request()->is('Types') || request()->is('agroProduct/*') || request()->is('coffee/*') || request()->is('honey/*') || request()->is('allagro') || request()->is('allcoffee') || request()->is('allhoney') ? 'active' : '' }}"
                    data-i="1">

                    <i class="bi bi-grid-fill"></i>
                    <span>الفئات</span>
                </a>



                <a href="{{ route('gallery') }}"class="nav-btn {{ request()->is('/') || request()->is('product/*') || request()->is('search') ? 'active' : '' }} "
                    data-i="2">

                    <i class="bi bi-house-fill"></i>
                    <span>الرئيسية</span>
                </a>



                <a href="notifications" class="nav-btn {{ request()->is('notifications') ? 'active' : '' }}"
                    data-i="3">

                    <i class="bi bi-bell-fill"></i>
                    <span>الاشعارات</span>
                </a>



                <a href="{{ route('my.product') }}" class="nav-btn {{ request()->is('myproduct') ? 'active' : '' }}"
                    data-i="4">

                    <i class="bi bi-bag-heart-fill"></i>
                    <span>مشترياتي</span>
                </a>

                </button>
            </div>
        </div>
    </footer>

    <script>
        const svgPath = document.getElementById("bubblePath");
        const btns = document.querySelectorAll(".nav-btn");
        const navContainer = document.querySelector(".nav-container");

        function drawBubble(index) {
            const width = navContainer.offsetWidth;
            const btnCount = btns.length;
            const sectionWidth = width / btnCount;
            const center = width - (sectionWidth * index + sectionWidth / 2);

            const d = ` M0 0 H${center - 60}
            C${center - 25} 0, ${center - 25} 60, ${center} 60
            C${center + 25} 60, ${center + 25} 0, ${center + 60} 0
            H${width} V80 H0 Z `;
            svgPath.setAttribute("d", d);
        }

        btns.forEach(btn => {
            btn.addEventListener("click", () => {
                btns.forEach(b => b.classList.remove("active"));
                btn.classList.add("active");
                drawBubble(parseInt(btn.dataset.i));
            });
        });

        window.addEventListener("load", () => {
            const activeBtn =
                document.querySelector(".nav-btn.active") ||
                document.querySelector(".nav-link.active")?.closest(".nav-btn");

            if (activeBtn) {
                drawBubble(parseInt(activeBtn.dataset.i));
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="{{ asset('Bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"
        integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @if (session('toast_error'))
        <script>
            console.log('TOAST TRIGGERED');

            toastr.warning(@json(session('toast_error')));

            @if (session('redirect_to_login'))
                setTimeout(function() {
                    window.location.href = "{{ route('login') }}";
                }, 2000);
            @endif
        </script>
    @endif
    @if (session('toast_success'))
        <script>
            toastr.success("{{ session('toast_success') }}");
        </script>
    @endif


    @yield('script')

</body>

</html>
