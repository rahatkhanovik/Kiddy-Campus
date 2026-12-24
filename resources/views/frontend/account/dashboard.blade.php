@extends('layouts.frontend')

@section('title', 'My Account - Kiddy Campus')

@push('styles')
    <style>
        .kc-account-section {
            padding: 55px 0 75px;
            background: #f8f9fa;
            min-height: 650px;
        }

        .kc-account-heading {
            margin-bottom: 30px;
        }

        .kc-account-heading h2 {
            font-size: 30px;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
        }

        .kc-account-heading p {
            color: #777;
            margin: 0;
        }

        .kc-account-sidebar,
        .kc-account-content,
        .kc-account-stat {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
        }

        .kc-account-sidebar {
            padding: 25px 20px;
        }

        .kc-account-profile {
            text-align: center;
            padding-bottom: 22px;
            border-bottom: 1px solid #eee;
            margin-bottom: 18px;
        }

        .kc-account-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #f0f5e9;
            color: #7fad39;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: 700;
            margin: 0 auto 12px;
            text-transform: uppercase;
        }

        .kc-account-profile h4 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
            color: #222;
        }

        .kc-account-profile p {
            font-size: 13px;
            color: #888;
            margin: 0;
            word-break: break-word;
        }

        .kc-account-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            border-radius: 7px;
            color: #555;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 5px;
            transition: .2s;
        }

        .kc-account-nav a:hover,
        .kc-account-nav a.active {
            background: #f0f5e9;
            color: #7fad39;
        }

        .kc-account-content {
            padding: 28px;
            height: 100%;
        }

        .kc-account-content h3 {
            font-size: 21px;
            font-weight: 700;
            color: #222;
            margin-bottom: 8px;
        }

        .kc-account-welcome {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* New Edit Profile Button */
        .kc-edit-profile-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 20px;
            background: #7fad39;
            color: #fff;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 25px;
            transition: .2s;
        }

        .kc-edit-profile-btn:hover {
            background: #222;
            color: #fff;
            text-decoration: none;
        }

        .kc-account-stat {
            padding: 22px;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .kc-stat-icon {
            width: 52px;
            height: 52px;
            min-width: 52px;
            border-radius: 10px;
            background: #f0f5e9;
            color: #7fad39;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .kc-stat-info p {
            color: #888;
            font-size: 13px;
            margin: 0 0 5px;
        }

        .kc-stat-info h3 {
            color: #222;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .kc-recent-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
        }

        .kc-recent-heading h4 {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .kc-view-all {
            color: #7fad39;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .kc-view-all:hover {
            color: #222;
        }

        .kc-order-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kc-order-table th {
            background: #f8f9fa;
            color: #777;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 14px 12px;
            white-space: nowrap;
        }

        .kc-order-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
            color: #555;
            vertical-align: middle;
        }

        .kc-order-number {
            color: #7fad39;
            font-weight: 700;
            text-decoration: none;
        }

        .kc-order-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
            background: #f0f5e9;
            color: #7fad39;
        }

        .kc-status-cancelled {
            background: #fdecec;
            color: #dc3545;
        }

        .kc-status-shipped {
            background: #eaf2ff;
            color: #2875d0;
        }

        .kc-status-delivered {
            background: #e7f7ed;
            color: #218838;
        }

        .kc-status-processing {
            background: #fff4df;
            color: #b7791f;
        }

        .kc-empty-orders {
            text-align: center;
            padding: 35px 15px;
            color: #888;
        }

        .kc-empty-orders p {
            margin: 10px 0 15px;
        }

        .kc-shop-link {
            display: inline-block;
            padding: 10px 20px;
            background: #7fad39;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
        }

        .kc-shop-link:hover {
            background: #222;
            color: #fff;
        }

        @media (max-width: 767px) {
            .kc-account-section {
                padding: 35px 0 50px;
            }

            .kc-account-heading h2 {
                font-size: 25px;
            }

            .kc-account-content {
                padding: 20px 15px;
            }

            .kc-account-stat {
                padding: 17px;
            }

            .kc-order-table-wrapper {
                overflow-x: auto;
            }
        }
    </style>
@endpush

@section('body')

    <section class="kc-account-section">
        <div class="container">

            <div class="kc-account-heading">
                <h2>My Account</h2>
                <p>Manage your account and keep track of your orders.</p>
            </div>

            <div class="row">

                {{-- Account Sidebar --}}
                <div class="col-lg-3 col-md-4 mb-4">

                    <div class="kc-account-sidebar">

                        <div class="kc-account-profile">

                            <div class="kc-account-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <h4>{{ $user->name }}</h4>
                            <p>{{ $user->email }}</p>

                        </div>

                        <div class="kc-account-nav">

                            <a href="{{ route('customer.account') }}" class="active">
                                <i class="fa fa-dashboard"></i>
                                My Dashboard
                            </a>

                            <a href="{{ route('customer.orders') }}">
                                <i class="fa fa-shopping-bag"></i>
                                My Orders
                            </a>

                            {{-- New My Profile Link --}}
                            <a href="{{ route('customer.profile') }}">
                                <i class="fa fa-user"></i>
                                My Profile
                            </a>

                            <a href="{{ route('home') }}">
                                <i class="fa fa-home"></i>
                                Back to Home
                            </a>

                        </div>

                    </div>

                </div>


                {{-- Dashboard Content --}}
                <div class="col-lg-9 col-md-8">

                    <div class="kc-account-content">

                        <h3>Hello, {{ $user->name }}!</h3>

                        <p class="kc-account-welcome">
                            Welcome to your Kiddy Campus account. Here you can manage your orders and account.
                        </p>

                        {{-- New Edit Profile Button --}}
                        <a href="{{ route('customer.profile') }}"
                           class="kc-edit-profile-btn">
                            <i class="fa fa-pencil"></i>
                            Edit Profile
                        </a>


                        {{-- Order Statistics --}}
                        <div class="row mb-4">

                            <div class="col-lg-6 col-md-12 mb-3">

                                <div class="kc-account-stat">

                                    <div class="kc-stat-icon">
                                        <i class="fa fa-shopping-bag"></i>
                                    </div>

                                    <div class="kc-stat-info">
                                        <p>Total Orders</p>
                                        <h3>{{ $totalOrders }}</h3>
                                    </div>

                                </div>

                            </div>

                            <div class="col-lg-6 col-md-12 mb-3">

                                <div class="kc-account-stat">

                                    <div class="kc-stat-icon">
                                        <i class="fa fa-user"></i>
                                    </div>

                                    <div class="kc-stat-info">
                                        <p>Account Status</p>
                                        <h3 style="font-size: 19px;">Active</h3>
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- Recent Orders --}}
                        <div class="kc-recent-heading">

                            <h4>Recent Orders</h4>

                            <a href="{{ route('customer.orders') }}" class="kc-view-all">
                                View All Orders →
                            </a>

                        </div>


                        @if($recentOrders->count() > 0)

                            <div class="kc-order-table-wrapper">

                                <table class="kc-order-table">

                                    <thead>
                                    <tr>
                                        <th>Order Number</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                    </thead>

                                    <tbody>

                                    @foreach($recentOrders as $order)

                                        <tr>

                                            <td>
                                                <a href="{{ route('customer.order.details', $order->order_number) }}"
                                                   class="kc-order-number">
                                                    #{{ $order->order_number }}
                                                </a>
                                            </td>

                                            <td>
                                                {{ $order->created_at->format('d M Y') }}
                                            </td>

                                            <td>
                                                ৳{{ number_format($order->total, 2) }}
                                            </td>

                                            <td>
                                                <span class="kc-order-status kc-status-{{ strtolower($order->status) }}">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>

                                        </tr>

                                    @endforeach

                                    </tbody>

                                </table>

                            </div>

                        @else

                            <div class="kc-empty-orders">

                                <i class="fa fa-shopping-bag" style="font-size: 35px; color: #ccc;"></i>

                                <p>You haven't placed any orders yet.</p>

                                <a href="{{ route('shop') }}" class="kc-shop-link">
                                    Start Shopping
                                </a>

                            </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>
    </section>

@endsection
