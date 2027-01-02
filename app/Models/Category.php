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

        if ($request->hasFile('image')) {
            self::$category->image = $request->file('image')
                ->store('categories', 'public');
        }

        self::$category->status = 1;
        self::$category->save();
    }

    public static function updateCategory($request, $id)
    {
        self::$category = Category::findOrFail($id);

        self::$category->name = $request->name;
        self::$category->description = $request->description;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('categories', 'public');

            if ($newImage) {
                if (
                    self::$category->image &&
                    Storage::disk('public')->exists(self::$category->image)
                ) {
                    Storage::disk('public')->delete(self::$category->image);
                }

                self::$category->image = $newImage;
            }
        }

        if ($request->has('status')) {
            self::$category->status = $request->status;
        }

        self::$category->save();
    }

    public static function destroyCategory($id)
    {
        self::$category = Category::findOrFail($id);

        if (
            self::$category->image &&
            Storage::disk('public')->exists(self::$category->image)
        ) {
            Storage::disk('public')->delete(self::$category->image);
        }

        self::$category->delete();
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
