<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    protected function getCart(): array
    {
        return session()->get('cart', []);
    }

    protected function saveCart(array $cart): void
    {
        session()->put('cart', $cart);
    }

    public function index(): View
    {
        $cart = $this->getCart();
        $cartItems = [];
        $total = 0;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $product->discount_price ?? $product->price,
                ];
                $total += ($product->discount_price ?? $product->price) * $item['quantity'];
            }
        }

        return view('frontend.cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        try {
            $product = Product::findOrFail($request->product_id);
            $cart = session()->get('cart', []);
            
            $quantity = $request->quantity ?? 1;
            
            if (isset($cart[$product->id])) {
                $cart[$product->id]['quantity'] += $quantity;
            } else {
                $cart[$product->id] = [
                    'quantity' => $quantity,
                ];
            }
            
            session()->put('cart', $cart);
            session()->save();
            
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart',
                'cart_count' => count($cart)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        $cart = $this->getCart();

        if (isset($cart[$request->product_id])) {
            if ($request->quantity > 0) {
                $cart[$request->product_id]['quantity'] = $request->quantity;
            } else {
                unset($cart[$request->product_id]);
            }
        }

        $this->saveCart($cart);

        return response()->json(['success' => true]);
    }

    public function remove(Request $request)
    {
        $cart = $this->getCart();
        unset($cart[$request->product_id]);
        $this->saveCart($cart);

        return response()->json(['success' => true]);
    }
}