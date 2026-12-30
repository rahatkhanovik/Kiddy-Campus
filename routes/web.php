<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\brandController;
use App\Http\Controllers\productController;
use App\Http\Controllers\ProductAttributeController;
use App\Http\Controllers\ProductVariantController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CustomerAccountController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\CustomerReturnController;
use App\Http\Controllers\AdminReturnController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CustomerRefundController;
use App\Http\Controllers\AdminRefundController;


// ==========================================
// Customer Frontend Routes
// ==========================================

Route::get('/', [FrontendController::class, 'home'])
    ->name('home');

Route::get('/shop', [FrontendController::class, 'shop'])
    ->name('shop');


// Shopping Cart Routes
Route::post('/cart/add', [FrontendController::class, 'addToCart'])
    ->name('cart.add');

Route::get('/cart', [FrontendController::class, 'cart'])
    ->name('cart');


// Checkout Routes
Route::get('/checkout', [FrontendController::class, 'checkout'])
    ->name('checkout');

Route::post('/checkout', [FrontendController::class, 'placeOrder'])
    ->name('checkout.place');


// Order Confirmation Route
Route::get('/order-success/{order_number}', [FrontendController::class, 'orderSuccess'])
    ->name('order.success');


// Update Cart Quantity
Route::post('/cart/update', [FrontendController::class, 'updateCart'])
    ->name('cart.update');


// Remove Product from Cart
Route::post('/cart/remove', [FrontendController::class, 'removeFromCart'])
    ->name('cart.remove');


// Product Details Page
Route::get('/product/{id}', [FrontendController::class, 'show'])
    ->name('product.details');


// ==========================================
// Admin Routes (Admin Login Required)
// ==========================================

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'admin',
])->group(function () {


    // ==========================================
    // Dashboard
    // ==========================================

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ==========================================
    // Category Management
    // ==========================================

    Route::get('/admin/category/', [categoryController::class, 'index'])
        ->name('category');

    Route::get('/admin/category/create', [categoryController::class, 'create'])
        ->name('category.create');

    Route::post('/admin/category/store', [categoryController::class, 'store'])
        ->name('category.store');

    Route::get('/admin/category/edit/{id}', [categoryController::class, 'edit'])
        ->name('category.edit');

    Route::post('/admin/category/update/{id}', [categoryController::class, 'update'])
        ->name('category.update');

    Route::post('/admin/category/destroy/{id}', [categoryController::class, 'destroy'])
        ->name('category.destroy');


    // ==========================================
    // Brand Management
    // ==========================================

    Route::get('/admin/brand/', [brandController::class, 'index'])
        ->name('brand');

    Route::get('/admin/brand/create', [brandController::class, 'create'])
        ->name('brand.create');

    Route::post('/admin/brand/store', [brandController::class, 'store'])
        ->name('brand.store');

    Route::get('/admin/brand/edit/{id}', [brandController::class, 'edit'])
        ->name('brand.edit');

    Route::post('/admin/brand/update/{id}', [brandController::class, 'update'])
        ->name('brand.update');

    Route::post('/admin/brand/destroy/{id}', [brandController::class, 'destroy'])
        ->name('brand.destroy');


    // ==========================================
    // Product Management
    // ==========================================

    Route::get('/admin/product/', [productController::class, 'index'])
        ->name('product');

    Route::get('/admin/product/create', [productController::class, 'create'])
        ->name('product.create');

    Route::post('/admin/product/store', [productController::class, 'store'])
        ->name('product.store');

    Route::get('/admin/product/edit/{id}', [productController::class, 'edit'])
        ->name('product.edit');

    Route::post('/admin/product/update/{id}', [productController::class, 'update'])
        ->name('product.update');

    Route::post('/admin/product/destroy/{id}', [productController::class, 'destroy'])
        ->name('product.destroy');


    // ==========================================
    // Product Attributes
    // ==========================================

    Route::get('/admin/product-attribute/', [ProductAttributeController::class, 'index'])
        ->name('product.attribute');

    Route::get('/admin/product-attribute/create', [ProductAttributeController::class, 'create'])
        ->name('product.attribute.create');

    Route::post('/admin/product-attribute/store', [ProductAttributeController::class, 'store'])
        ->name('product.attribute.store');

    Route::get('/admin/product-attribute/edit/{id}', [ProductAttributeController::class, 'edit'])
        ->name('product.attribute.edit');

    Route::post('/admin/product-attribute/update/{id}', [ProductAttributeController::class, 'update'])
        ->name('product.attribute.update');

    Route::post('/admin/product-attribute/destroy/{id}', [ProductAttributeController::class, 'destroy'])
        ->name('product.attribute.destroy');


    // ==========================================
    // Product Variants
    // ==========================================

    Route::get('/admin/product/{product_id}/variants', [ProductVariantController::class, 'index'])
        ->name('product.variant');

    Route::get('/admin/product/{product_id}/variants/create', [ProductVariantController::class, 'create'])
        ->name('product.variant.create');

    Route::post('/admin/product/{product_id}/variants/store', [ProductVariantController::class, 'store'])
        ->name('product.variant.store');

    Route::get('/admin/product-variant/edit/{id}', [ProductVariantController::class, 'edit'])
        ->name('product.variant.edit');

    Route::post('/admin/product-variant/update/{id}', [ProductVariantController::class, 'update'])
        ->name('product.variant.update');

    Route::post('/admin/product-variant/destroy/{id}', [ProductVariantController::class, 'destroy'])
        ->name('product.variant.destroy');


    // Update Product Variant Stock

    Route::post(
        '/admin/product-variant/{id}/update-stock',
        [ProductVariantController::class, 'updateStock']
    )->name('product.variant.updateStock');


    // ==========================================
    // Order Management
    // ==========================================

    Route::get('/admin/orders', [OrderController::class, 'index'])
        ->name('admin.orders.index');

    Route::get('/admin/orders/{id}', [OrderController::class, 'show'])
        ->name('admin.orders.show');

    Route::post('/admin/orders/{id}/update-status', [OrderController::class, 'updateStatus'])
        ->name('admin.orders.updateStatus');


    // ==========================================
    // Payment Management
    // ==========================================

    Route::get('/admin/payments', [PaymentController::class, 'index'])
        ->name('admin.payments.index');

    Route::get('/admin/payments/{id}', [PaymentController::class, 'show'])
        ->name('admin.payments.show');

    Route::post(
        '/admin/payments/{id}/update-status',
        [PaymentController::class, 'updateStatus']
    )->name('admin.payments.updateStatus');


    // ==========================================
    // Return Management
    // ==========================================

    // All Return Requests

    Route::get('/admin/returns', [AdminReturnController::class, 'index'])
        ->name('admin.returns.index');


    // Return Request Details

    Route::get('/admin/returns/{id}', [AdminReturnController::class, 'show'])
        ->name('admin.returns.show');


    // Update Return Request Status

    Route::post(
        '/admin/returns/{id}/update-status',
        [AdminReturnController::class, 'updateStatus']
    )->name('admin.returns.updateStatus');


    // Update Return Refund Information

    Route::post(
        '/admin/returns/{id}/update-refund',
        [AdminReturnController::class, 'updateRefund']
    )->name('admin.returns.updateRefund');


    // ==========================================
    // Refund Management
    // ==========================================

    // All Refund Requests

    Route::get('/admin/refunds', [AdminRefundController::class, 'index'])
        ->name('admin.refunds.index');


    // Refund Request Details

    Route::get('/admin/refunds/{id}', [AdminRefundController::class, 'show'])
        ->name('admin.refunds.show');


    // Update Refund Request Status

    Route::post(
        '/admin/refunds/{id}/update-status',
        [AdminRefundController::class, 'updateStatus']
    )->name('admin.refunds.updateStatus');


    // ==========================================
    // Customer Management
    // ==========================================

    Route::get('/admin/customers', [CustomerController::class, 'index'])
        ->name('admin.customers.index');

    Route::get('/admin/customers/{phone}', [CustomerController::class, 'show'])
        ->name('admin.customers.show');


    // ==========================================
    // Sales Report
    // ==========================================

    Route::get('/admin/reports/sales', [SalesReportController::class, 'index'])
        ->name('admin.reports.sales');

    Route::get('/admin/reports/sales/export', [SalesReportController::class, 'export'])
        ->name('admin.reports.sales.export');

    Route::get('/admin/reports/sales/print', [SalesReportController::class, 'printReport'])
        ->name('admin.reports.sales.print');


    // ==========================================
    // Profit & Loss Report
    // ==========================================

    Route::get('/admin/profit-loss', [SalesReportController::class, 'profitLoss'])
        ->name('admin.reports.profit-loss');

    Route::get('/admin/profit-loss/print', [SalesReportController::class, 'printProfitLoss'])
        ->name('admin.reports.profit-loss.print');

    Route::get('/admin/profit-loss/export', [SalesReportController::class, 'exportProfitLoss'])
        ->name('admin.reports.profit-loss.export');


    // ==========================================
    // Expense Management
    // ==========================================

    Route::get('/admin/expenses/export', [ExpenseController::class, 'export'])
        ->name('admin.expenses.export');

    Route::get('/admin/expenses/print', [ExpenseController::class, 'print'])
        ->name('admin.expenses.print');

    Route::resource('/admin/expenses', ExpenseController::class)
        ->names('admin.expenses');

});


// ==========================================
// Customer Account Routes
// ==========================================

Route::middleware(['auth'])->group(function () {


    // Customer Account Dashboard

    Route::get('/my-account', [CustomerAccountController::class, 'index'])
        ->name('customer.account');


    // Customer My Orders

    Route::get('/my-account/orders', [CustomerAccountController::class, 'orders'])
        ->name('customer.orders');


    // Customer Order Details

    Route::get(
        '/my-account/orders/{order_number}',
        [CustomerAccountController::class, 'orderDetails']
    )->name('customer.order.details');


    // Customer Cancel Order

    Route::put(
        '/my-account/orders/{order_number}/cancel',
        [CustomerAccountController::class, 'cancelOrder']
    )->name('customer.orders.cancel');


    // Customer Return Request

    Route::post(
        '/my-account/orders/{order_number}/return',
        [CustomerReturnController::class, 'store']
    )->name('customer.orders.return');


    // Customer Refund Request

    Route::post(
        '/my-account/orders/{order_number}/refund',
        [CustomerRefundController::class, 'store']
    )
        ->middleware('throttle:5,1')
        ->name('customer.orders.refund');

    // Customer Return-Based Refund Request

    Route::post(
        '/my-account/orders/{order_number}/return-refund',
        [CustomerRefundController::class, 'storeReturnRefund']
    )
        ->middleware('throttle:5,1')
        ->name('customer.orders.returnRefund');

    // ==========================================
    // Customer Profile Management
    // ==========================================

    // Show Customer Profile Page

    Route::get(
        '/my-account/profile',
        [CustomerProfileController::class, 'index']
    )->name('customer.profile');


    // Update Customer Profile Information

    Route::put(
        '/my-account/profile/update',
        [CustomerProfileController::class, 'updateProfile']
    )->name('customer.profile.update');


    // Update Customer Password

    Route::put(
        '/my-account/password/update',
        [CustomerProfileController::class, 'updatePassword']
    )->name('customer.password.update');

});
