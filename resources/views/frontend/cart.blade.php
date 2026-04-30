@extends('frontend.layouts.main')

@section('title', 'Shopping Cart - Meemza')

@section('content')
<div class="cart-page py-4">
    <div class="container">
        <h2 class="section-title mb-4">Shopping Cart</h2>

        @if(count($cartItems) > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-items">
                    @foreach($cartItems as $item)
                    <div class="cart-item card mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <img src="{{ $item['product']->image ? asset('storage/' . $item['product']->image) : 'https://via.placeholder.com/100' }}" alt="{{ $item['product']->name }}" class="img-fluid">
                                </div>
                                <div class="col-md-4">
                                    <h5>{{ $item['product']->name }}</h5>
                                </div>
                                <div class="col-md-2 text-center">
                                    <span class="price">৳ {{ number_format($item['price'], 0) }}</span>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" class="form-control quantity-input" value="{{ $item['quantity'] }}" min="1" data-product-id="{{ $item['product']->id }}">
                                </div>
                                <div class="col-md-2 text-end">
                                    <span class="subtotal">৳ {{ number_format($item['price'] * $item['quantity'], 0) }}</span>
                                    <button class="btn btn-danger btn-sm remove-item" data-product-id="{{ $item['product']->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4">
                <div class="cart-summary card">
                    <div class="card-body">
                        <h4>Cart Summary</h4>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>৳ {{ number_format($total, 0) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>৳ 0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>৳ {{ number_format($total, 0) }}</strong>
                        </div>
                        <a href="{{ route('checkout') }}" class="btn btn-success w-100">Proceed to Checkout</a>
                        <a href="{{ route('shop') }}" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="empty-cart text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted"></i>
            <h3 class="mt-3">Your cart is empty</h3>
            <p>Add some products to your cart to see them here.</p>
            <a href="{{ route('shop') }}" class="btn btn-warning">Start Shopping</a>
        </div>
        @endif
    </div>
</div>
@endsection