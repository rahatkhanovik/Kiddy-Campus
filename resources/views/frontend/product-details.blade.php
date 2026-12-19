@extends('layouts.frontend')

@section('title', $product->name . ' | Kiddy Campus')

@section('body')

    <!-- Breadcrumb Section -->
    <section class="breadcrumb-section set-bg"
             data-setbg="{{ asset('ogani/img/breadcrumb.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>{{ $product->name }}</h2>
                        <div class="breadcrumb__option">
                            <a href="{{ route('home') }}">Home</a>
                            <a href="{{ route('shop') }}">Shop</a>
                            <span>{{ $product->name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Details Section -->
    <section class="product-details spad">
        <div class="container">

            <div class="row">

                <!-- Product Image -->
                <div class="col-lg-6 col-md-6">
                    <div class="product__details__pic">

                        <div class="product__details__pic__item">
                            <img
                                class="product__details__pic__item--large"
                                src="{{ $product->image
                                ? asset('storage/' . $product->image)
                                : asset('ogani/img/product/product-1.jpg') }}"
                                alt="{{ $product->name }}"
                            >
                        </div>

                    </div>
                </div>

                <!-- Product Information -->
                <div class="col-lg-6 col-md-6">
                    <div class="product__details__text">

                        <h3>{{ $product->name }}</h3>

                        <!-- Brand and Category -->
                        <ul class="list-unstyled mb-3">

                            <li>
                                <strong>Brand:</strong>
                                {{ $product->brand->name ?? 'N/A' }}
                            </li>

                            <li>
                                <strong>Category:</strong>
                                {{ $product->category->name ?? 'N/A' }}
                            </li>

                        </ul>

                        <!-- Product Description -->
                        <p>
                            {{ $product->description ?? 'No description available.' }}
                        </p>

                        <!-- Product Variants -->
                        @if($product->variants->count() > 0)

                            <div class="product-details-variants mt-4">

                                <h5 class="mb-3">Available Variants</h5>

                                @foreach($product->variants as $variant)

                                    <div class="border rounded p-3 mb-3">

                                        <div class="d-flex justify-content-between align-items-center flex-wrap">

                                            <div>
                                                <strong>SKU:</strong>
                                                {{ $variant->sku }}
                                            </div>

                                            <div>
                                                @if($variant->sale_price !== null && $variant->sale_price > 0)
                                                    <span class="text-muted text-decoration-line-through">
                                                    ৳{{ number_format($variant->price, 2) }}
                                                </span>

                                                    <strong class="text-danger ml-2">
                                                        ৳{{ number_format($variant->sale_price, 2) }}
                                                    </strong>
                                                @else
                                                    <strong>
                                                        ৳{{ number_format($variant->price, 2) }}
                                                    </strong>
                                                @endif
                                            </div>

                                        </div>

                                        <!-- Attribute Values -->
                                        @if($variant->attributeValues->count() > 0)

                                            <div class="mt-2">

                                                @foreach($variant->attributeValues as $attributeValue)

                                                    <span class="badge badge-light border mr-2">
                                                    {{ $attributeValue->attribute->name ?? 'Attribute' }}:
                                                    {{ $attributeValue->value }}
                                                </span>

                                                @endforeach

                                            </div>

                                        @endif

                                        <!-- Stock Information -->
                                        <div class="mt-2">

                                            @if($variant->stock_quantity > 0)
                                                <span class="text-success">
                                                In Stock ({{ $variant->stock_quantity }})
                                            </span>
                                            @else
                                                <span class="text-danger">
                                                Out of Stock
                                            </span>
                                            @endif

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @else

                            <p class="text-danger mt-3">
                                No variants available for this product.
                            </p>

                        @endif


                        <!-- Add to Cart Form -->
                        @if($product->variants->count() > 0)

                            <form action="{{ route('cart.add') }}" method="POST" class="mt-4">

                                @csrf

                                <div class="form-group mb-3">

                                    <label for="variant_id">
                                        <strong>Select Product Variant:</strong>
                                    </label>

                                    <select name="variant_id" id="variant_id" class="form-control" required>

                                        @foreach($product->variants as $variant)

                                            <option
                                                value="{{ $variant->id }}"
                                                {{ $variant->stock_quantity <= 0 ? 'disabled' : '' }}
                                            >

                                                {{ $variant->sku }}

                                                @foreach($variant->attributeValues as $attributeValue)
                                                    - {{ $attributeValue->attribute->name ?? 'Attribute' }}:
                                                    {{ $attributeValue->value }}
                                                @endforeach

                                                - ৳{{ number_format(
                            ($variant->sale_price !== null && $variant->sale_price > 0)
                                ? $variant->sale_price
                                : $variant->price,
                            2
                        ) }}

                                                (Stock: {{ $variant->stock_quantity }})

                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="form-group mb-3">

                                    <label for="quantity">
                                        <strong>Quantity:</strong>
                                    </label>

                                    <input
                                        type="number"
                                        name="quantity"
                                        id="quantity"
                                        value="1"
                                        min="1"
                                        class="form-control"
                                        style="width: 120px;"
                                        required
                                    >

                                </div>

                                <button type="submit" class="primary-btn">
                                    ADD TO CART
                                </button>

                            </form>

                        @endif

                        <!-- Back to Shop -->
                        <a href="{{ route('shop') }}" class="primary-btn mt-3">
                            BACK TO SHOP
                        </a>


                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection
