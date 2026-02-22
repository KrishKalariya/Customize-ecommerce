<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\CustomizationOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('primaryImage')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $customizationOptions = CustomizationOption::all();
        return view('admin.products.create', compact('customizationOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'customization_options' => 'nullable|array',
        ]);

        $product = Product::create($request->only('name', 'description', 'base_price', 'category', 'status'));

        // Handle images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }
        else {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'products/default.png',
                'is_primary' => true,
            ]);
        }

        // Attach customization options
        if ($request->has('customization_options')) {
            $product->customizationOptions()->attach($request->customization_options);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $product->load('images', 'customizationOptions');
        $customizationOptions = CustomizationOption::all();
        return view('admin.products.edit', compact('product', 'customizationOptions'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'category' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'customization_options' => 'nullable|array',
        ]);

        $product->update($request->only('name', 'description', 'base_price', 'category', 'status'));

        // Handle new images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        // Update customization options
        $product->customizationOptions()->sync($request->customization_options ?? []);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        // Delete product images from storage
        foreach ($product->images as $image) {
            if ($image->image_path !== 'products/default.png') {
                Storage::disk('public')->delete($image->image_path);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }

    public function deleteImage(ProductImage $productImage)
    {
        if ($productImage->image_path !== 'products/default.png') {
            Storage::disk('public')->delete($productImage->image_path);
        }

        $productImage->delete();

        return back()->with('success', 'Image deleted.');
    }

    public function setPrimaryImage(ProductImage $productImage)
    {
        // Reset all images for this product
        ProductImage::where('product_id', $productImage->product_id)->update(['is_primary' => false]);
        $productImage->update(['is_primary' => true]);

        return back()->with('success', 'Primary image updated.');
    }
}
