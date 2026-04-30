<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $subtotal = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $product->discount_price ?? $product->price,
                ];
                $subtotal += ($product->discount_price ?? $product->price) * $item['quantity'];
            }
        }

        $shippingCost = 70;
        $total = $subtotal + $shippingCost;

        return view('frontend.checkout', compact('cartItems', 'subtotal', 'total', 'shippingCost'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'customer_name' => 'required',
            'customer_phone' => 'required',
            'shipping_address' => 'required',
        ]);

        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty');
        }

        $subtotal = 0;
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $subtotal += ($product->discount_price ?? $product->price) * $item['quantity'];
            }
        }

        $deliveryArea = $request->delivery_area;
        if ($deliveryArea === 'inside_dhaka') {
            $shippingCost = 70;
        } else {
            $shippingCost = 120;
        }
        $total = $subtotal + $shippingCost;

        $order = Order::create([
            'order_number' => 'ORD-' . time() . rand(1000, 9999),
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'shipping_address' => $request->shipping_address,
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => $total,
            'payment_method' => $request->payment_method ?? 'cash_on_delivery',
            'payment_status' => 'pending',
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $price = $product->discount_price ?? $product->price;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $price * $item['quantity'],
                ]);

                $product->decrement('stock_quantity', $item['quantity']);
            }
        }

        session()->forget('cart');

        return redirect()->route('order.success', $order);
    }

    public function success(Order $order): View
    {
        return view('frontend.order-success', compact('order'));
    }
}