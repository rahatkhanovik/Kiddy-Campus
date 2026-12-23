@extends('layouts.frontend')

@section('title', 'Kiddy Campus - Home')

@push('styles')
    <style>

        /* General Homepage Styling */

        .kc-home-section {
            padding: 65px 0;
        }

        .kc-section-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .kc-section-heading h2 {
            font-size: 30px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 12px;
        }

        .kc-section-heading span {
            display: block;
            width: 50px;
            height: 3px;
            background: #80b435;
            margin: auto;
        }


        /* Search Bar */

        .kc-home-search {
            margin: 25px 0 20px;
        }

        .kc-home-search form {
            display: flex;
            width: 100%;
            border: 1px solid #eeeeee;
            background: #ffffff;
            height: 52px;
        }

        .kc-home-search input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            padding: 0 18px;
            font-size: 13px;
        }

        .kc-home-search button {
            border: none;
            background: #80b435;
            color: white;
            padding: 0 28px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: 0.3s;
        }

        .kc-home-search button:hover {
            background: #6b9828;
        }


        /* Hero Banner */

        .kc-hero-banner {
            min-height: 390px;
            width: 100%;
            border-radius: 10px;
            background: linear-gradient(120deg, #fff1e7, #fce8f0, #edf2ff);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 50px 25px;
            margin-bottom: 15px;
        }

        .kc-hero-content {
            max-width: 650px;
        }

        .kc-hero-content .subtitle {
            color: #80a83b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .kc-hero-content h1 {
            font-size: 43px;
            font-weight: 700;
            line-height: 1.3;
            color: #252525;
            margin: 18px 0;
        }

        .kc-hero-content p {
            font-size: 15px;
            color: #777777;
            margin-bottom: 25px;
        }

        .kc-hero-button {
            display: inline-block;
            background: #80b435;
            color: #ffffff !important;
            padding: 14px 30px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: 0.3s;
        }

        .kc-hero-button:hover {
            background: #6b9828;
        }


        /* Category Cards */

        .kc-category-card {
            display: block;
            position: relative;
            height: 220px;
            background: #f7f4f5;
            overflow: hidden;
            border-radius: 5px;
            transition: 0.3s;
        }

        .kc-category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .kc-category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .kc-category-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #faf5f5, #f1edf1);
        }

        .kc-category-placeholder i {
            font-size: 38px;
            color: #d8cbd0;
        }

        .kc-category-name {
            position: absolute;
            bottom: 14px;
            left: 12px;
            right: 12px;
            padding: 11px 8px;
            text-align: center;
            background: rgba(255,255,255,0.95);
            color: #252525;
            font-size: 14px;
            font-weight: 600;
        }


        /* Premium Product Cards */

        .kc-product-card {
            background: #ffffff;
            text-align: center;
            margin-bottom: 28px;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #f0f0f0;
            transition: all 0.3s ease;
            height: calc(100% - 28px);
        }

        .kc-product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.09);
            border-color: transparent;
        }

        .kc-product-image {
            height: 250px;
            background: #fafafa;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            border-radius: 0;
        }

        .kc-product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 15px;
            transition: transform 0.4s ease;
        }

        .kc-product-card:hover .kc-product-image img {
            transform: scale(1.07);
        }

        .kc-product-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #d5d5d5;
            background: #fafafa;
        }

        .kc-product-placeholder i {
            font-size: 42px;
        }

        .kc-product-info {
            padding: 17px 12px 20px;
        }

        .kc-product-info h6 {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.5;
            margin-bottom: 10px;
            min-height: 42px;
        }

        .kc-product-info h6 a {
            color: #252525;
            text-decoration: none;
            transition: 0.3s;
        }

        .kc-product-info h6 a:hover {
            color: #80b435;
        }

        .kc-product-price {
            font-size: 15px;
            font-weight: 700;
            color: #80a832;
        }

        .kc-old-price {
            color: #999999;
            font-size: 12px;
            font-weight: 400;
            text-decoration: line-through;
            margin-left: 5px;
        }


        /* Add to Cart Button */

        .kc-cart-button {
            display: block;
            width: 100%;
            border: none;
            border-radius: 5px;
            background: #80b435;
            color: #ffffff;
            padding: 12px 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
        }

        .kc-cart-button:hover {
            background: #6b9828;
            color: #ffffff;
        }

        .kc-cart-button:disabled {
            background: #cccccc;
            color: #ffffff;
            cursor: not-allowed;
            opacity: 0.7;
        }


        /* Variant Selection Panel */

        .kc-variant-panel {
            margin-top: 12px;
            padding: 14px;
            background: #ffffff;
            border: 1px solid #eaeaea;
            border-radius: 8px;
            text-align: left;
            width: 100%;
            box-sizing: border-box;
            animation: kcPanelShow 0.25s ease;
        }

        .kc-variant-panel[hidden] {
            display: none !important;
        }

        @keyframes kcPanelShow {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .kc-variant-heading {
            font-size: 13px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 4px;
        }

        .kc-variant-subheading {
            font-size: 11px;
            color: #999999;
            margin-bottom: 12px;
        }

        .kc-variant-option {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 100%;
            padding: 11px 9px;
            margin-bottom: 8px;
            border: 1px solid #eaeaea;
            border-radius: 7px;
            background: #ffffff;
            cursor: pointer;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        .kc-variant-option:hover {
            border-color: #a4c875;
            background: #fbfdf8;
        }

        .kc-variant-option:has(input:checked) {
            border-color: #80b435;
            background: #f7faef;
            box-shadow: 0 0 0 1px rgba(128, 180, 53, 0.12);
        }

        .kc-variant-option input[type="radio"] {
            flex-shrink: 0;
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: #80b435;
            cursor: pointer;
        }

        .kc-variant-details {
            flex: 1;
            min-width: 0;
        }

        .kc-variant-details strong {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #333333;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .kc-variant-details small {
            display: block;
            font-size: 10px;
            color: #999999;
            margin-top: 3px;
        }

        .kc-variant-price {
            flex-shrink: 0;
            text-align: right;
            font-size: 12px;
            font-weight: 700;
            color: #80a832;
            white-space: nowrap;
        }

        .kc-variant-stock {
            display: block;
            font-size: 10px;
            color: #28a745;
            font-weight: 500;
            margin-top: 3px;
        }

        .kc-variant-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        .kc-variant-actions .kc-cart-button {
            flex: 1;
            margin: 0;
        }

        .kc-cancel-variant {
            border: 1px solid #e5e5e5;
            background: #ffffff;
            color: #777777;
            border-radius: 5px;
            padding: 10px 12px;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .kc-cancel-variant:hover {
            background: #f5f5f5;
            color: #333333;
        }


        /* Discount Badge */

        .kc-discount-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            background: #e74c3c;
            color: #ffffff;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            letter-spacing: 0.3px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.12);
        }


        /* Empty Products */

        .kc-empty-products {
            background: #f8f8f8;
            border-radius: 8px;
            padding: 55px 20px;
            text-align: center;
        }

        .kc-empty-products i {
            font-size: 42px;
            color: #80b435;
            margin-bottom: 15px;
        }

        .kc-empty-products h4 {
            font-size: 20px;
            font-weight: 600;
        }

        .kc-empty-products p {
            color: #888888;
            font-size: 13px;
        }


        /* Responsive */

        @media (max-width: 767px) {

            .kc-home-section {
                padding: 40px 0;
            }

            .kc-hero-banner {
                min-height: 300px;
            }

            .kc-hero-content h1 {
                font-size: 30px;
            }

            .kc-section-heading h2 {
                font-size: 25px;
            }

            .kc-category-card {
                height: 180px;
            }

            .kc-product-image {
                height: 190px;
            }

            .kc-product-info {
                padding: 13px 8px 16px;
            }

            .kc-product-info h6 {
                font-size: 13px;
                min-height: 39px;
            }

            .kc-product-price {
                font-size: 13px;
            }

        }

        @media (max-width: 480px) {

            .kc-home-search button {
                padding: 0 15px;
            }

            .kc-hero-content h1 {
                font-size: 26px;
            }

            .kc-product-image {
                height: 165px;
            }

            .kc-product-image img {
                padding: 10px;
            }

            .kc-product-info h6 {
                font-size: 12px;
            }

            .kc-discount-badge {
                top: 8px;
                left: 8px;
                padding: 5px 7px;
                font-size: 10px;
            }

            .kc-cart-button {
                font-size: 10px;
                padding: 10px 5px;
            }

            .kc-variant-panel {
                padding: 9px;
            }

            .kc-variant-option {
                padding: 9px 6px;
                gap: 6px;
            }

            .kc-variant-details strong {
                font-size: 10px;
            }

            .kc-variant-details small {
                font-size: 9px;
            }

            .kc-variant-price {
                font-size: 10px;
            }

            .kc-variant-actions {
                flex-direction: column;
            }

            .kc-cancel-variant {
                width: 100%;
            }

        }

        /* Make Homepage Content Wider */
        .container {
            width: 92% !important;
            max-width: 1400px !important;
        }

        /* Responsive Width */
        @media (max-width: 767px) {
            .container {
                width: 94% !important;
            }
        }

    </style>
@endpush


@section('body')

    {{-- Search Section --}}

    <section class="kc-home-search">
        <div class="container">

            <form action="{{ route('shop') }}" method="GET">

                <input
                    type="text"
                    name="search"
                    placeholder="Search for kids clothes, toys, shoes..."
                    value="{{ request('search') }}"
                >

                <button type="submit">
                    SEARCH
                </button>

            </form>

        </div>
    </section>


    {{-- Cart Messages --}}

    <section class="container">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

    </section>


    {{-- Hero Banner --}}

    <section>
        <div class="container">

            <div class="kc-hero-banner">

                <div class="kc-hero-content">

                    <span class="subtitle">
                        WELCOME TO KIDDY CAMPUS
                    </span>

                    <h1>
                        Everything Little Ones Need
                    </h1>

                    <p>
                        Discover clothes, toys, shoes and more
                        for your little ones.
                    </p>

                    <a href="{{ route('shop') }}" class="kc-hero-button">
                        SHOP NOW
                    </a>

                </div>

            </div>

        </div>
    </section>


    {{-- Shop by Category --}}

    @if($categories->isNotEmpty())

        <section class="kc-home-section">

            <div class="container">

                <div class="kc-section-heading">
                    <h2>Shop by Category</h2>
                    <span></span>
                </div>

                <div class="row justify-content-center">

                    @foreach($categories as $category)

                        <div class="col-lg-3 col-md-4 col-6 mb-4">

                            <a href="{{ route('shop', ['category' => $category->id]) }}"
                               class="kc-category-card">

                                @if($category->image)

                                    <img
                                        src="{{ asset('storage/' . $category->image) }}"
                                        alt="{{ $category->name }}"
                                    >

                                @else

                                    <div class="kc-category-placeholder">
                                        <i class="fa fa-image"></i>
                                    </div>

                                @endif

                                <div class="kc-category-name">
                                    {{ $category->name }}
                                </div>

                            </a>

                        </div>

                    @endforeach

                </div>

            </div>

        </section>

    @endif


    {{-- Our Products Section --}}

    <section class="kc-home-section" style="background: #fafafa;">

        <div class="container">

            <div class="kc-section-heading">
                <h2>Our Products</h2>
                <span></span>
            </div>

            @if($latestProducts->isNotEmpty())

                @php
                    $featuredCategories = $latestProducts
                        ->pluck('category')
                        ->filter()
                        ->unique('id');
                @endphp

                <div class="featured__controls">

                    <ul>

                        <li class="active" data-filter="*">
                            All
                        </li>

                        @foreach($featuredCategories as $category)

                            <li data-filter=".category-{{ $category->id }}">
                                {{ $category->name }}
                            </li>

                        @endforeach

                    </ul>

                </div>


                <div class="row featured__filter justify-content-center">

                    @foreach($latestProducts as $product)

                        @php
                            $variant = $product->variants->first();

                            $availableVariants = $product->variants
                                ->where('status', 1)
                                ->where('stock_quantity', '>', 0);

                            $hasDiscount = $variant
                                && $variant->sale_price !== null
                                && $variant->sale_price > 0
                                && $variant->price > 0
                                && $variant->sale_price < $variant->price;

                            $discount = $hasDiscount
                                ? round((($variant->price - $variant->sale_price) / $variant->price) * 100)
                                : 0;
                        @endphp

                        <div class="col-lg-3 col-md-4 col-sm-6 col-6 mix
                            @if($product->category)
                                category-{{ $product->category->id }}
                            @endif
                        ">

                            <div class="kc-product-card">

                                <a href="{{ route('product.details', $product->id) }}">

                                    <div class="kc-product-image">

                                        @if($hasDiscount)

                                            <span class="kc-discount-badge">
                                                {{ $discount }}% OFF
                                            </span>

                                        @endif

                                        @if($product->image)

                                            <img
                                                src="{{ asset('storage/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                            >

                                        @else

                                            <div class="kc-product-placeholder">
                                                <i class="fa fa-image"></i>
                                            </div>

                                        @endif

                                    </div>

                                </a>


                                <div class="kc-product-info">

                                    <h6>
                                        <a href="{{ route('product.details', $product->id) }}">
                                            {{ $product->name }}
                                        </a>
                                    </h6>

                                    @if($variant)

                                        @if($hasDiscount)

                                            <div class="kc-product-price">
                                                ৳{{ number_format($variant->sale_price, 2) }}

                                                <span class="kc-old-price">
                                                    ৳{{ number_format($variant->price, 2) }}
                                                </span>
                                            </div>

                                        @else

                                            <div class="kc-product-price">
                                                ৳{{ number_format($variant->price, 2) }}
                                            </div>

                                        @endif

                                    @else

                                        <div class="kc-product-price">
                                            Price unavailable
                                        </div>

                                    @endif


                                    {{-- Add to Cart and Variant Selection --}}

                                    <div class="mt-3">

                                        @if($availableVariants->count() > 0)

                                            @php
                                                $cartPanelId = 'home-cart-options-our-' . $product->id;
                                            @endphp

                                            <button
                                                type="button"
                                                class="kc-cart-button kc-show-variants"
                                                data-target="{{ $cartPanelId }}"
                                            >
                                                ADD TO CART
                                            </button>

                                            <div id="{{ $cartPanelId }}"
                                                 class="kc-variant-panel"
                                                 hidden>

                                                <form action="{{ route('cart.add') }}" method="POST">

                                                    @csrf

                                                    <div class="kc-variant-heading">
                                                        Choose Your Option
                                                    </div>

                                                    <div class="kc-variant-subheading">
                                                        Select the variant you want to purchase.
                                                    </div>

                                                    @foreach($availableVariants as $availableVariant)

                                                        <label class="kc-variant-option">

                                                            <input
                                                                type="radio"
                                                                name="variant_id"
                                                                value="{{ $availableVariant->id }}"
                                                                required
                                                            >

                                                            <div class="kc-variant-details">

                                                                <strong>
                                                                    {{ $availableVariant->sku }}

                                                                    @foreach($availableVariant->attributeValues as $attributeValue)
                                                                        · {{ $attributeValue->attribute->name ?? 'Attribute' }}:
                                                                        {{ $attributeValue->value }}
                                                                    @endforeach
                                                                </strong>

                                                                <small>
                                                                    Available quantity:
                                                                    {{ $availableVariant->stock_quantity }}
                                                                </small>

                                                            </div>

                                                            <div class="kc-variant-price">

                                                                ৳{{ number_format(
                                                                    ($availableVariant->sale_price !== null && $availableVariant->sale_price > 0)
                                                                        ? $availableVariant->sale_price
                                                                        : $availableVariant->price,
                                                                    2
                                                                ) }}

                                                                <span class="kc-variant-stock">
                                                                    In Stock
                                                                </span>

                                                            </div>

                                                        </label>

                                                    @endforeach

                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="kc-variant-actions">

                                                        <button type="submit" class="kc-cart-button">
                                                            CONFIRM & ADD TO CART
                                                        </button>

                                                        <button
                                                            type="button"
                                                            class="kc-cancel-variant"
                                                        >
                                                            CANCEL
                                                        </button>

                                                    </div>

                                                </form>

                                            </div>

                                        @else

                                            <button type="button"
                                                    class="kc-cart-button"
                                                    disabled>
                                                OUT OF STOCK
                                            </button>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="kc-empty-products">

                    <i class="fa fa-shopping-bag"></i>

                    <h4>No Products Available Yet</h4>

                    <p>
                        New products will appear here once added.
                    </p>

                </div>

            @endif

        </div>

    </section>


    {{-- Best Sellers Section --}}

    @if($bestSellerProducts->isNotEmpty())

        <section class="kc-home-section" style="background: #ffffff;">

            <div class="container">

                <div class="kc-section-heading">
                    <h2>Best Sellers</h2>
                    <span></span>
                </div>

                <div class="row justify-content-center">

                    @foreach($bestSellerProducts as $product)

                        @php
                            $variant = $product->variants->first();

                            $availableVariants = $product->variants
                                ->where('status', 1)
                                ->where('stock_quantity', '>', 0);

                            $hasDiscount = $variant
                                && $variant->sale_price !== null
                                && $variant->sale_price > 0
                                && $variant->price > 0
                                && $variant->sale_price < $variant->price;

                            $discount = $hasDiscount
                                ? round((($variant->price - $variant->sale_price) / $variant->price) * 100)
                                : 0;
                        @endphp

                        <div class="col-lg-3 col-md-4 col-sm-6 col-6">

                            <div class="kc-product-card">

                                <a href="{{ route('product.details', $product->id) }}">

                                    <div class="kc-product-image">

                                        @if($hasDiscount)

                                            <span class="kc-discount-badge">
                                                {{ $discount }}% OFF
                                            </span>

                                        @endif

                                        @if($product->image)

                                            <img
                                                src="{{ asset('storage/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                            >

                                        @else

                                            <div class="kc-product-placeholder">
                                                <i class="fa fa-image"></i>
                                            </div>

                                        @endif

                                    </div>

                                </a>


                                <div class="kc-product-info">

                                    <h6>
                                        <a href="{{ route('product.details', $product->id) }}">
                                            {{ $product->name }}
                                        </a>
                                    </h6>

                                    @if($variant)

                                        @if($hasDiscount)

                                            <div class="kc-product-price">
                                                ৳{{ number_format($variant->sale_price, 2) }}

                                                <span class="kc-old-price">
                                                    ৳{{ number_format($variant->price, 2) }}
                                                </span>
                                            </div>

                                        @else

                                            <div class="kc-product-price">
                                                ৳{{ number_format($variant->price, 2) }}
                                            </div>

                                        @endif

                                    @else

                                        <div class="kc-product-price">
                                            Price unavailable
                                        </div>

                                    @endif


                                    {{-- Add to Cart and Variant Selection --}}

                                    <div class="mt-3">

                                        @if($availableVariants->count() > 0)

                                            @php
                                                $cartPanelId = 'home-cart-options-best-' . $product->id;
                                            @endphp

                                            <button
                                                type="button"
                                                class="kc-cart-button kc-show-variants"
                                                data-target="{{ $cartPanelId }}"
                                            >
                                                ADD TO CART
                                            </button>

                                            <div id="{{ $cartPanelId }}"
                                                 class="kc-variant-panel"
                                                 hidden>

                                                <form action="{{ route('cart.add') }}" method="POST">

                                                    @csrf

                                                    <div class="kc-variant-heading">
                                                        Choose Your Option
                                                    </div>

                                                    <div class="kc-variant-subheading">
                                                        Select the variant you want to purchase.
                                                    </div>

                                                    @foreach($availableVariants as $availableVariant)

                                                        <label class="kc-variant-option">

                                                            <input
                                                                type="radio"
                                                                name="variant_id"
                                                                value="{{ $availableVariant->id }}"
                                                                required
                                                            >

                                                            <div class="kc-variant-details">

                                                                <strong>
                                                                    {{ $availableVariant->sku }}

                                                                    @foreach($availableVariant->attributeValues as $attributeValue)
                                                                        · {{ $attributeValue->attribute->name ?? 'Attribute' }}:
                                                                        {{ $attributeValue->value }}
                                                                    @endforeach
                                                                </strong>

                                                                <small>
                                                                    Available quantity:
                                                                    {{ $availableVariant->stock_quantity }}
                                                                </small>

                                                            </div>

                                                            <div class="kc-variant-price">

                                                                ৳{{ number_format(
                                                                    ($availableVariant->sale_price !== null && $availableVariant->sale_price > 0)
                                                                        ? $availableVariant->sale_price
                                                                        : $availableVariant->price,
                                                                    2
                                                                ) }}

                                                                <span class="kc-variant-stock">
                                                                    In Stock
                                                                </span>

                                                            </div>

                                                        </label>

                                                    @endforeach

                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="kc-variant-actions">

                                                        <button type="submit" class="kc-cart-button">
                                                            CONFIRM & ADD TO CART
                                                        </button>

                                                        <button
                                                            type="button"
                                                            class="kc-cancel-variant"
                                                        >
                                                            CANCEL
                                                        </button>

                                                    </div>

                                                </form>

                                            </div>

                                        @else

                                            <button type="button"
                                                    class="kc-cart-button"
                                                    disabled>
                                                OUT OF STOCK
                                            </button>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </section>

    @endif


    {{-- Hot Deals Section --}}

    @if($hotDeals->isNotEmpty())

        <section class="kc-home-section" style="background: #fafafa;">

            <div class="container">

                <div class="kc-section-heading">
                    <h2>Hot Deals</h2>
                    <span></span>
                </div>

                <div class="row justify-content-center">

                    @foreach($hotDeals as $product)

                        @php
                            $variant = $product->variants->first();

                            $availableVariants = $product->variants
                                ->where('status', 1)
                                ->where('stock_quantity', '>', 0);

                            $hasDiscount = $variant
                                && $variant->sale_price !== null
                                && $variant->sale_price > 0
                                && $variant->price > 0
                                && $variant->sale_price < $variant->price;

                            $discount = $hasDiscount
                                ? round((($variant->price - $variant->sale_price) / $variant->price) * 100)
                                : 0;
                        @endphp

                        <div class="col-lg-3 col-md-4 col-sm-6 col-6">

                            <div class="kc-product-card">

                                <a href="{{ route('product.details', $product->id) }}">

                                    <div class="kc-product-image">

                                        @if($hasDiscount)

                                            <span class="kc-discount-badge">
                                                {{ $discount }}% OFF
                                            </span>

                                        @endif

                                        @if($product->image)

                                            <img
                                                src="{{ asset('storage/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                            >

                                        @else

                                            <div class="kc-product-placeholder">
                                                <i class="fa fa-image"></i>
                                            </div>

                                        @endif

                                    </div>

                                </a>


                                <div class="kc-product-info">

                                    <h6>
                                        <a href="{{ route('product.details', $product->id) }}">
                                            {{ $product->name }}
                                        </a>
                                    </h6>

                                    @if($variant)

                                        @if($hasDiscount)

                                            <div class="kc-product-price">
                                                ৳{{ number_format($variant->sale_price, 2) }}

                                                <span class="kc-old-price">
                                                    ৳{{ number_format($variant->price, 2) }}
                                                </span>
                                            </div>

                                        @else

                                            <div class="kc-product-price">
                                                ৳{{ number_format($variant->price, 2) }}
                                            </div>

                                        @endif

                                    @else

                                        <div class="kc-product-price">
                                            Price unavailable
                                        </div>

                                    @endif


                                    {{-- Add to Cart and Variant Selection --}}

                                    <div class="mt-3">

                                        @if($availableVariants->count() > 0)

                                            @php
                                                $cartPanelId = 'home-cart-options-deals-' . $product->id;
                                            @endphp

                                            <button
                                                type="button"
                                                class="kc-cart-button kc-show-variants"
                                                data-target="{{ $cartPanelId }}"
                                            >
                                                ADD TO CART
                                            </button>

                                            <div id="{{ $cartPanelId }}"
                                                 class="kc-variant-panel"
                                                 hidden>

                                                <form action="{{ route('cart.add') }}" method="POST">

                                                    @csrf

                                                    <div class="kc-variant-heading">
                                                        Choose Your Option
                                                    </div>

                                                    <div class="kc-variant-subheading">
                                                        Select the variant you want to purchase.
                                                    </div>

                                                    @foreach($availableVariants as $availableVariant)

                                                        <label class="kc-variant-option">

                                                            <input
                                                                type="radio"
                                                                name="variant_id"
                                                                value="{{ $availableVariant->id }}"
                                                                required
                                                            >

                                                            <div class="kc-variant-details">

                                                                <strong>
                                                                    {{ $availableVariant->sku }}

                                                                    @foreach($availableVariant->attributeValues as $attributeValue)
                                                                        · {{ $attributeValue->attribute->name ?? 'Attribute' }}:
                                                                        {{ $attributeValue->value }}
                                                                    @endforeach
                                                                </strong>

                                                                <small>
                                                                    Available quantity:
                                                                    {{ $availableVariant->stock_quantity }}
                                                                </small>

                                                            </div>

                                                            <div class="kc-variant-price">

                                                                ৳{{ number_format(
                                                                    ($availableVariant->sale_price !== null && $availableVariant->sale_price > 0)
                                                                        ? $availableVariant->sale_price
                                                                        : $availableVariant->price,
                                                                    2
                                                                ) }}

                                                                <span class="kc-variant-stock">
                                                                    In Stock
                                                                </span>

                                                            </div>

                                                        </label>

                                                    @endforeach

                                                    <input type="hidden" name="quantity" value="1">

                                                    <div class="kc-variant-actions">

                                                        <button type="submit" class="kc-cart-button">
                                                            CONFIRM & ADD TO CART
                                                        </button>

                                                        <button
                                                            type="button"
                                                            class="kc-cancel-variant"
                                                        >
                                                            CANCEL
                                                        </button>

                                                    </div>

                                                </form>

                                            </div>

                                        @else

                                            <button type="button"
                                                    class="kc-cart-button"
                                                    disabled>
                                                OUT OF STOCK
                                            </button>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </section>

    @endif


    {{-- Variant Selection JavaScript --}}

    <script>
        document.addEventListener('click', function (event) {

            // Open Variant Selection Panel

            const showButton = event.target.closest('.kc-show-variants');

            if (showButton) {

                const targetId = showButton.getAttribute('data-target');
                const panel = document.getElementById(targetId);

                if (!panel) {
                    return;
                }

                panel.hidden = false;
                showButton.style.display = 'none';

                return;
            }


            // Close Variant Selection Panel

            const cancelButton = event.target.closest('.kc-cancel-variant');

            if (cancelButton) {

                const panel = cancelButton.closest('.kc-variant-panel');

                if (!panel) {
                    return;
                }

                panel.hidden = true;

                const productArea = panel.parentElement;
                const showButton = productArea.querySelector('.kc-show-variants');

                if (showButton) {
                    showButton.style.display = 'block';
                }

            }

        });
    </script>

@endsection
