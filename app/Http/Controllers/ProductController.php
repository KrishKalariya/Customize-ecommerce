<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status', 'active')->with('primaryImage');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('base_price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('base_price', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
                default:
                    $query->latest();
            }
        }
        else {
            $query->latest();
        }

        $products = $query->paginate(12);

        $categories = Product::where('status', 'active')
            ->select('category')
            ->distinct()
            ->pluck('category');

        return view('user.products.index', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load(['images', 'customizationOptions']);

        return view('user.products.show', compact('product'));
    }

    public function calculatePrice(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $basePrice = $product->base_price;
        $additions = 0;

        if ($request->has('options') && is_array($request->options)) {
            foreach ($request->options as $optionId => $value) {
                $option = $product->customizationOptions()->where('customization_options.id', $optionId)->first();
                if ($option) {
                    $additions += $option->price_modifier;
                }
            }
        }

        $totalPrice = $basePrice + $additions;

        return response()->json([
            'base_price' => number_format($basePrice, 2),
            'additions' => number_format($additions, 2),
            'total_price' => number_format($totalPrice, 2),
            'total_raw' => $totalPrice,
        ]);
    }
}
