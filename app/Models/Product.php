<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public static function storeProduct($request)
    {
        $product = new Product();

        $product->name = $request->name;
        $product->description = $request->description;

        // Save Category and Brand
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;

        // Upload Product Image
        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->status = 1;

        $product->save();
    }

    public static function updateProduct($request, $id)
    {
        $product = Product::findOrFail($id);

        $product->name = $request->name;
        $product->description = $request->description;

        // Update Category and Brand
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;

        // Update Image only if a new image is uploaded
        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->status = $request->input('status', 1);

        $product->save();
    }

    public static function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
    }

    // Product belongs to a Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Product belongs to a Brand
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}
