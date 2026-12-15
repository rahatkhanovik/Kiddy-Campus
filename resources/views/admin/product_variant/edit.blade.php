@extends('layouts.app')

@section('title', 'Edit Product Variant')

@section('body')
    <div class="container-fluid">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                    <h4 class="card-title mb-4">Edit Product Variant</h4>

                    <div class="alert alert-info">
                        <strong>Product:</strong> {{ $variant->product->name }}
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

                    @php
                        $selectedValues = collect(
                            old('attribute_values', $variant->attributeValues->pluck('id')->toArray())
                        )->map(fn($id) => (string) $id)->all();
                    @endphp

                    <form method="POST"
                          action="{{ route('product.variant.update', $variant->id) }}"
                          id="variant-form">

                        @csrf

                        {{-- SKU --}}
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                SKU <span class="text-danger">*</span>
                            </label>

                            <div class="col-sm-9">
                                <input type="text"
                                       name="sku"
                                       value="{{ old('sku', $variant->sku) }}"
                                       class="form-control"
                                       required>
                            </div>
                        </div>

                        {{-- Price --}}
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                Price <span class="text-danger">*</span>
                            </label>

                            <div class="col-sm-9">
                                <input type="number"
                                       name="price"
                                       value="{{ old('price', $variant->price) }}"
                                       class="form-control"
                                       step="0.01"
                                       min="0"
                                       required>
                            </div>
                        </div>

                        {{-- Sale Price --}}
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                Sale Price
                            </label>

                            <div class="col-sm-9">
                                <input type="number"
                                       name="sale_price"
                                       value="{{ old('sale_price', $variant->sale_price) }}"
                                       class="form-control"
                                       step="0.01"
                                       min="0">
                            </div>
                        </div>

                        {{-- Stock Quantity --}}
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                Stock Quantity <span class="text-danger">*</span>
                            </label>

                            <div class="col-sm-9">
                                <input type="number"
                                       name="stock_quantity"
                                       value="{{ old('stock_quantity', $variant->stock_quantity) }}"
                                       class="form-control"
                                       min="0"
                                       required>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3">Product Attributes</h5>

                        <p class="text-muted">
                            Select one value for each attribute. Leave blank if not applicable.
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
                                                @selected(in_array((string) $value->id, $selectedValues, true))>
                                                {{ $value->value }}
                                            </option>

                                        @endforeach

                                    </select>

                                </div>
                            </div>

                        @endforeach

                        <hr>

                        {{-- Status --}}
                        <div class="form-group row mb-4">
                            <label class="col-sm-3 col-form-label">
                                Status
                            </label>

                            <div class="col-sm-9">
                                <select name="status" class="form-control">
                                    <option value="1"
                                        @selected((string) old('status', $variant->status) === '1')>
                                        Active
                                    </option>

                                    <option value="0"
                                        @selected((string) old('status', $variant->status) === '0')>
                                        Inactive
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="form-group row justify-content-end">
                            <div class="col-sm-9">

                                <a href="{{ route('product.variant', $variant->product_id) }}"
                                   class="btn btn-danger">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    Update Variant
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
