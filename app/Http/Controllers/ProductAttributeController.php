<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductAttribute;

class ProductAttributeController extends Controller
{
    public function index()
    {
        $attributes = ProductAttribute::with('values')->latest()->get();

        return view('admin.product_attribute.index', compact('attributes'));
    }

    public function create()
    {
        return view('admin.product_attribute.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:product_attributes,name',
            'values' => 'required|array|min:1',
            'values.*' => 'required|string|max:255',
        ]);

        $attribute = ProductAttribute::create([
            'name' => $request->name,
        ]);

        foreach ($request->values as $value) {
            $attribute->values()->create([
                'value' => trim($value),
            ]);
        }

        return redirect()->route('product.attribute')
            ->with('success', 'Attribute created successfully.');
    }

    public function edit($id)
    {
        $attribute = ProductAttribute::with('values')->findOrFail($id);

        return view('admin.product_attribute.edit', compact('attribute'));
    }


    public function update(Request $request, $id)
    {
        $attribute = ProductAttribute::with('values')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:product_attributes,name,' . $id,
            'values' => 'required|array|min:1',
            'values.*' => 'required|string|max:255|distinct',
        ]);

        $submittedValues = array_map('trim', $request->values);

        if (count($submittedValues) !== count(array_unique($submittedValues))) {
            return back()->withErrors([
                'values' => 'Duplicate attribute values are not allowed.'
            ])->withInput();
        }

        // Check whether any removed value is already used by a product variant
        foreach ($attribute->values as $existingValue) {

            if (
                !in_array($existingValue->value, $submittedValues) &&
                $existingValue->variants()->exists()
            ) {
                return back()->withErrors([
                    'values' => $existingValue->value .
                        ' is already used in a product variant and cannot be removed.'
                ])->withInput();
            }
        }

        // Update attribute name
        $attribute->update([
            'name' => $request->name,
        ]);

        // Remove old values that are not submitted
        foreach ($attribute->values as $existingValue) {

            if (!in_array($existingValue->value, $submittedValues)) {
                $existingValue->delete();
            }
        }

        // Add new values
        foreach ($submittedValues as $value) {

            $attribute->values()->firstOrCreate([
                'value' => $value,
            ]);
        }

        return redirect()->route('product.attribute')
            ->with('success', 'Attribute updated successfully.');
    }


    public function destroy($id)
    {
        $attribute = ProductAttribute::findOrFail($id);
        $attribute->delete();

        return redirect()->route('product.attribute')
            ->with('success', 'Attribute deleted successfully.');
    }
}
