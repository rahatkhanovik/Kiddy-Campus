<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;

class productController extends Controller
{

    public function index(Request $request)
    {
        $query = Product::with(['category', 'brand']);

        // Search by Product Name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by Brand
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        $products = $query->latest()->paginate(15)->withQueryString();

        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.product.index', compact(
            'products',
            'categories',
            'brands'
        ));
    }


    public function create()
    {
        $categories = Category::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();

        return view('admin.product.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'image' => 'nullable|image|max:2048',
        ]);

        Product::storeProduct($request);

        return redirect('/admin/product/')
            ->with('store_message', 'A new product has been inserted!!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $products = Product::findOrFail($id);

        $categories = Category::where('status', 1)->get();
        $brands = Brand::where('status', 1)->get();

        return view('admin.product.edit', compact('products', 'categories', 'brands'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'image' => 'nullable|image|max:2048',
            'status' => 'required|in:0,1',
        ]);

        Product::updateProduct($request, $id);

        return redirect('/admin/product/')
            ->with('update_message', 'A product has been updated!!');
    }

    public function destroy(string $id)
    {
        Product::destroyProduct($id);

        return redirect('/admin/product/')
            ->with('delete_message', 'A product has been deleted!!');
    }
}
