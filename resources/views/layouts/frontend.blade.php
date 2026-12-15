<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Kiddy Campus')</title>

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
        .header__logo a {
            font-size: 28px;
            font-weight: 700;
            color: #f28c28;
            text-decoration: none;
        }

        .header__logo a:hover {
            color: #e47716;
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

        @media (max-width: 767px) {
            .header__logo a {
                font-size: 24px;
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
                    <a href="{{ route('home') }}">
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

            <!-- Cart -->
            <div class="col-lg-3 col-md-3">
                <div class="header__cart">
                    <ul>
                        <li>
                            <a href="{{ url('/cart') }}">
                                <span class="icon_bag_alt"></span>
                            </a>
                        </li>
                    </ul>

                    <div class="header__cart__price">
                        <a href="{{ url('/cart') }}">My Cart</a>
                    </div>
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
    @yield('content')
</main>


<!-- Footer -->
<footer class="site-footer">
    <div class="container">

        <div class="row">

            <div class="col-md-6 mb-4">
                <h4>Kiddy Campus</h4>

                <p>
                    Making childhood more colorful with quality
                    clothes, toys, shoes and accessories.
                </p>
            </div>

            <div class="col-md-3 mb-4">
                <h5>Quick Links</h5>

                <p><a href="{{ route('home') }}">Home</a></p>
                <p><a href="{{ route('shop') }}">Shop</a></p>
                <p><a href="{{ url('/about') }}">About Us</a></p>
                <p><a href="{{ url('/contact') }}">Contact</a></p>
            </div>

            <div class="col-md-3 mb-4">
                <h5>Customer Service</h5>

                <p>Shopping Information</p>
                <p>Privacy Policy</p>
                <p>Terms & Conditions</p>
            </div>

        </div>

        <div class="footer-bottom text-center">
            <p class="mb-0">
                &copy; {{ date('Y') }} Kiddy Campus.
                All Rights Reserved.
            </p>
        </div>

    </div>
</footer>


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
