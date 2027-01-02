<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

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
            $product->image = $request->file('image')
                ->store('products', 'public');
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

        // Replace Product Image
        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('products', 'public');

            if ($newImage) {
                $oldImage = $product->image;

                $product->image = $newImage;
                $product->save();

                // Delete old image after successful database update
                if (
                    $oldImage &&
                    Storage::disk('public')->exists($oldImage)
                ) {
                    Storage::disk('public')->delete($oldImage);
                }

                return;
            }
        }

        $product->status = $request->input('status', 1);

        $product->save();
    }

    public static function destroyProduct($id)
    {
        $product = Product::findOrFail($id);

        $image = $product->image;

        $product->delete();

        // Delete Product Image after successful database deletion
        if (
            $image &&
            Storage::disk('public')->exists($image)
        ) {
            Storage::disk('public')->delete($image);
        }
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
