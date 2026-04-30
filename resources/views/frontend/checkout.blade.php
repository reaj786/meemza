@extends('frontend.layouts.main')

@section('title', 'Checkout - Meemza')

@section('content')
<div class="checkout-page py-4">
    <div class="container">
        <h2 class="section-title mb-4">Checkout</h2>

        @if(count($cartItems) > 0)
        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf
            <div class="row">
                <div class="col-lg-8">
                    <div class="checkout-form">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h4>Customer Information</h4>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Name *</label>
                                    <input type="text" name="customer_name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="customer_phone" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email (Optional)</label>
                                    <input type="email" name="customer_email" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Shipping Address *</label>
                                    <textarea name="shipping_address" class="form-control" rows="3" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Order Notes (Optional)</label>
                                    <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions..."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">কুরিয়ার চার্জ</label>
                                    <div class="form-check">
                                        <input type="radio" name="delivery_area" value="inside_dhaka" id="inside_dhaka" data-charge="70" checked onclick="updateShipping(70)">
                                        <label class="form-check-label" for="inside_dhaka">ঢাকার ভিতরে - ৳70</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="radio" name="delivery_area" value="outside_dhaka" id="outside_dhaka" data-charge="120" onclick="updateShipping(120)">
                                        <label class="form-check-label" for="outside_dhaka">ঢাকার বাহিরে - ৳120</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="order-summary card">
                        <div class="card-header">
                            <h4>Order Summary</h4>
                        </div>
                        <div class="card-body">
                            @foreach($cartItems as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $item['product']->name }} x {{ $item['quantity'] }}</span>
                                <span>৳ {{ number_format($item['price'] * $item['quantity'], 0) }}</span>
                            </div>
                            @endforeach
                            <hr>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>৳ {{ number_format($subtotal, 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span id="shippingCost">৳ {{ number_format($shippingCost, 0) }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong id="totalAmount">৳ {{ number_format($total, 0) }}</strong>
                            </div>
                            <div class="payment-method mb-3">
                                <label class="form-label">Payment Method</label>
                                <div class="form-check">
                                    <input type="radio" name="payment_method" value="cash_on_delivery" id="cod" class="form-check-input" checked>
                                    <label class="form-check-label" for="cod">Cash on Delivery</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Place Order</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        @else
        <div class="empty-cart text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted"></i>
            <h3 class="mt-3">Your cart is empty</h3>
            <a href="{{ route('shop') }}" class="btn btn-warning">Start Shopping</a>
        </div>
        @endif
    </div>
</div>

<script>
var subtotal = {{ intval($subtotal) }};
function updateShipping(charge) {
    var total = subtotal + charge;
    document.getElementById('shippingCost').textContent = '৳ ' + charge.toLocaleString();
    document.getElementById('totalAmount').textContent = '৳ ' + total.toLocaleString();
}
</script>
@endsection