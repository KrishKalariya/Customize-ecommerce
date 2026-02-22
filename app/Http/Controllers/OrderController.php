<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = Cart::where('user_id', Auth::id())->with('items.product.primaryImage')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return view('user.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        DB::beginTransaction();

        try {
            $totalAmount = $cart->items->sum(function ($item) {
                return $item->unit_price * $item->quantity;
            });

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => Order::generateOrderNumber(),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'notes' => $request->notes,
            ]);

            foreach ($cart->items as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'customization_details' => $cartItem->customization_details,
                    'unit_price' => $cartItem->unit_price,
                ]);
            }

            // Demo payment
            $paymentSuccess = rand(0, 10) > 2; // 80% success rate
            Payment::create([
                'order_id' => $order->id,
                'method' => $request->payment_method,
                'transaction_id' => 'TXN-' . strtoupper(uniqid()),
                'amount' => $totalAmount,
                'status' => $paymentSuccess ? 'success' : 'failed',
            ]);

            if (!$paymentSuccess) {
                $order->update(['status' => 'cancelled']);
            }

            // Clear cart
            $cart->items()->delete();

            DB::commit();

            if ($paymentSuccess) {
                return redirect()->route('order.success', $order->id);
            }
            else {
                return redirect()->route('orders.show', $order->id)
                    ->with('error', 'Payment failed. Please try again.');
            }
        }
        catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Order placement failed. Please try again.');
        }
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product', 'payment');
        return view('user.order-success', compact('order'));
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('payment')
            ->latest()
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product.primaryImage', 'payment');
        return view('user.orders.show', compact('order'));
    }
}
