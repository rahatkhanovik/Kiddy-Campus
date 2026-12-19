@extends('layouts.app')

@section('title', 'Dashboard')

@section('body')

    <div class="container-fluid">

        {{-- Page Title --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="font-size-18">Dashboard</h4>
                </div>
            </div>
        </div>

        {{-- Dashboard Summary Cards --}}
        <div class="row">

            {{-- Total Products --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-muted">Total Products</h5>
                        <h2 class="text-primary">{{ $totalProducts }}</h2>
                    </div>
                </div>
            </div>

            {{-- Total Orders --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-muted">Total Orders</h5>
                        <h2 class="text-success">{{ $totalOrders }}</h2>
                    </div>
                </div>
            </div>

            {{-- Total Customers --}}
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-muted">Total Customers</h5>
                        <h2 class="text-info">{{ $totalCustomers }}</h2>
                    </div>
                </div>
            </div>

        </div>

        {{-- Stock Summary --}}
        <div class="row">

            {{-- Low Stock --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-warning">Low Stock Variants</h5>
                        <h2>{{ $lowStockVariants->count() }}</h2>
                        <p class="text-muted mb-0">
                            Variants with stock between 1 and 5.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Out of Stock --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="text-danger">Out of Stock Variants</h5>
                        <h2>{{ $outOfStockCount }}</h2>
                        <p class="text-muted mb-0">
                            Active variants with zero stock.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Low Stock Alert Table --}}
        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">
                            Low Stock Alert
                        </h4>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>SKU</th>
                                    <th>Stock Quantity</th>
                                    <th>Status</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($lowStockVariants as $variant)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $variant->product->name ?? 'Product unavailable' }}
                                        </td>

                                        <td>{{ $variant->sku }}</td>

                                        <td>
                                            <strong>
                                                {{ $variant->stock_quantity }}
                                            </strong>
                                        </td>

                                        <td>
                                            <span class="badge badge-warning">
                                                Low Stock
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center">
                                            No low stock products found.
                                        </td>
                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection
