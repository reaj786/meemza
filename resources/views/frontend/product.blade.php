@extends('frontend.layouts.main')

@section('title', $product->name . ' - Meemza')

@section('content')
<div class="product-detail-page py-4">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('category.show', $product->category->slug) }}">{{ $product->category->name }}</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="product-gallery">
                    @if($product->image)
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/500' }}" alt="{{ $product->name }}" class="img-fluid main-image">
                    @else
                    <img src="https://via.placeholder.com/500" alt="{{ $product->name }}" class="img-fluid main-image">
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="product-details">
                    <h1 class="product-title">{{ $product->name }}</h1>
                    
                    <div class="product-price-box mb-3">
                        @if($product->discount_price)
                        <span class="current-price">৳ {{ number_format($product->discount_price, 0) }}</span>
                        <span class="old-price">৳ {{ number_format($product->price, 0) }}</span>
                        <span class="discount-badge">-{{ $product->discount_percent }}%</span>
                        @else
                        <span class="current-price">৳ {{ number_format($product->price, 0) }}</span>
                        @endif
                    </div>

                    @if($product->is_free_delivery)
                    <div class="free-delivery mb-3">
                        <i class="fas fa-truck"></i> ফ্রী ডেলিভারি
                    </div>
                    @endif

                    @if($product->stock_quantity > 0)
                    <div class="stock-status mb-3 text-success">
                        <i class="fas fa-check-circle"></i> In Stock ({{ $product->stock_quantity }} available)
                    </div>
                    @else
                    <div class="stock-status mb-3 text-danger">
                        <i class="fas fa-times-circle"></i> Out of Stock
                    </div>
                    @endif

                    <div class="quantity-selector mb-3">
                        <label>Quantity:</label>
                        <div class="input-group" style="max-width: 150px;">
                            <button class="btn btn-outline-secondary" type="button" onclick="decreaseQty()">-</button>
                            <input type="number" id="quantity" class="form-control text-center" value="1" min="1" max="{{ $product->stock_quantity }}">
                            <button class="btn btn-outline-secondary" type="button" onclick="increaseQty()">+</button>
                        </div>
                    </div>

                    <div class="action-buttons mt-3">
                        <button class="btn btn-add-cart btn-lg w-100 add-to-cart-btn mb-2" data-product-id="{{ $product->id }}">
                            <i class="fas fa-shopping-cart"></i> Add To Cart
                        </button>
                        <button class="btn btn-order btn-lg w-100 order-now-btn" data-product-id="{{ $product->id }}">
                            অর্ডার করুন
                        </button>
                    </div>

                    @if($product->short_description)
                    <div class="short-description mt-4">
                        <h5>Short Description:</h5>
                        <p>{{ $product->short_description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @if($product->description)
        <div class="product-description mt-4">
            <h4>Product Description</h4>
            <div class="description-content">
                {!! $product->description !!}
            </div>
        </div>
        @endif

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="related-products mt-5">
            <h3>Related Products</h3>
            <div class="row g-3">
                @foreach($relatedProducts as $relProduct)
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="product-card">
                        @if($relProduct->discount_percent > 0)
                        <span class="discount-badge">-{{ $relProduct->discount_percent }}%</span>
                        @endif
                        <a href="{{ route('product.show', $relProduct->slug) }}">
                            <img src="{{ asset($relProduct->image ?? 'https://via.placeholder.com/300') }}" alt="{{ $relProduct->name }}">
                        </a>
                        <div class="product-info">
                            <a href="{{ route('product.show', $relProduct->slug) }}" class="product-name">
                                {{ $relProduct->name }}
                            </a>
                            <div class="product-price">
                                @if($relProduct->discount_price)
                                <span class="current-price">৳ {{ number_format($relProduct->discount_price, 0) }}</span>
                                <span class="old-price">৳ {{ number_format($relProduct->price, 0) }}</span>
                                @else
                                <span class="current-price">৳ {{ number_format($relProduct->price, 0) }}</span>
                                @endif
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-add-cart btn-sm w-100 add-to-cart" data-product-id="{{ $relProduct->id }}">Add To Cart</button>
                                <button class="btn btn-order btn-sm w-100 mt-2 order-now-btn" data-product-id="{{ $relProduct->id }}">অর্ডার করুন</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function increaseQty() {
    let qty = parseInt(document.getElementById('quantity').value);
    let max = {{ $product->stock_quantity }};
    if (qty < max) {
        document.getElementById('quantity').value = qty + 1;
    }
}

function decreaseQty() {
    let qty = parseInt(document.getElementById('quantity').value);
    if (qty > 1) {
        document.getElementById('quantity').value = qty - 1;
    }
}
</script>
@endpush
@endsection