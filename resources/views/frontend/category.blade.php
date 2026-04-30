@extends('frontend.layouts.main')

@section('title', $category->name . ' - Meemza')

@section('content')
<div class="category-page py-4">
    <div class="container">
        <h2 class="section-title mb-4">{{ $category->name }}</h2>
        
        @if($category->description)
        <p class="category-description mb-4">{{ $category->description }}</p>
        @endif

        <div class="row g-3">
            @forelse($products as $product)
            <div class="col-6 col-md-4 col-lg-2">
                <div class="product-card">
                    @if($product->discount_percent > 0)
                    <span class="discount-badge">-{{ $product->discount_percent }}%</span>
                    @endif
                    <a href="{{ route('product.show', $product->slug) }}">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300' }}" alt="{{ $product->name }}">
                    </a>
                    <div class="product-info">
                        <a href="{{ route('product.show', $product->slug) }}" class="product-name">
                            {{ $product->name }}
                        </a>
                        <div class="product-price">
                            @if($product->discount_price)
                            <span class="current-price">৳ {{ number_format($product->discount_price, 0) }}</span>
                            <span class="old-price">৳ {{ number_format($product->price, 0) }}</span>
                            @else
                            <span class="current-price">৳ {{ number_format($product->price, 0) }}</span>
                            @endif
                        </div>
                        @if($product->is_free_delivery)
                        <span class="free-delivery-badge">ফ্রী ডেলিভারি</span>
                        @endif
                        <div class="mt-2">
                            <button class="btn btn-add-cart btn-sm w-100 add-to-cart" data-product-id="{{ $product->id }}">Add To Cart</button>
                            <a href="{{ route('product.show', $product->slug) }}" class="btn btn-order btn-sm w-100 mt-2">অর্ডার করুন</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">No products found in this category.</div>
            </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection