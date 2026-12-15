<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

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

        return view('frontend.home', compact(
            'categories',
            'latestProducts'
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
}
