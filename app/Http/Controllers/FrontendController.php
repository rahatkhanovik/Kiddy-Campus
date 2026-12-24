<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FrontendController extends Controller
{
    // Homepage
    public function home()
    {
        // Get all active categories
        $categories = Category::where('status', 1)
            ->withCount([
                'products' => function ($query) {
                    $query->where('status', 1);
                }
            ])
            ->orderBy('name')
            ->get();

        // Get latest active products
        $latestProducts = Product::where('status', 1)
            ->with([
                'category',
                'brand',
                'variants' => function ($query) {
                    $query->where('status', 1)
                        ->with('attributeValues.attribute');
                }
            ])
            ->latest()
            ->take(8)
            ->get();

        // Get Best Seller Product IDs
        // Only delivered orders will be counted
        $bestSellerIds = OrderItem::whereHas('order', function ($query) {
            $query->where('status', 'delivered');
        })
            ->select('product_id')
            ->selectRaw('SUM(quantity) as total_sold')
            ->whereNotNull('product_id')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(8)
            ->pluck('product_id');

        // Get Best Seller Products
        $bestSellerProducts = Product::where('status', 1)
            ->whereIn('id', $bestSellerIds)
            ->with([
                'category',
                'variants' => function ($query) {
                    $query->where('status', 1);
                }
            ])
            ->get()
            ->sortBy(function ($product) use ($bestSellerIds) {
                return $bestSellerIds->search($product->id);
            })
            ->values();

        // Get Hot Deals Products
        $hotDeals = Product::where('status', 1)
            ->whereHas('variants', function ($query) {
                $query->where('status', 1)
                    ->whereNotNull('sale_price')
                    ->where('sale_price', '>', 0)
                    ->whereColumn('sale_price', '<', 'price');
            })
            ->with([
                'category',
                'variants' => function ($query) {
                    $query->where('status', 1)
                        ->whereNotNull('sale_price')
                        ->where('sale_price', '>', 0)
                        ->whereColumn('sale_price', '<', 'price');
                }
            ])
            ->latest()
            ->take(8)
            ->get();

        return view('frontend.home', compact(
            'categories',
            'latestProducts',
            'bestSellerProducts',
            'hotDeals'
        ));
    }


    // Shop Page
    public function shop(Request $request)
    {
        $query = Product::where('status', 1)
            ->with([
                'category',
                'brand',
                'variants' => function ($query) {
                    $query->where('status', 1);
                }
            ]);

        // Category Filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Search Filter
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);

        $categories = Category::where('status', 1)
            ->orderBy('name')
            ->get();

        return view('frontend.shop', compact(
            'products',
            'categories'
        ));
    }


    // Product Details Page
    public function show($id)
    {
        $product = Product::where('status', 1)
            ->with([
                'category',
                'brand',
                'variants' => function ($query) {
                    $query->where('status', 1)
                        ->with('attributeValues.attribute');
                }
            ])
            ->findOrFail($id);

        return view('frontend.product-details', compact('product'));
    }


    // Add Product to Cart
    public function addToCart(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::where('status', 1)
            ->where('stock_quantity', '>', 0)
            ->with('product')
            ->findOrFail($request->variant_id);

        if ($request->quantity > $variant->stock_quantity) {
            return back()->with('error', 'Requested quantity is not available.');
        }

        $cart = session()->get('cart', []);

        $variantId = $variant->id;

        $existingQuantity = $cart[$variantId]['quantity'] ?? 0;

        if (($existingQuantity + $request->quantity) > $variant->stock_quantity) {
            return back()->with('error', 'You cannot add more than available stock.');
        }

        $cart[$variantId] = [
            'variant_id' => $variant->id,
            'product_id' => $variant->product_id,
            'name' => $variant->product->name,
            'sku' => $variant->sku,
            'price' => ($variant->sale_price !== null && $variant->sale_price > 0)
                ? $variant->sale_price
                : $variant->price,
            'quantity' => $existingQuantity + $request->quantity,
            'image' => $variant->product->image,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart')
            ->with('success', 'Product added to cart successfully!');
    }


    // Shopping Cart Page
    public function cart()
    {
        $cart = session()->get('cart', []);

        return view('frontend.cart', compact('cart'));
    }


    // Checkout Page
    public function checkout()
    {
        $cart = session()->get('cart', []);

        // Redirect to cart if cart is empty
        if (empty($cart)) {
            return redirect()->route('cart')
                ->with('error', 'Your cart is empty!');
        }

        // Calculate subtotal
        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        // Get logged-in customer information
        // For guest customers, this will be null
        $customer = auth()->user();

        return view('frontend.checkout', compact(
            'cart',
            'subtotal',
            'customer'
        ));
    }


    // Update Cart Quantity
    public function updateCart(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        $variantId = $request->variant_id;

        // Check if product exists in cart
        if (!isset($cart[$variantId])) {
            return back()->with('error', 'Product not found in cart.');
        }

        // Get latest stock information
        $variant = ProductVariant::where('status', 1)
            ->find($variantId);

        if (!$variant || $request->quantity > $variant->stock_quantity) {
            return back()->with('error', 'Requested quantity is not available.');
        }

        // Update quantity
        $cart[$variantId]['quantity'] = $request->quantity;

        session()->put('cart', $cart);

        return redirect()->route('cart')
            ->with('success', 'Cart updated successfully!');
    }


    // Remove Product from Cart
    public function removeFromCart(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);

        $variantId = $request->variant_id;

        if (isset($cart[$variantId])) {
            unset($cart[$variantId]);

            session()->put('cart', $cart);
        }

        return redirect()->route('cart')
            ->with('success', 'Product removed from cart successfully!');
    }


    // Place Order
    public function placeOrder(Request $request)
    {
        // Validate customer and payment information
        $validated = $request->validate([

            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'order_notes' => 'nullable|string',

            // Payment Method
            'payment_method' => 'required|in:cod,bkash,nagad,bank_transfer',

            // Online Payment Details
            'payment_transaction_id' => 'required_unless:payment_method,cod|string|max:100',
            'payment_sender_number' => 'required_unless:payment_method,cod|string|max:30',

        ]);

        // Get cart from session
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')
                ->with('error', 'Your cart is empty!');
        }

        // Calculate subtotal
        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        // Delivery charge (currently free)
        $deliveryCharge = 0;

        // Calculate total
        $total = $subtotal + $deliveryCharge;

        // Selected Payment Method
        $paymentMethod = $validated['payment_method'];

        // Save Order and Order Items inside a Database Transaction
        $order = DB::transaction(function () use (
            $validated,
            $cart,
            $subtotal,
            $deliveryCharge,
            $total,
            $paymentMethod
        ) {

            // Create Order
            $order = Order::create([

                'user_id' => auth()->id(),

                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'address' => $validated['address'],
                'order_notes' => $validated['order_notes'] ?? null,

                'order_number' => 'KC-' . now()->format('YmdHis')
                    . '-' . random_int(1000, 9999),

                'subtotal' => $subtotal,
                'delivery_charge' => $deliveryCharge,
                'total' => $total,

                // Payment Information
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',

                'payment_transaction_id' => $paymentMethod === 'cod'
                    ? null
                    : $validated['payment_transaction_id'],

                'payment_sender_number' => $paymentMethod === 'cod'
                    ? null
                    : $validated['payment_sender_number'],

                'payment_verified_at' => null,
                'payment_admin_note' => null,

                // Order Status
                'status' => 'pending',

            ]);

            // Save Order Items and update stock
            foreach ($cart as $item) {

                $variant = ProductVariant::where('id', $item['variant_id'])
                    ->where('product_id', $item['product_id'])
                    ->where('status', 1)
                    ->whereHas('product', function ($query) {
                        $query->where('status', 1);
                    })
                    ->lockForUpdate()
                    ->first();

                // Check stock availability
                if (!$variant || $variant->stock_quantity < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'stock' => 'Sorry! ' . $item['name'] .
                            ' is currently out of stock or has insufficient stock.',
                    ]);
                }

                // Save Order Item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'],
                    'product_name' => $item['name'],
                    'sku' => $item['sku'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total' => $item['price'] * $item['quantity'],
                ]);

                // Reduce product stock
                $variant->decrement('stock_quantity', $item['quantity']);
            }

            // Return created order
            return $order;
        });

        // Clear cart after successful order
        session()->forget('cart');

        // Redirect to Order Confirmation Page
        return redirect()->route('order.success', [
            'order_number' => $order->order_number
        ]);
    }


    // Order Success Page
    public function orderSuccess($order_number)
    {
        $order = Order::with('items')
            ->where('order_number', $order_number)
            ->firstOrFail();

        return view('frontend.order-success', compact('order'));
    }
}
