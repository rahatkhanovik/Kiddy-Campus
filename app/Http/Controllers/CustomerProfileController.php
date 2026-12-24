<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CustomerProfileController extends Controller
{
    // Show Customer Profile Page
    public function index()
    {
        $customer = auth()->user();

        return view('frontend.customer.profile', compact('customer'));
    }

    // Update Customer Profile Information
    public function updateProfile(Request $request)
    {
        $customer = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($customer->id),
            ],

            'phone' => ['nullable', 'string', 'max:20'],

            'address' => ['nullable', 'string'],
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customer.profile')
            ->with('success', 'Profile updated successfully.');
    }

    // Update Customer Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $customer = auth()->user();

        $customer->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('customer.profile')
            ->with('password_success', 'Password changed successfully.');
    }
}
