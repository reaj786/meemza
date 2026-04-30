@extends('frontend.layouts.main')

@section('title', 'Order Success - Meemza')

@section('content')
<div class="order-success-page py-5">
    <div class="container text-center">
        <div class="success-icon mb-4">
            <i class="fas fa-check-circle text-success fa-5x"></i>
        </div>
        <h2 class="mb-3">Thank You for Your Order!</h2>
        <p class="lead">Your order has been placed successfully.</p>
        
        <div class="order-details card d-inline-block text-start mt-4">
            <div class="card-body">
                <h4>Order Details</h4>
                <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                <p><strong>Total:</strong> ৳ {{ number_format($order->total, 0) }}</p>
                <p><strong>Status:</strong> <span class="badge bg-warning">{{ ucfirst($order->status) }}</span></p>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="{{ route('home') }}" class="btn btn-warning">Continue Shopping</a>
        </div>
    </div>
</div>
@endsection