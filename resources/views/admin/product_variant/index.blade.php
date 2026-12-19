@extends('layouts.app')

@section('title', 'Product Variants')

@section('body')
    <div class="container-fluid">

        <div class="card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Product Variants</h4>
                        <p class="text-muted mb-0">
                            Product: <strong>{{ $product->name }}</strong>
                        </p>
                    </div>

                    <a href="{{ route('product.variant.create', $product->id) }}"
                       class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Variant
                    </a>
                </div>

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Variants Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">

                        <thead>
                        <tr>
                            <th>#</th>
                            <th>SKU</th>
                            <th>Attributes</th>
                            <th>Price</th>
                            <th>Sale Price</th>
                            <th>Stock Quantity</th>
                            <th>Update Stock</th>
                            <th>Stock Status</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                        </thead>

                        <tbody>

                        @forelse($product->variants as $key => $variant)

                            <tr>
                                <td>{{ $key + 1 }}</td>

                                <td>{{ $variant->sku }}</td>

                                <td>
                                    @forelse($variant->attributeValues as $attributeValue)
                                        <span class="badge badge-info mb-1">
                                            {{ $attributeValue->attribute->name }}:
                                            {{ $attributeValue->value }}
                                        </span>
                                    @empty
                                        <span class="text-muted">No attributes</span>
                                    @endforelse
                                </td>

                                <td>{{ number_format($variant->price, 2) }}</td>

                                <td>
                                    @if($variant->sale_price !== null)
                                        {{ number_format($variant->sale_price, 2) }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>

                                {{-- Stock Quantity --}}
                                <td>
                                    <strong>{{ $variant->stock_quantity }}</strong>
                                </td>

                                {{-- Update Stock --}}
                                <td>
                                    <form action="{{ route('product.variant.updateStock', $variant->id) }}"
                                          method="POST">

                                        @csrf

                                        <div class="input-group input-group-sm">

                                            <input type="number"
                                                   name="stock_quantity"
                                                   class="form-control"
                                                   value="{{ $variant->stock_quantity }}"
                                                   min="0"
                                                   required
                                                   style="width: 70px;">

                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    Update
                                                </button>
                                            </div>

                                        </div>

                                    </form>
                                </td>

                                {{-- Stock Status --}}
                                <td>
                                    @if($variant->stock_quantity <= 0)
                                        <span class="badge badge-danger">
                                            Out of Stock
                                        </span>

                                    @elseif($variant->stock_quantity <= 5)
                                        <span class="badge badge-warning">
                                            Low Stock
                                        </span>

                                    @else
                                        <span class="badge badge-success">
                                            In Stock
                                        </span>
                                    @endif
                                </td>

                                {{-- Variant Status --}}
                                <td>
                                    @if($variant->status)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-secondary">Inactive</span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <a href="{{ route('product.variant.edit', $variant->id) }}"
                                       class="btn btn-sm btn-info">
                                        Edit
                                    </a>

                                    <form action="{{ route('product.variant.destroy', $variant->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this variant?')">

                                        @csrf

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center text-muted">
                                    No variants found for this product.
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection
