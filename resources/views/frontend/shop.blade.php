@extends('layouts.frontend')

@section('body')

    <!-- Breadcrumb Section -->
    <section class="breadcrumb-section set-bg"
             data-setbg="{{ asset('ogani/img/breadcrumb.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Shop</h2>
                        <div class="breadcrumb__option">
                            <a href="{{ route('home') }}">Home</a>
                            <span>Shop</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Shop Section -->
    <section class="product spad">
        <div class="container">
            <div class="row">

                <!-- Sidebar -->
                <div class="col-lg-3 col-md-5">
                    <div class="sidebar">

                        <div class="sidebar__item">
                            <h4>Categories</h4>

                            <ul>
                                <li>
                                    <a href="{{ route('shop') }}">All Categories</a>
                                </li>

                                @foreach($categories as $category)
                                    <li>
                                        <a href="{{ route('shop', ['category' => $category->id]) }}">
                                            {{ $category->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                    </div>
                </div>

                <!-- Products -->
                <div class="col-lg-9 col-md-7">

                    <div class="row">

                        @forelse($products as $product)

                            @php
                                $variant = $product->variants->first();
                            @endphp

                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="product__item">

                                    <div class="product__item__pic set-bg"
                                         data-setbg="{{ $product->image ? asset('storage/' . $product->image) : asset('ogani/img/product/product-1.jpg') }}">


                                        <ul class="product__item__pic__hover">

                                            <li>
                                                <a href="#">
                                                    <i class="icon_heart_alt"></i>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="#">
                                                    <i class="icon_refresh"></i>
                                                </a>
                                            </li>

                                            <li>
                                                <a href="{{ route('product.details', $product->id) }}">
                                                    <i class="icon_bag_alt"></i>
                                                </a>
                                            </li>

                                        </ul>


                                    </div>

                                    <div class="product__item__text">
                                        <h6>
                                            <a href="{{ route('product.details', $product->id) }}">
                                                {{ $product->name }}
                                            </a>
                                        </h6>

                                        @if($variant)
                                            @if($variant->sale_price !== null && $variant->sale_price > 0)
                                                <h5>৳{{ number_format($variant->sale_price, 2) }}</h5>
                                            @else
                                                <h5>৳{{ number_format($variant->price, 2) }}</h5>
                                            @endif
                                        @else
                                            <h5>Price unavailable</h5>
                                        @endif
                                        <div class="mt-3">
                                            <a href="{{ route('product.details', $product->id) }}"
                                               class="site-btn">
                                                VIEW DETAILS
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        @empty
                            <div class="col-12 text-center">
                                <p>No products available.</p>
                            </div>
                        @endforelse

                    </div>

                    <!-- Pagination -->
                    <div class="product__pagination">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection
