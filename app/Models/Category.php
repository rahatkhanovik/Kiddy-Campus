<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    public static $category;

    public static function storeCategory($request)
    {
        self::$category = new Category();

        self::$category->name = $request->name;
        self::$category->description = $request->description;

        // Upload Category Image
        if ($request->hasFile('image')) {
            self::$category->image = $request->file('image')->store('categories', 'public');
        }

        self::$category->status = 1;
        self::$category->save();
    }

    public static function updateCategory($request, $id)
    {
        self::$category = Category::findOrFail($id);

        self::$category->name = $request->name;
        self::$category->description = $request->description;

        // Update Image only if a new image is uploaded
        if ($request->hasFile('image')) {

            // Delete previous image
            if (self::$category->image) {
                Storage::disk('public')->delete(self::$category->image);
            }

            self::$category->image = $request->file('image')->store('categories', 'public');
        }

        self::$category->status = 1;
        self::$category->save();
    }

    public static function destroyCategory($id)
    {
        self::$category = Category::findOrFail($id);

        if (self::$category->image) {
            Storage::disk('public')->delete(self::$category->image);
        }

        self::$category->delete();
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
