@extends('layouts.frontend')

@section('title', 'My Profile - Kiddy Campus')

@push('styles')
    <style>
        .kc-profile-section {
            padding: 60px 0;
            background: #f7f8fa;
            min-height: 70vh;
        }

        .kc-profile-heading {
            margin-bottom: 30px;
        }

        .kc-profile-heading h2 {
            font-size: 32px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 8px;
        }

        .kc-profile-heading p {
            color: #777;
            margin-bottom: 0;
        }

        .kc-profile-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        }

        .kc-profile-card h4 {
            font-size: 21px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 8px;
        }

        .kc-profile-card .kc-card-description {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .kc-profile-group {
            margin-bottom: 20px;
        }

        .kc-profile-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .kc-profile-control {
            width: 100%;
            border: 1px solid #e2e5e9;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 14px;
            color: #333;
            background: #fff;
            outline: none;
            transition: 0.2s;
        }

        .kc-profile-control:focus {
            border-color: #7fad39;
            box-shadow: 0 0 0 3px rgba(127, 173, 57, 0.12);
        }

        textarea.kc-profile-control {
            min-height: 100px;
            resize: vertical;
        }

        .kc-profile-button {
            background: #7fad39;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .kc-profile-button:hover {
            background: #6b9530;
            color: #fff;
        }

        .kc-profile-button:focus-visible {
            outline: 2px solid #252525;
            outline-offset: 2px;
        }

        .kc-profile-error {
            display: block;
            color: #dc3545;
            font-size: 13px;
            margin-top: 6px;
        }

        .kc-profile-alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #e8f5e9;
            color: #256029;
            border: 1px solid #c3e6cb;
            font-size: 14px;
        }

        .kc-profile-back {
            display: inline-block;
            color: #7fad39;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
            text-decoration: none;
        }

        .kc-profile-back:hover {
            color: #6b9530;
        }

        @media (max-width: 767px) {
            .kc-profile-section {
                padding: 35px 0;
            }

            .kc-profile-card {
                padding: 20px;
            }

            .kc-profile-heading h2 {
                font-size: 26px;
            }
        }
    </style>
@endpush


@section('body')

    <section class="kc-profile-section">

        <div class="container">

            {{-- Back to Account --}}
            <a href="{{ route('customer.account') }}" class="kc-profile-back">
                <i class="fa fa-angle-left"></i> Back to My Account
            </a>

            {{-- Page Heading --}}
            <div class="kc-profile-heading">
                <h2>My Profile</h2>
                <p>Manage your personal information and account security.</p>
            </div>

            <div class="row">

                {{-- Profile Information --}}
                <div class="col-lg-6">

                    <div class="kc-profile-card">

                        <h4>
                            <i class="fa fa-user" style="color: #7fad39;"></i>
                            Profile Information
                        </h4>

                        <p class="kc-card-description">
                            Update your personal information and contact details.
                        </p>

                        {{-- Profile Success Message --}}
                        @if(session('success'))
                            <div class="kc-profile-alert" role="status">
                                <i class="fa fa-check-circle"></i>
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('customer.profile.update') }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            {{-- Name --}}
                            <div class="kc-profile-group">

                                <label for="name">Full Name *</label>

                                <input type="text"
                                       id="name"
                                       name="name"
                                       class="kc-profile-control"
                                       value="{{ old('name', $customer->name) }}"
                                       placeholder="Enter your full name"
                                       maxlength="255"
                                       autocomplete="name"
                                       required>

                                @error('name')
                                <span class="kc-profile-error">
                                    {{ $message }}
                                </span>
                                @enderror

                            </div>

                            {{-- Email --}}
                            <div class="kc-profile-group">

                                <label for="email">Email Address *</label>

                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="kc-profile-control"
                                       value="{{ old('email', $customer->email) }}"
                                       placeholder="Enter your email address"
                                       maxlength="255"
                                       autocomplete="email"
                                       required>

                                @error('email')
                                <span class="kc-profile-error">
                                    {{ $message }}
                                </span>
                                @enderror

                            </div>

                            {{-- Phone --}}
                            <div class="kc-profile-group">

                                <label for="phone">Phone Number</label>

                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       class="kc-profile-control"
                                       value="{{ old('phone', $customer->phone) }}"
                                       placeholder="Enter your phone number"
                                       maxlength="20"
                                       autocomplete="tel">

                                @error('phone')
                                <span class="kc-profile-error">
                                    {{ $message }}
                                </span>
                                @enderror

                            </div>

                            {{-- Address --}}
                            <div class="kc-profile-group">

                                <label for="address">Address</label>

                                <textarea id="address"
                                          name="address"
                                          class="kc-profile-control"
                                          placeholder="Enter your full address"
                                          autocomplete="street-address">{{ old('address', $customer->address) }}</textarea>

                                @error('address')
                                <span class="kc-profile-error">
                                    {{ $message }}
                                </span>
                                @enderror

                            </div>

                            <button type="submit" class="kc-profile-button">
                                <i class="fa fa-save"></i> Update Profile
                            </button>

                        </form>

                    </div>

                </div>


                {{-- Change Password --}}
                <div class="col-lg-6">

                    <div class="kc-profile-card">

                        <h4>
                            <i class="fa fa-lock" style="color: #7fad39;"></i>
                            Change Password
                        </h4>

                        <p class="kc-card-description">
                            Keep your account secure by using a strong password.
                        </p>

                        {{-- Password Success Message --}}
                        @if(session('password_success'))
                            <div class="kc-profile-alert" role="status">
                                <i class="fa fa-check-circle"></i>
                                {{ session('password_success') }}
                            </div>
                        @endif

                        <form action="{{ route('customer.password.update') }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            {{-- Current Password --}}
                            <div class="kc-profile-group">

                                <label for="current_password">Current Password *</label>

                                <input type="password"
                                       id="current_password"
                                       name="current_password"
                                       class="kc-profile-control"
                                       placeholder="Enter your current password"
                                       autocomplete="current-password"
                                       required>

                                @error('current_password')
                                <span class="kc-profile-error">
                                    {{ $message }}
                                </span>
                                @enderror

                            </div>

                            {{-- New Password --}}
                            <div class="kc-profile-group">

                                <label for="password">New Password *</label>

                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="kc-profile-control"
                                       placeholder="Enter your new password"
                                       minlength="8"
                                       autocomplete="new-password"
                                       required>

                                @error('password')
                                <span class="kc-profile-error">
                                    {{ $message }}
                                </span>
                                @enderror

                            </div>

                            {{-- Confirm New Password --}}
                            <div class="kc-profile-group">

                                <label for="password_confirmation">
                                    Confirm New Password *
                                </label>

                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       class="kc-profile-control"
                                       placeholder="Confirm your new password"
                                       minlength="8"
                                       autocomplete="new-password"
                                       required>

                            </div>

                            <button type="submit" class="kc-profile-button">
                                <i class="fa fa-key"></i> Change Password
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </section>

@endsection
