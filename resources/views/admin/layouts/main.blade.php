<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Meemza')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: #fff; }
        .sidebar a { color: #bbb; text-decoration: none; display: block; padding: 12px 20px; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: #fff; }
        .sidebar .brand { padding: 20px; font-size: 20px; font-weight: bold; border-bottom: 1px solid #34495e; }
        .main-content { padding: 20px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-card { border-radius: 10px; }
        .stat-card h3 { font-size: 28px; font-weight: bold; }
        .table-action-btns .btn { padding: 3px 8px; font-size: 12px; margin-right: 3px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar">
                <div class="brand">
                    <i class="fas fa-cube"></i> Meemza Admin
                </div>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a href="{{ route('admin.categories') }}" class="{{ request()->is('admin/categories*') ? 'active' : '' }}">
                    <i class="fas fa-folder me-2"></i> Categories
                </a>
                <a href="{{ route('admin.products') }}" class="{{ request()->is('admin/products*') ? 'active' : '' }}">
                    <i class="fas fa-box me-2"></i> Products
                </a>
                <a href="{{ route('admin.orders') }}" class="{{ request()->is('admin/orders*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart me-2"></i> Orders
                </a>
                <a href="{{ route('admin.invoices') }}" class="{{ request()->is('admin/invoices*') ? 'active' : '' }}">
                    <i class="fas fa-file-invoice me-2"></i> Invoice
                </a>
                <a href="{{ route('admin.sliders') }}" class="{{ request()->is('admin/sliders*') ? 'active' : '' }}">
                    <i class="fas fa-images me-2"></i> Home Sliders
                </a>
                <a href="{{ route('admin.settings') }}" class="{{ request()->is('admin/settings*') ? 'active' : '' }}">
                    <i class="fas fa-cog me-2"></i> General Settings
                </a>
                <hr style="border-color: #4a5568; margin: 10px 0;">
                <a href="{{ route('admin.pages') }}" class="{{ request()->is('admin/pages*') ? 'active' : '' }}">
                    <i class="fas fa-file-alt me-2"></i> Pages
                </a>
                <a href="{{ route('admin.customers') }}" class="{{ request()->is('admin/customers*') ? 'active' : '' }}">
                    <i class="fas fa-users me-2"></i> Customers
                </a>
                <a href="{{ route('admin.coupons') }}" class="{{ request()->is('admin/coupons*') ? 'active' : '' }}">
                    <i class="fas fa-tag me-2"></i> Coupons
                </a>
                <a href="{{ route('admin.contacts') }}" class="{{ request()->is('admin/contacts*') ? 'active' : '' }}">
                    <i class="fas fa-envelope me-2"></i> Contact Messages
                </a>
                <a href="{{ route('admin.couriers') }}" class="{{ request()->is('admin/couriers*') ? 'active' : '' }}">
                    <i class="fas fa-truck me-2"></i> Courier
                </a>
                <hr style="border-color: #4a5568; margin: 10px 0;">
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link text-decoration-none" style="color: #bbb; background: none; border: none; padding: 12px 20px; display: block; width: 100%; text-align: left;">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </button>
                </form>
            </div>
            <div class="col-md-10 main-content">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>