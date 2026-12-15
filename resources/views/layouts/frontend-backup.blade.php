<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Kiddy Campus')</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!-- Custom Frontend CSS -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            color: #333;
        }

        .top-bar {
            background-color: #f8f1e9;
            padding: 8px 0;
            font-size: 13px;
        }

        .main-header {
            padding: 18px 0;
            border-bottom: 1px solid #eeeeee;
        }

        .site-logo {
            font-size: 28px;
            font-weight: bold;
            color: #f28c28;
            text-decoration: none;
        }

        .site-logo:hover {
            color: #e47716;
            text-decoration: none;
        }

        .main-nav {
            background-color: #ffffff;
            border-bottom: 1px solid #eeeeee;
        }

        .main-nav .nav-link {
            color: #333333;
            font-weight: 600;
            padding: 15px 18px !important;
        }

        .main-nav .nav-link:hover {
            color: #f28c28;
        }

        .cart-link {
            background-color: #f28c28;
            color: white !important;
            border-radius: 5px;
            padding: 9px 16px !important;
        }

        .cart-link:hover {
            background-color: #e47716;
        }

        .main-content {
            min-height: 500px;
            padding-top: 30px;
            padding-bottom: 50px;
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
            .site-logo {
                font-size: 23px;
            }

            .main-nav .nav-link {
                padding: 10px 5px !important;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                Welcome to Kiddy Campus! Shop the best products for your little ones.
            </div>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-7 col-md-4">
                <a href="{{ url('/') }}" class="site-logo">
                    Kiddy Campus
                </a>
            </div>

            <div class="col-5 col-md-8 text-right">
                <a href="{{ url('/cart') }}" class="btn cart-link">
                    My Cart
                </a>
            </div>

        </div>
    </div>
</header>

<!-- Navigation -->
<nav class="navbar navbar-expand-md navbar-light main-nav">
    <div class="container">

        <button class="navbar-toggler"
                type="button"
                data-toggle="collapse"
                data-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/shop') }}">
                        Shop
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/about') }}">
                        About Us
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/contact') }}">
                        Contact
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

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

                <p><a href="{{ url('/') }}">Home</a></p>
                <p><a href="{{ url('/shop') }}">Shop</a></p>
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

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS Dependencies -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

@stack('scripts')

</body>
</html>
