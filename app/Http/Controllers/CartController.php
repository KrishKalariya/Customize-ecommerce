<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\CustomizationOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load('items.product.primaryImage');

        return view('user.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'custom_name' => 'nullable|string|max:30',
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = $this->getOrCreateCart();

        // Calculate price with customizations
        $unitPrice = $product->base_price;
        $customizationDetails = [];

        if ($request->has('options') && is_array($request->options)) {
            foreach ($request->options as $optionId => $value) {
                $option = CustomizationOption::find($optionId);
                if ($option) {
                    $unitPrice += $option->price_modifier;
                    $customizationDetails[] = [
                        'option_id' => $option->id,
                        'option_name' => $option->name,
                        'selected_value' => $value,
                        'price_modifier' => $option->price_modifier,
                    ];
                }
            }
        }

        // Add custom name if provided
        if ($request->filled('custom_name')) {
            $customizationDetails[] = [
                'option_id' => null,
                'option_name' => 'Custom Name',
                'selected_value' => $request->custom_name,
                'price_modifier' => 0,
            ];
        }

        $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'customization_details' => $customizationDetails,
            'unit_price' => $unitPrice,
        ]);

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }

    private function getOrCreateCart()
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);
        return $cart;
    }
}
