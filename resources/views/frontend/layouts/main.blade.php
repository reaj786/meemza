<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'CHINABARI'))</title>
    <meta name="description" content="@yield('description', 'Online shopping store')">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    
    @yield('styles')
</head>
<body>
    <header class="header">
        <div class="top-bar">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="notice-ticker">
                        <span class="ticker-text">বিঃদ্রঃ- ছবি এবং বর্ণনার সাথে পণ্যের মিল থাকা সত্যেও আপনি পণ্য গ্রহন করতে না চাইলে কুরিয়ার চার্জের টাকা কুরিয়ার ডেলিভারি ম্যানকে প্রদান করে পণ্য সাথে সাথে রিটার্ন করবেন। পরে কোন কমপ্লেইন / রিটার্ন গ্রহণযোগ্য নয়! ধন্যবাদ।</span>
                    </div>
                    <div class="contact-info">
                        <a href="tel:{{ $settings['phone'] ?? '01712950573' }}" class="text-white text-decoration-none">
                            <i class="fas fa-phone-alt"></i> 
                            {{ $settings['phone'] ?? '01712950573' }}
                        </a>
                    </div>
                    <div class="top-menu">
                        <a href="{{ route('home') }}" class="text-white text-decoration-none">Offer Product</a>
                        <a href="{{ route('home') }}" class="text-white text-decoration-none">Flash Sale</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="main-header">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-2 d-lg-none">
                        <button class="menu-toggle btn btn-light" type="button">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                    <div class="col-lg-3 col-6">
                        <a href="{{ route('home') }}" class="logo">
                            @if(!empty($settings['logo']))
                                <!-- <img src="{{ asset('storage/' . $settings['logo']) }}" alt="{{ config('app.name') }}"> -->
                                <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo">
                                
                            @else
                                <img src="http://localhost/uploads/14780203-4790-434e-bc28-583e379ff7c1/6735eb97f21aa.png" alt="chinabari">
                                <!-- <img src="{{ asset('images/default-logo.png') }}"> -->
                            @endif
                        </a>
                    </div>
                    <div class="col-lg-6 d-none d-lg-block">
                        <form action="{{ route('shop') }}" method="GET" class="search-form">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search products...">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-3 col-4 text-end">
                        <a href="{{ route('cart') }}" class="cart-btn position-relative">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="cart-count position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ count(session()->get('cart', [])) }}
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <nav class="main-nav d-none d-lg-block">
            <div class="container">
                <ul class="nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    @isset($featuredCategories)
                    @foreach($featuredCategories as $category)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('category.show', $category->slug) }}">{{ $category->name }}</a>
                    </li>
                    @endforeach
                    @endisset
                </ul>
            </div>
        </nav>
    </header>

    <div class="mobile-menu d-lg-none">
        <div class="mobile-menu-header">
            <span>Menu</span>
            <button class="close-menu btn btn-light btn-sm">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="search-box p-3">
            <form action="{{ route('shop') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search...">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
        <ul class="mobile-nav">
            <li><a href="{{ route('home') }}">Home</a></li>
            @isset($featuredCategories)
            @foreach($featuredCategories as $category)
            <li><a href="{{ route('category.show', $category->slug) }}">{{ $category->name }}</a></li>
            @endforeach
            @endisset
        </ul>
    </div>
    <div class="overlay"></div>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>{{ config('app.name') }}</h5>
                    <p>Your trusted online shopping destination for quality products at best prices.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('shop') }}">All Products</a></li>
                        <li><a href="{{ route('cart') }}">Cart</a></li>
                        <li><a href="{{ route('checkout') }}">Checkout</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Us</h5>
                    <p><i class="fas fa-phone"></i> {{ $settings['phone'] ?? '01712950573' }}</p>
                    <p><i class="fas fa-envelope"></i> {{ $settings['email'] ?? 'reaj786@gmail.com' }}</p>
                </div>
            </div>
            <div class="footer-bottom text-center">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All Rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>
    
    @yield('scripts')
</body>
</html>