@extends('frontend.layouts.main')

@section('title', 'Meemza - Online Shopping Store')

@section('content')
<!-- Slider Section -->
@if($sliders->count() > 0)
<div class="slider-section">
    <div class="container">
        <div id="mainSlider" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($sliders as $key => $slider)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <a href="{{ $slider->link ?? '#' }}">
                        <img src="{{ asset('storage/' . $slider->image) }}" class="d-block w-100" alt="{{ $slider->title }}">
                    </a>
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
</div>
@endif

<!-- Categories Section -->
<div class="categories-section py-4">
    <div class="container">
        <h2 class="section-title">Categories</h2>
        <div class="row g-3">
            @foreach($featuredCategories as $category)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                <a href="{{ route('category.show', $category->slug) }}" class="category-box">
                    <img src="{{ $category->image ? asset('storage/' . $category->image) : 'https://via.placeholder.com/150' }}" alt="{{ $category->name }}">
                    <span>{{ $category->name }}</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Flash Sale Section -->
@if($flashSaleProducts->count() > 0)
<div class="flash-sale-section py-4">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Flash Sale</h2>
            <span class="flash-badge">Hot Deals</span>
        </div>
        <div class="row g-3">
            @foreach($flashSaleProducts as $product)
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
            @endforeach
        </div>
    </div>
</div>
@endif

<!-- All Products Section -->
<div class="products-section py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title">All Products</h2>
            <a href="{{ route('shop') }}" class="btn btn-outline-secondary">See More</a>
        </div>
        <div class="row g-3">
            @foreach($featuredProducts as $product)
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
            @endforeach
        </div>
    </div>
</div>

<!-- Notice -->
<div class="notice-section py-3">
    <div class="container">
        <div class="alert alert-warning mb-0 text-center">
            <strong>বিঃদ্রঃ-</strong> ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে কুরিয়ার চার্জের টাকা কুরিয়ার ডেলিভারি ম্যানকে প্রদান করে পণ্য সাথে সাথে রিটার্ন করবেন। পরে কোন কমপ্লেইন / রিটার্ন গ্রহণযোগ্য নয়! ধন্যবাদ।
        </div>
    </div>
</div>
@endsection