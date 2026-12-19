@extends('layouts.app')

@section('title', 'All Customers')

@section('body')

    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <h4 class="font-size-18">All Customers</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <h4 class="card-title mb-4">Customer List</h4>
                        
                        <form action="{{ route('admin.customers.index') }}" method="GET" class="mb-4">

                            <div class="row">
                                <div class="col-md-6">
                                    <input
                                        type="text"
                                        name="search"
                                        class="form-control"
                                        placeholder="Search by name, phone or email..."
                                        value="{{ $search ?? '' }}"
                                    >
                                </div>

                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary">
                                        Search
                                    </button>

                                    <a href="{{ route('admin.customers.index') }}"
                                       class="btn btn-secondary">
                                        Reset
                                    </a>
                                </div>
                            </div>

                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">

                                <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Customer Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Total Orders</th>
                                    <th>Last Order Date</th>
                                    <th>Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($customers as $customer)
                                    <tr>
                                        <td>
                                            {{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}
                                        </td>

                                        <td>{{ $customer->customer_name }}</td>

                                        <td>{{ $customer->phone }}</td>

                                        <td>{{ $customer->email ?? 'Not provided' }}</td>

                                        <td>{{ $customer->address }}</td>

                                        <td>
                                            <span class="badge badge-info">
                                                {{ $customer->total_orders }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ \Carbon\Carbon::parse($customer->last_order_date)->format('d M Y') }}
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.customers.show', $customer->phone) }}"
                                               class="btn btn-sm btn-primary">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            No customers found.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>

                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $customers->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
