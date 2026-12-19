<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeValue;

class ProductVariantController extends Controller
{
    // Show all variants of a product
    public function index($product_id)
    {
        $product = Product::with([
            'variants.attributeValues.attribute'
        ])->findOrFail($product_id);

        return view('admin.product_variant.index', compact('product'));
    }

    // Show variant creation form
    public function create($product_id)
    {
        $product = Product::findOrFail($product_id);

        $attributes = ProductAttribute::with('values')
            ->orderBy('name')
            ->get();

        return view('admin.product_variant.create', compact(
            'product',
            'attributes'
        ));
    }

    // Store a new variant
    public function store(Request $request, $product_id)
    {
        Product::findOrFail($product_id);

        $validated = $request->validate([
            'sku' => 'required|string|max:255|unique:product_variants,sku',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'stock_quantity' => 'required|integer|min:0',
            'status' => 'required|boolean',
            'attribute_values' => 'sometimes|array',
            'attribute_values.*' => 'required|distinct|exists:product_attribute_values,id',
        ]);

        $valueIds = $validated['attribute_values'] ?? [];

        // Prevent selecting multiple values of the same attribute
        $this->validateAttributeSelection($valueIds);

        DB::transaction(function () use ($validated, $valueIds, $product_id) {

            $variant = new ProductVariant();

            $variant->product_id = $product_id;
            $variant->sku = $validated['sku'];
            $variant->price = $validated['price'];
            $variant->sale_price = $validated['sale_price'] ?? null;
            $variant->stock_quantity = $validated['stock_quantity'];
            $variant->status = $validated['status'];

            $variant->save();

            $variant->attributeValues()->sync($valueIds);
        });

        return redirect()->route('product.variant', $product_id)
            ->with('success', 'Product variant created successfully.');
    }

    // Show variant edit form
    public function edit($id)
    {
        $variant = ProductVariant::with([
            'product',
            'attributeValues'
        ])->findOrFail($id);

        $attributes = ProductAttribute::with('values')
            ->orderBy('name')
            ->get();

        return view('admin.product_variant.edit', compact(
            'variant',
            'attributes'
        ));
    }

    // Update existing variant
    public function update(Request $request, $id)
    {
        $variant = ProductVariant::findOrFail($id);

        $validated = $request->validate([
            'sku' => 'required|string|max:255|unique:product_variants,sku,' . $id,
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'stock_quantity' => 'required|integer|min:0',
            'status' => 'required|boolean',
            'attribute_values' => 'sometimes|array',
            'attribute_values.*' => 'required|distinct|exists:product_attribute_values,id',
        ]);

        $valueIds = $validated['attribute_values'] ?? [];

        $this->validateAttributeSelection($valueIds);

        DB::transaction(function () use ($variant, $validated, $valueIds) {

            $variant->sku = $validated['sku'];
            $variant->price = $validated['price'];
            $variant->sale_price = $validated['sale_price'] ?? null;
            $variant->stock_quantity = $validated['stock_quantity'];
            $variant->status = $validated['status'];

            $variant->save();

            $variant->attributeValues()->sync($valueIds);
        });

        return redirect()->route('product.variant', $variant->product_id)
            ->with('success', 'Product variant updated successfully.');
    }

    // Delete variant
    public function destroy($id)
    {
        $variant = ProductVariant::findOrFail($id);

        $product_id = $variant->product_id;

        $variant->delete();

        return redirect()->route('product.variant', $product_id)
            ->with('success', 'Product variant deleted successfully.');
    }

    // Prevent selecting two values from the same attribute
    private function validateAttributeSelection(array $valueIds)
    {
        $values = ProductAttributeValue::whereIn('id', $valueIds)->get();

        if ($values->pluck('attribute_id')->unique()->count() !== $values->count()) {
            abort(422, 'You cannot select multiple values from the same attribute.');
        }
    }

// Update Product Variant Stock
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $variant = ProductVariant::findOrFail($id);

        $variant->stock_quantity = $request->stock_quantity;
        $variant->save();

        return redirect()
            ->route('product.variant', $variant->product_id)
            ->with('success', 'Stock quantity updated successfully.');
    }

}
