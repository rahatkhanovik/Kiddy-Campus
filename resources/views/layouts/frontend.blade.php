<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Kiddy Campus')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fredoka:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    {{-- Ogani CSS --}}
    <link rel="stylesheet" href="{{ asset('ogani/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/elegant-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/slicknav.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/style.css') }}">

    <style>

        body {
            font-family: 'DM Sans', sans-serif;
            color: #252525;
            background: #ffffff;
        }

        a {
            text-decoration: none;
        }

        /* Top Welcome Bar */

        .kc-topbar {
            background: #f7f7f7;
            border-bottom: 1px solid #eeeeee;
            padding: 9px 0;
            font-size: 12px;
            color: #555555;
        }

        .kc-topbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Main Header */

        .kc-header {
            background: #ffffff;
            position: relative;
            z-index: 100;
            border-bottom: 1px solid #f2f2f2;
        }

        .kc-header-inner {
            min-height: 85px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        /* Logo */

        .kc-logo {
            font-family: 'Fredoka', sans-serif;
            font-size: 31px;
            font-weight: 600;
            letter-spacing: -1px;
            color: #e99a36 !important;
            white-space: nowrap;
        }

        .kc-logo span {
            color: #80b435;
        }

        /* Navigation */

        .kc-nav {
            display: flex;
            align-items: center;
            gap: 34px;
        }

        .kc-nav a {
            font-size: 13px;
            font-weight: 700;
            color: #252525;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .kc-nav a:hover,
        .kc-nav a.active {
            color: #80b435;
        }

        /* Header Actions */

        .kc-header-actions {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .kc-search-link {
            font-size: 21px;
            color: #252525;
        }

        .kc-search-link:hover {
            color: #80b435;
        }

        .kc-cart {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #252525;
        }

        .kc-cart-icon {
            width: 42px;
            height: 42px;
            background: #80b435;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
        }

        .kc-cart-text {
            display: flex;
            flex-direction: column;
            line-height: 1.4;
        }

        .kc-cart-text strong {
            font-size: 13px;
            color: #252525;
        }

        .kc-cart-text small {
            font-size: 10px;
            color: #999999;
        }

        /* Account Navigation */

        .kc-account-link {
            font-size: 12px;
            font-weight: 700;
            color: #252525;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            transition: 0.3s;
        }

        .kc-account-link:hover {
            color: #80b435;
        }

        .kc-register-link {
            background: #80b435;
            color: #ffffff !important;
            padding: 11px 17px;
            border-radius: 5px;
            transition: 0.3s;
        }

        .kc-register-link:hover {
            background: #6d9d2c;
            color: #ffffff !important;
        }

        .kc-logout-form {
            display: inline-flex;
            margin: 0;
        }

        .kc-logout-button {
            border: none;
            background: transparent;
            padding: 0;
            cursor: pointer;
            font-family: inherit;
        }

        /* Mobile Navigation */

        .kc-mobile-toggle {
            display: none;
            border: 0;
            background: transparent;
            font-size: 25px;
            color: #252525;
        }

        .kc-mobile-nav {
            display: none;
            padding: 15px 0;
            border-top: 1px solid #eeeeee;
        }

        .kc-mobile-nav.show {
            display: block;
        }

        .kc-mobile-nav a {
            display: block;
            padding: 10px 0;
            font-size: 13px;
            font-weight: 600;
            color: #252525;
            text-transform: uppercase;
        }

        .kc-mobile-nav a:hover {
            color: #80b435;
        }

        .kc-mobile-nav .kc-logout-form {
            display: block;
            padding: 10px 0;
        }

        .kc-mobile-nav .kc-logout-button {
            font-size: 13px;
            font-weight: 600;
            color: #252525;
            text-transform: uppercase;
        }

        .kc-mobile-nav .kc-logout-button:hover {
            color: #80b435;
        }

        /* Main Content */

        .main-content {
            min-height: 450px;
        }

        /* Footer */

        .kc-footer {
            background: #f7f7f9;
            padding: 55px 0 20px;
            margin-top: 30px;
        }

        .kc-footer-logo {
            margin-bottom: 15px;
        }

        .kc-footer-logo a {
            font-family: 'Fredoka', sans-serif;
            font-size: 27px;
            font-weight: 600;
            color: #e99a36;
        }

        .kc-footer p {
            font-size: 13px;
            color: #777777;
            line-height: 1.8;
        }

        .kc-footer h6 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #252525;
        }

        .kc-footer ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .kc-footer ul li {
            margin-bottom: 10px;
        }

        .kc-footer ul li a {
            font-size: 12px;
            color: #777777;
            transition: 0.3s;
        }

        .kc-footer ul li a:hover {
            color: #80b435;
        }

        .kc-footer-bottom {
            border-top: 1px solid #e7e7e7;
            margin-top: 35px;
            padding-top: 20px;
        }

        .kc-footer-bottom p {
            margin: 0;
            font-size: 12px;
        }

        /* Responsive */

        @media (max-width: 1199px) {
            .kc-nav {
                gap: 20px;
            }

            .kc-header-actions {
                gap: 14px;
            }

            .kc-header-inner {
                gap: 15px;
            }
        }

        @media (max-width: 991px) {

            .kc-header-inner {
                min-height: 75px;
            }

            .kc-nav {
                display: none;
            }

            .kc-header-actions {
                gap: 16px;
            }

            .kc-mobile-toggle {
                display: block;
            }

        }

        @media (max-width: 575px) {

            .kc-topbar .container {
                justify-content: center;
                text-align: center;
            }

            .kc-topbar .kc-topbar-right {
                display: none;
            }

            .kc-logo {
                font-size: 24px;
            }

            .kc-header-actions {
                gap: 12px;
            }

            .kc-cart-text {
                display: none;
            }

            .kc-cart-icon {
                width: 37px;
                height: 37px;
            }

            .kc-footer {
                padding-top: 35px;
            }

        }

    </style>

    @stack('styles')

</head>

<body>

{{-- Top Welcome Bar --}}
<div class="kc-topbar">
    <div class="container">

        <div>
            Welcome to Kiddy Campus!
        </div>

        <div class="kc-topbar-right">
            Shop the best products for your little ones.
        </div>

    </div>
</div>


{{-- Main Header --}}
<header class="kc-header">

    <div class="container">

        <div class="kc-header-inner">

            {{-- Logo --}}
            <div>
                <a href="{{ route('home') }}" class="kc-logo">
                    Kiddy <span>Campus</span>
                </a>
            </div>


            {{-- Desktop Navigation --}}
            <nav class="kc-nav">

                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>

                <a href="{{ route('shop') }}"
                   class="{{ request()->routeIs('shop') ? 'active' : '' }}">
                    Shop
                </a>

                <a href="{{ url('/about') }}">
                    About Us
                </a>

                <a href="{{ url('/contact') }}">
                    Contact
                </a>

            </nav>


            {{-- Header Actions --}}
            <div class="kc-header-actions">

                <a href="{{ route('shop') }}"
                   class="kc-search-link"
                   title="Search Products">
                    <i class="icon_search"></i>
                </a>

                {{-- Customer Account Navigation --}}

                @guest

                    @if(Route::has('login'))
                        <a href="{{ route('login') }}" class="kc-account-link">
                            Login
                        </a>
                    @endif

                    @if(Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="kc-account-link kc-register-link">
                            Register
                        </a>
                    @endif

                @else

                    @if(auth()->user()->isAdmin())

                        <a href="{{ route('dashboard') }}"
                           class="kc-account-link">
                            Admin Dashboard
                        </a>

                    @else

                        <a href="{{ route('customer.account') }}"
                           class="kc-account-link">
                            My Account
                        </a>

                    @endif

                    <form method="POST"
                          action="{{ route('logout') }}"
                          class="kc-logout-form">

                        @csrf

                        <button type="submit"
                                class="kc-account-link kc-logout-button">
                            Logout
                        </button>

                    </form>

                @endguest


                {{-- Cart --}}
                <a href="{{ route('cart') }}" class="kc-cart">

                    <span class="kc-cart-icon">
                        <i class="icon_bag_alt"></i>
                    </span>

                    <span class="kc-cart-text">
                        <strong>My Cart</strong>
                        <small>View your cart</small>
                    </span>

                </a>


                {{-- Mobile Menu Button --}}
                <button type="button"
                        class="kc-mobile-toggle"
                        id="kcMobileToggle"
                        aria-label="Open navigation">

                    <i class="fa fa-bars"></i>

                </button>

            </div>

        </div>


        {{-- Mobile Navigation --}}
        <div class="kc-mobile-nav" id="kcMobileNav">

            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('shop') }}">Shop</a>
            <a href="{{ url('/about') }}">About Us</a>
            <a href="{{ url('/contact') }}">Contact</a>

            <hr>

            {{-- Mobile Customer Account Navigation --}}

            @guest

                @if(Route::has('login'))
                    <a href="{{ route('login') }}">Login</a>
                @endif

                @if(Route::has('register'))
                    <a href="{{ route('register') }}">Register</a>
                @endif

            @else

                @if(auth()->user()->isAdmin())

                    <a href="{{ route('dashboard') }}">
                        Admin Dashboard
                    </a>

                @else

                    <a href="{{ route('customer.account') }}">
                        My Account
                    </a>

                @endif

                <form method="POST"
                      action="{{ route('logout') }}"
                      class="kc-logout-form">

                    @csrf

                    <button type="submit"
                            class="kc-logout-button">
                        Logout
                    </button>

                </form>

            @endguest

        </div>

    </div>

</header>


{{-- Main Content --}}
<main class="main-content">

    @yield('body')

</main>


{{-- Footer --}}
<footer class="kc-footer">

    <div class="container">

        <div class="row">

            {{-- About --}}
            <div class="col-lg-3 col-md-6 mb-4">

                <div class="kc-footer-logo">
                    <a href="{{ route('home') }}">
                        Kiddy Campus
                    </a>
                </div>

                <p>
                    Making childhood more colorful with quality
                    clothes, toys, shoes and accessories.
                </p>

            </div>


            {{-- Useful Links --}}
            <div class="col-lg-3 col-md-6 mb-4">

                <h6>Useful Links</h6>

                <ul>
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li>
                        <a href="{{ route('shop') }}">Shop</a>
                    </li>

                    <li>
                        <a href="{{ url('/about') }}">About Us</a>
                    </li>

                    <li>
                        <a href="{{ url('/contact') }}">Contact Us</a>
                    </li>
                </ul>

            </div>


            {{-- Customer Support --}}
            <div class="col-lg-3 col-md-6 mb-4">

                <h6>Customer Support</h6>

                <ul>
                    <li>
                        <a href="{{ url('/contact') }}">Contact Us</a>
                    </li>

                    <li>
                        <a href="#">Privacy Policy</a>
                    </li>

                    <li>
                        <a href="#">Terms & Conditions</a>
                    </li>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <li>
                                <a href="{{ route('dashboard') }}">
                                    Admin Dashboard
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('customer.account') }}">
                                    My Account
                                </a>
                            </li>
                        @endif
                    @else
                        @if(Route::has('login'))
                            <li>
                                <a href="{{ route('login') }}">Login</a>
                            </li>
                        @endif

                        @if(Route::has('register'))
                            <li>
                                <a href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @endauth

                </ul>

            </div>


            {{-- Brand Message --}}
            <div class="col-lg-3 col-md-6 mb-4">

                <h6>Made for Little Ones</h6>

                <p>
                    Discover adorable clothes, toys, shoes
                    and everyday essentials for your children.
                </p>

            </div>

        </div>


        {{-- Copyright --}}
        <div class="kc-footer-bottom">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <p>
                        &copy; {{ date('Y') }} Kiddy Campus.
                        All Rights Reserved.
                    </p>

                </div>

                <div class="col-md-4 text-md-right">

                    <p>
                        Made with care for little ones.
                    </p>

                </div>

            </div>

        </div>

    </div>

</footer>


{{-- JavaScript --}}
<script src="{{ asset('ogani/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('ogani/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('ogani/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('ogani/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('ogani/js/jquery.slicknav.js') }}"></script>
<script src="{{ asset('ogani/js/mixitup.min.js') }}"></script>
<script src="{{ asset('ogani/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('ogani/js/main.js') }}"></script>


{{-- Mobile Menu Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const toggle = document.getElementById('kcMobileToggle');
        const menu = document.getElementById('kcMobileNav');

        if (toggle && menu) {

            toggle.addEventListener('click', function () {
                menu.classList.toggle('show');
            });

        }

    });
</script>

@stack('scripts')

</body>
</html>
