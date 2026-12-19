@extends('layouts.app')

@section('title', 'Products')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title">
                            Products

                            <a href="{{ route('product.create') }}"
                               class="btn btn-success float-right">
                                <i class="mdi mdi-plus mr-1"></i> Add New
                            </a>
                        </h4>

                        <!-- Success / Error Messages -->
                        @if ($message = Session::get('destroy_message'))
                            <div class="alert alert-danger text-center">
                                {{ $message }}
                            </div>
                        @elseif ($message = Session::get('store_message'))
                            <div class="alert alert-success text-center">
                                {{ $message }}
                            </div>
                        @elseif ($message = Session::get('update_message'))
                            <div class="alert alert-info text-center">
                                {{ $message }}
                            </div>
                        @endif

                        <!-- Search and Filter -->
                        <form action="{{ route('product') }}" method="GET" class="mb-4">

                            <div class="row">

                                <!-- Product Search -->
                                <div class="col-md-3 mb-2">
                                    <input
                                        type="text"
                                        name="search"
                                        class="form-control"
                                        placeholder="Search product name..."
                                        value="{{ request('search') }}"
                                    >
                                </div>

                                <!-- Category Filter -->
                                <div class="col-md-3 mb-2">
                                    <select name="category_id" class="form-control">

                                        <option value="">All Categories</option>

                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <!-- Brand Filter -->
                                <div class="col-md-3 mb-2">
                                    <select name="brand_id" class="form-control">

                                        <option value="">All Brands</option>

                                        @foreach($brands as $brand)
                                            <option value="{{ $brand->id }}"
                                                {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                <!-- Buttons -->
                                <div class="col-md-3 mb-2">

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-search"></i> Search
                                    </button>

                                    <a href="{{ route('product') }}"
                                       class="btn btn-secondary">
                                        Reset
                                    </a>

                                </div>

                            </div>

                        </form>

                        <!-- Product Table -->
                        <div class="table-responsive">

                            <table id="datatable-buttons"
                                   class="table table-striped table-bordered dt-responsive nowrap"
                                   style="width:100%">

                                <thead>
                                <tr>
                                    <th style="width: 5%; text-align: center">#</th>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Status</th>
                                    <th class="text-center">Variants</th>
                                    <th class="text-center" style="width: 18%">Option</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($products as $product)

                                    <tr>

                                        <td style="text-align: center; vertical-align: middle">
                                            {{ $products->firstItem() + $loop->index }}
                                        </td>

                                        <td style="vertical-align: middle">
                                            {{ $product->id }}
                                        </td>

                                        <td style="vertical-align: middle">

                                            @if($product->status == 0)
                                                <del>{{ $product->name }}</del>
                                            @else
                                                {{ $product->name }}
                                            @endif

                                        </td>

                                        <td style="vertical-align: middle">
                                            {{ $product->description }}
                                        </td>

                                        <td style="vertical-align: middle">

                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                     height="50"
                                                     width="50"
                                                     alt="Product Image">
                                            @else
                                                <img src="{{ asset('assets/images/no-image.png') }}"
                                                     height="50"
                                                     width="50"
                                                     alt="No Image">
                                            @endif

                                        </td>

                                        <td style="vertical-align: middle">

                                            @if($product->status == '1')
                                                <span class="badge badge-success">Active</span>

                                            @elseif($product->status == '0')
                                                <span class="badge badge-warning">Inactive</span>

                                            @else
                                                <span class="badge badge-danger">Deleted</span>
                                            @endif

                                        </td>

                                        <td class="text-center" style="vertical-align: middle">

                                            <a href="{{ route('product.variant', $product->id) }}"
                                               class="btn btn-primary btn-sm"
                                               title="Manage Variants">

                                                <i class="fa fa-cubes"></i> Variants

                                            </a>

                                        </td>

                                        <td class="text-center" style="vertical-align: middle">

                                            <a href="{{ route('product.edit', $product->id) }}"
                                               class="btn btn-info btn-sm"
                                               title="Edit">

                                                <i class="fa fa-edit"></i>

                                            </a>

                                            <form action="{{ route('product.destroy', $product->id) }}"
                                                  method="POST"
                                                  style="display:inline">

                                                @csrf
                                                @method('POST')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this product?')">

                                                    <i class="fa fa-trash"></i>

                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center">
                                            No products found.
                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>

                        <!-- Pagination -->
                        <div class="mt-3">
                            {{ $products->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
