@extends('layouts.app')

@section('title', 'Create Product Variant')

@section('body')
    <div class="container-fluid">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title mb-4">
                        Create Product Variant
                    </h4>

                    <div class="alert alert-info">
                        <strong>Product:</strong> {{ $product->name }}
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('product.variant.store', $product->id) }}"
                          id="variant-form">

                        @csrf

                        <!-- SKU -->
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                SKU <span class="text-danger">*</span>
                            </label>

                            <div class="col-sm-9">
                                <input type="text"
                                       name="sku"
                                       value="{{ old('sku') }}"
                                       class="form-control"
                                       placeholder="Example: BTS-S-RED"
                                       required>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                Price <span class="text-danger">*</span>
                            </label>

                            <div class="col-sm-9">
                                <input type="number"
                                       name="price"
                                       value="{{ old('price') }}"
                                       class="form-control"
                                       step="0.01"
                                       min="0"
                                       placeholder="Enter regular price"
                                       required>
                            </div>
                        </div>

                        <!-- Sale Price -->
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                Sale Price
                            </label>

                            <div class="col-sm-9">
                                <input type="number"
                                       name="sale_price"
                                       value="{{ old('sale_price') }}"
                                       class="form-control"
                                       step="0.01"
                                       min="0"
                                       placeholder="Enter discounted price (optional)">
                            </div>
                        </div>

                        <!-- Stock Quantity -->
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                Stock Quantity <span class="text-danger">*</span>
                            </label>

                            <div class="col-sm-9">
                                <input type="number"
                                       name="stock_quantity"
                                       value="{{ old('stock_quantity', 0) }}"
                                       class="form-control"
                                       min="0"
                                       required>
                            </div>
                        </div>

                        <!-- Attribute Selection -->
                        <hr>

                        <h5 class="mb-3">Product Attributes</h5>

                        <p class="text-muted">
                            Select the relevant value for each attribute.
                            Attributes that do not apply to this variant can be left blank.
                        </p>

                        @foreach($attributes as $attribute)

                            <div class="form-group row mb-4">

                                <label class="col-sm-3 col-form-label">
                                    {{ $attribute->name }}
                                </label>

                                <div class="col-sm-9">

                                    <select name="attribute_values[]"
                                            class="form-control attribute-select">

                                        <option value="">
                                            Select {{ $attribute->name }}
                                        </option>

                                        @foreach($attribute->values as $value)

                                            <option value="{{ $value->id }}"
                                                @selected(
                                                    (string) old('attribute_values.' . $loop->parent->index) === (string) $value->id
                                                )>
                                                {{ $value->value }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>
                            </div>

                        @endforeach

                        <hr>

                        <!-- Status -->
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                Status
                            </label>

                            <div class="col-sm-9">
                                <select name="status" class="form-control">
                                    <option value="1" selected>Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="form-group row justify-content-end">
                            <div class="col-sm-9">

                                <a href="{{ route('product.variant', $product->id) }}"
                                   class="btn btn-danger">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    Save Variant
                                </button>

                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('variant-form').addEventListener('submit', function () {

            document.querySelectorAll('.attribute-select').forEach(function (select) {

                if (select.value === '') {
                    select.disabled = true;
                }

            });

        });
    </script>

@endsection
