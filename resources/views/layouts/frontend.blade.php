<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Kiddy Campus')</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Ogani CSS -->
    <link rel="stylesheet" href="{{ asset('ogani/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/elegant-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/slicknav.min.css') }}">
    <link rel="stylesheet" href="{{ asset('ogani/css/style.css') }}">

    <!-- Custom CSS -->
    <style>

        /* Kiddy Campus Logo */
        .header__logo a,
        .humberger__menu__logo a {
            font-family: 'Fredoka', sans-serif !important;
            font-size: 38px !important;
            font-weight: 600 !important;
            color: #E99A36 !important;
            letter-spacing: -1px;
            text-decoration: none !important;
            transition: 0.3s ease;
        }

        .header__logo a:hover,
        .humberger__menu__logo a:hover {
            color: #80B435 !important;
        }

        .header__top__left ul li {
            font-size: 13px;
        }

        .header__menu ul li a {
            font-weight: 600;
        }

        .main-content {
            min-height: 500px;
        }

        /* Custom Shopping Cart */
        .header__cart {
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .custom-cart {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none !important;
            padding: 8px 12px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .custom-cart:hover {
            background-color: #f5f8ef;
        }

        .cart-icon {
            width: 44px;
            height: 44px;
            background-color: #80B435;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .custom-cart:hover .cart-icon {
            background-color: #E99A36;
            transform: scale(1.08);
        }

        .cart-text {
            display: flex;
            flex-direction: column;
            line-height: 1.4;
        }

        .cart-text strong {
            color: #222222;
            font-size: 15px;
            font-weight: 600;
        }

        .cart-text small {
            color: #888888;
            font-size: 11px;
        }

        /* Footer */
        .site-footer {
            background-color: #252525;
            color: #ffffff;
            padding: 40px 0 20px;
        }

        .site-footer a {
            color: #dddddd;
            text-decoration: none;
        }

        .site-footer a:hover {
            color: #f28c28;
        }

        .footer-bottom {
            border-top: 1px solid #444444;
            margin-top: 25px;
            padding-top: 18px;
        }

        /* Responsive Design */
        @media (max-width: 767px) {

            .header__logo a,
            .humberger__menu__logo a {
                font-size: 28px !important;
            }

            .header__cart {
                justify-content: flex-start;
            }

            .cart-icon {
                width: 38px;
                height: 38px;
                font-size: 18px;
            }

        }

    </style>

    @stack('styles')
</head>

<body>

<!-- Mobile Menu -->
<div class="humberger__menu__overlay"></div>

<div class="humberger__menu__wrapper">

    <div class="humberger__menu__logo">
        <a href="{{ route('home') }}">Kiddy Campus</a>
    </div>

    <nav class="humberger__menu__nav mobile-menu">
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
                <a href="{{ url('/contact') }}">Contact</a>
            </li>
        </ul>
    </nav>

    <div id="mobile-menu-wrap"></div>

</div>
<!-- Mobile Menu End -->


<!-- Header Section -->
<header class="header">

    <!-- Top Bar -->
    <div class="header__top">
        <div class="container">
            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="header__top__left">
                        <ul>
                            <li>
                                Welcome to Kiddy Campus!
                            </li>
                            <li>
                                Shop the best products for your little ones.
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="container">
        <div class="row align-items-center">

            <!-- Logo -->
            <div class="col-lg-3 col-md-3">
                <div class="header__logo">
                    <a href="{{ route('home') }}" class="kiddy-logo">
                        Kiddy Campus
                    </a>
                </div>
            </div>

            <!-- Navigation -->
            <div class="col-lg-6 col-md-6">
                <nav class="header__menu">
                    <ul>
                        <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                            <a href="{{ route('home') }}">Home</a>
                        </li>

                        <li class="{{ request()->routeIs('shop') ? 'active' : '' }}">
                            <a href="{{ route('shop') }}">Shop</a>
                        </li>

                        <li>
                            <a href="{{ url('/about') }}">About Us</a>
                        </li>

                        <li>
                            <a href="{{ url('/contact') }}">Contact</a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Shopping Cart -->
            <div class="col-lg-3 col-md-3">
                <div class="header__cart">

                    <a href="{{ url('/cart') }}" class="custom-cart">

                        <span class="cart-icon">
                            <i class="icon_bag_alt"></i>
                        </span>

                        <span class="cart-text">
                            <strong>My Cart</strong>
                            <small>View your cart</small>
                        </span>

                    </a>

                </div>
            </div>

        </div>

        <!-- Mobile Menu Button -->
        <div class="humberger__open">
            <span class="icon_menu"></span>
        </div>

    </div>
</header>
<!-- Header Section End -->


<!-- Main Content -->
<main class="main-content">
    @yield('body')
</main>


<!-- Footer Section Begin -->
<footer class="footer spad">
    <div class="container">

        <div class="row">

            <!-- About Kiddy Campus -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="footer__about">

                    <div class="footer__about__logo">
                        <a href="{{ route('home') }}" class="kiddy-logo">
                            Kiddy Campus
                        </a>
                    </div>

                    <p>
                        Making childhood more colorful with quality
                        clothes, toys, shoes and accessories.
                    </p>

                </div>
            </div>


            <!-- Useful Links -->
            <div class="col-lg-4 col-md-6 col-sm-6 offset-lg-1">
                <div class="footer__widget">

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
                    </ul>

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
                    </ul>

                </div>
            </div>


            <!-- Newsletter -->
            <div class="col-lg-4 col-md-12">
                <div class="footer__widget">

                    <h6>Join Our Newsletter Now</h6>

                    <p>
                        Get updates about our latest products
                        and special offers.
                    </p>

                    <form action="#">
                        <input
                            type="email"
                            placeholder="Enter your email"
                        >

                        <button type="submit" class="site-btn">
                            Subscribe
                        </button>
                    </form>

                </div>
            </div>

        </div>


        <!-- Copyright -->
        <div class="row">
            <div class="col-lg-12">

                <div class="footer__copyright">

                    <div class="footer__copyright__text">
                        <p>
                            &copy; {{ date('Y') }} Kiddy Campus.
                            All Rights Reserved.
                            | Template by
                            <a href="https://colorlib.com" target="_blank">
                                Colorlib
                            </a>
                        </p>
                    </div>

                    <div class="footer__copyright__payment">
                        <img
                            src="{{ asset('ogani/img/payment-item.png') }}"
                            alt="Payment Methods"
                        >
                    </div>

                </div>

            </div>
        </div>

    </div>
</footer>
<!-- Footer Section End -->


<!-- Ogani JavaScript Plugins -->
<script src="{{ asset('ogani/js/jquery-3.3.1.min.js') }}"></script>
<script src="{{ asset('ogani/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('ogani/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('ogani/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('ogani/js/jquery.slicknav.js') }}"></script>
<script src="{{ asset('ogani/js/mixitup.min.js') }}"></script>
<script src="{{ asset('ogani/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('ogani/js/main.js') }}"></script>

@stack('scripts')

</body>
</html>
