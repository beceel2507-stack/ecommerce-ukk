<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="H&M Ecommerce - Belanja Fashion Online Terpercaya">

        <title>{{ config('app.name', 'H&M Store') }} - @yield('title', 'Fashion Online')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --primary: #e50010;
                --primary-dark: #c4000d;
                --dark: #1a1a1a;
                --darker: #111111;
                --light: #f5f5f5;
                --gray: #6b7280;
                --success: #10b981;
                --warning: #f59e0b;
                --danger: #ef4444;
            }

            * { box-sizing: border-box; margin: 0; padding: 0; }

            body {
                font-family: 'Inter', sans-serif;
                background: var(--light);
                color: var(--dark);
            }

            /* Navbar */
            .navbar {
                background: var(--darker);
                padding: 0 2rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                position: sticky;
                top: 0;
                z-index: 100;
                height: 64px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            }

            .navbar-brand {
                font-size: 1.8rem;
                font-weight: 700;
                color: #fff;
                text-decoration: none;
                letter-spacing: 2px;
            }

            .navbar-brand span { color: var(--primary); }

            .navbar-nav {
                display: flex;
                align-items: center;
                gap: 1.5rem;
                list-style: none;
            }

            .navbar-nav a {
                color: #ccc;
                text-decoration: none;
                font-size: 0.9rem;
                font-weight: 500;
                transition: color 0.3s;
                display: flex;
                align-items: center;
                gap: 0.4rem;
            }

            .navbar-nav a:hover { color: #fff; }

            .nav-badge {
                background: var(--primary);
                color: #fff;
                font-size: 0.7rem;
                padding: 2px 6px;
                border-radius: 10px;
                font-weight: 700;
            }

            .btn {
                display: inline-block;
                padding: 0.6rem 1.5rem;
                border-radius: 4px;
                font-weight: 600;
                font-size: 0.9rem;
                text-decoration: none;
                border: none;
                cursor: pointer;
                transition: all 0.3s;
                text-align: center;
            }

            .btn-primary {
                background: var(--primary);
                color: #fff;
            }

            .btn-primary:hover {
                background: var(--primary-dark);
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(229,0,16,0.4);
            }

            .btn-dark {
                background: var(--dark);
                color: #fff;
            }

            .btn-dark:hover {
                background: var(--darker);
                transform: translateY(-1px);
            }

            .btn-outline {
                background: transparent;
                border: 2px solid var(--dark);
                color: var(--dark);
            }

            .btn-outline:hover {
                background: var(--dark);
                color: #fff;
            }

            .btn-success {
                background: var(--success);
                color: #fff;
            }

            .btn-success:hover {
                background: #059669;
            }

            .btn-danger {
                background: var(--danger);
                color: #fff;
            }

            .btn-danger:hover {
                background: #dc2626;
            }

            .btn-warning {
                background: var(--warning);
                color: #fff;
            }

            .btn-sm {
                padding: 0.4rem 1rem;
                font-size: 0.8rem;
            }

            /* Container */
            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 1rem;
            }

            /* Cards */
            .card {
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                overflow: hidden;
                transition: transform 0.3s, box-shadow 0.3s;
            }

            .card:hover {
                transform: translateY(-4px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            }

            .card-body { padding: 1.2rem; }

            /* Product Card */
            .product-card .product-image {
                width: 100%;
                height: 280px;
                object-fit: cover;
                background: #e5e7eb;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #9ca3af;
                font-size: 0.9rem;
            }

            .product-card .product-category {
                font-size: 0.75rem;
                color: var(--gray);
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 0.3rem;
            }

            .product-card .product-name {
                font-size: 1rem;
                font-weight: 600;
                margin-bottom: 0.5rem;
                color: var(--dark);
            }

            .product-card .product-name a {
                text-decoration: none;
                color: inherit;
            }

            .product-card .product-name a:hover {
                color: var(--primary);
            }

            .product-card .product-price {
                font-size: 1.1rem;
                font-weight: 700;
                color: var(--primary);
            }

            /* Grid */
            .grid {
                display: grid;
                gap: 1.5rem;
            }

            .grid-4 { grid-template-columns: repeat(4, 1fr); }
            .grid-3 { grid-template-columns: repeat(3, 1fr); }
            .grid-2 { grid-template-columns: repeat(2, 1fr); }

            @media (max-width: 992px) {
                .grid-4 { grid-template-columns: repeat(3, 1fr); }
            }

            @media (max-width: 768px) {
                .grid-4, .grid-3 { grid-template-columns: repeat(2, 1fr); }
                .navbar { padding: 0 1rem; }
                .navbar-nav { gap: 0.8rem; }
            }

            @media (max-width: 480px) {
                .grid-4, .grid-3, .grid-2 { grid-template-columns: 1fr; }
            }

            /* Hero */
            .hero {
                background: linear-gradient(135deg, var(--darker) 0%, #2d2d2d 100%);
                color: #fff;
                padding: 4rem 2rem;
                text-align: center;
            }

            .hero h1 {
                font-size: 3rem;
                font-weight: 700;
                margin-bottom: 1rem;
                letter-spacing: 2px;
            }

            .hero h1 span { color: var(--primary); }

            .hero p {
                font-size: 1.1rem;
                color: #aaa;
                margin-bottom: 2rem;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            }

            /* Section */
            .section {
                padding: 3rem 0;
            }

            .section-title {
                font-size: 1.8rem;
                font-weight: 700;
                margin-bottom: 2rem;
                text-align: center;
            }

            /* Alert */
            .alert {
                padding: 1rem 1.5rem;
                border-radius: 6px;
                margin-bottom: 1.5rem;
                font-size: 0.9rem;
                font-weight: 500;
            }

            .alert-success {
                background: #d1fae5;
                color: #065f46;
                border: 1px solid #6ee7b7;
            }

            .alert-error {
                background: #fee2e2;
                color: #991b1b;
                border: 1px solid #fca5a5;
            }

            /* Table */
            .table-wrapper {
                overflow-x: auto;
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th, td {
                padding: 1rem;
                text-align: left;
                border-bottom: 1px solid #e5e7eb;
                font-size: 0.9rem;
            }

            th {
                background: var(--darker);
                color: #fff;
                font-weight: 600;
                text-transform: uppercase;
                font-size: 0.8rem;
                letter-spacing: 0.5px;
            }

            tr:hover { background: #f9fafb; }

            /* Stats Cards */
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1.5rem;
                margin-bottom: 2rem;
            }

            .stat-card {
                background: #fff;
                border-radius: 8px;
                padding: 1.5rem;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                transition: transform 0.3s;
            }

            .stat-card:hover { transform: translateY(-2px); }

            .stat-card .stat-value {
                font-size: 2rem;
                font-weight: 700;
                color: var(--dark);
            }

            .stat-card .stat-label {
                font-size: 0.85rem;
                color: var(--gray);
                margin-top: 0.3rem;
            }

            .stat-card.stat-primary { border-left: 4px solid var(--primary); }
            .stat-card.stat-success { border-left: 4px solid var(--success); }
            .stat-card.stat-warning { border-left: 4px solid var(--warning); }
            .stat-card.stat-danger { border-left: 4px solid var(--danger); }

            /* Forms */
            .form-group {
                margin-bottom: 1.2rem;
            }

            .form-group label {
                display: block;
                font-weight: 600;
                font-size: 0.9rem;
                margin-bottom: 0.4rem;
                color: var(--dark);
            }

            .form-control {
                width: 100%;
                padding: 0.7rem 1rem;
                border: 2px solid #e5e7eb;
                border-radius: 6px;
                font-size: 0.9rem;
                font-family: 'Inter', sans-serif;
                transition: border-color 0.3s;
            }

            .form-control:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(229,0,16,0.1);
            }

            textarea.form-control { min-height: 100px; resize: vertical; }

            /* Status Badges */
            .badge {
                display: inline-block;
                padding: 0.25rem 0.75rem;
                border-radius: 50px;
                font-size: 0.75rem;
                font-weight: 600;
                text-transform: uppercase;
            }

            .badge-pending { background: #fef3c7; color: #92400e; }
            .badge-approved { background: #d1fae5; color: #065f46; }
            .badge-rejected { background: #fee2e2; color: #991b1b; }
            .badge-processing { background: #dbeafe; color: #1e40af; }
            .badge-shipped { background: #e0e7ff; color: #3730a3; }
            .badge-completed { background: #d1fae5; color: #065f46; }
            .badge-cancelled { background: #f3f4f6; color: #374151; }

            /* Footer */
            .footer {
                background: var(--darker);
                color: #aaa;
                padding: 2rem;
                text-align: center;
                font-size: 0.85rem;
                margin-top: 4rem;
            }

            .footer a { color: var(--primary); text-decoration: none; }

            /* Dashboard Sidebar Navigation */
            .dashboard-layout {
                display: flex;
                min-height: calc(100vh - 64px);
            }

            .sidebar {
                width: 250px;
                background: #fff;
                border-right: 1px solid #e5e7eb;
                padding: 1.5rem 0;
            }

            .sidebar-title {
                padding: 0 1.5rem;
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 1px;
                color: var(--gray);
                font-weight: 600;
                margin-bottom: 1rem;
            }

            .sidebar a {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.75rem 1.5rem;
                color: var(--dark);
                text-decoration: none;
                font-size: 0.9rem;
                transition: all 0.2s;
            }

            .sidebar a:hover {
                background: #f3f4f6;
                color: var(--primary);
            }

            .sidebar a.active {
                background: #fef2f2;
                color: var(--primary);
                border-right: 3px solid var(--primary);
                font-weight: 600;
            }

            .dashboard-content {
                flex: 1;
                padding: 2rem;
                overflow-x: auto;
            }

            .dashboard-header {
                margin-bottom: 2rem;
            }

            .dashboard-header h1 {
                font-size: 1.8rem;
                font-weight: 700;
            }

            .dashboard-header p {
                color: var(--gray);
                margin-top: 0.3rem;
            }

            /* Search bar */
            .search-bar {
                display: flex;
                gap: 0.5rem;
                max-width: 500px;
                margin: 0 auto 1rem;
            }

            .search-bar input {
                flex: 1;
                padding: 0.7rem 1rem;
                border: 2px solid #e5e7eb;
                border-radius: 6px;
                font-size: 0.9rem;
                font-family: 'Inter', sans-serif;
            }

            .search-bar input:focus {
                outline: none;
                border-color: var(--dark);
            }

            /* Category pills */
            .category-pills {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
                justify-content: center;
                margin-bottom: 2rem;
            }

            .category-pill {
                padding: 0.4rem 1rem;
                border-radius: 50px;
                background: #fff;
                border: 2px solid #e5e7eb;
                font-size: 0.85rem;
                font-weight: 500;
                text-decoration: none;
                color: var(--dark);
                transition: all 0.3s;
            }

            .category-pill:hover, .category-pill.active {
                background: var(--dark);
                color: #fff;
                border-color: var(--dark);
            }

            /* Product detail */
            .product-detail {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
                margin: 2rem 0;
            }

            @media (max-width: 768px) {
                .product-detail { grid-template-columns: 1fr; }
                .dashboard-layout { flex-direction: column; }
                .sidebar { width: 100%; border-right: none; border-bottom: 1px solid #e5e7eb; }
            }

            .product-detail-image {
                width: 100%;
                height: 500px;
                object-fit: cover;
                border-radius: 8px;
                background: #e5e7eb;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #9ca3af;
            }

            .product-detail-info h1 {
                font-size: 2rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
            }

            .product-detail-info .price {
                font-size: 1.5rem;
                font-weight: 700;
                color: var(--primary);
                margin: 1rem 0;
            }

            .product-detail-info .description {
                color: var(--gray);
                line-height: 1.8;
                margin-bottom: 2rem;
            }

            .quantity-control {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin-bottom: 1.5rem;
            }

            .quantity-control input {
                width: 60px;
                text-align: center;
                padding: 0.5rem;
                border: 2px solid #e5e7eb;
                border-radius: 4px;
                font-size: 1rem;
                font-weight: 600;
            }

            /* Cart table */
            .cart-summary {
                background: #fff;
                padding: 1.5rem;
                border-radius: 8px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            }

            .cart-total {
                font-size: 1.5rem;
                font-weight: 700;
                padding: 1rem 0;
                border-top: 2px solid #e5e7eb;
                display: flex;
                justify-content: space-between;
            }

            /* Action buttons row */
            .actions {
                display: flex;
                gap: 0.5rem;
                align-items: center;
            }

            .page-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 2rem;
            }

            .page-header h1 {
                font-size: 1.8rem;
                font-weight: 700;
            }

            /* Confirmation */
            .confirmation-box {
                background: #fff;
                border-radius: 12px;
                padding: 3rem;
                text-align: center;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                max-width: 600px;
                margin: 2rem auto;
            }

            .confirmation-box .icon {
                width: 80px;
                height: 80px;
                background: #d1fae5;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.5rem;
                font-size: 2rem;
            }

            /* Mobile nav toggle */
            .mobile-toggle {
                display: none;
                background: none;
                border: none;
                color: #fff;
                font-size: 1.5rem;
                cursor: pointer;
            }

            .mobile-menu {
                display: none;
                flex-direction: column;
                background: var(--darker);
                padding: 1rem;
                position: absolute;
                top: 64px;
                left: 0;
                width: 100%;
                z-index: 99;
                border-top: 1px solid #333;
                box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            }
            
            .mobile-menu.active {
                display: flex;
            }
            
            .mobile-menu a, .mobile-menu button {
                color: #ccc;
                text-decoration: none;
                padding: 0.8rem 0;
                display: block;
                border-bottom: 1px solid #333;
                font-size: 1rem;
                background: none;
                border-left: none;
                border-right: none;
                border-top: none;
                text-align: left;
                width: 100%;
                cursor: pointer;
            }
            
            .mobile-menu li {
                list-style: none;
            }

            .mobile-menu a:last-child { border-bottom: none; }
            .mobile-menu a:hover, .mobile-menu button:hover { color: #fff; }

            @media (max-width: 768px) {
                .mobile-toggle { display: block; }
                .navbar-nav.desktop-nav { display: none; }
                .hero h1 { font-size: 2rem; }
            }
        </style>
    </head>
    <body>
        <!-- Navbar -->
        <nav class="navbar">
            <a href="{{ route('shop.index') }}" class="navbar-brand">H<span>&</span>M</a>
            <ul class="navbar-nav desktop-nav">
                <li><a href="{{ route('shop.index') }}">Beranda</a></li>
                @auth
                    @if(auth()->user()->isAdmin())
                        <li><a href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                    @elseif(auth()->user()->isSeller())
                        <li><a href="{{ route('seller.dashboard') }}">Dashboard Seller</a></li>
                    @else
                        <li><a href="{{ route('cart.index') }}">🛒 Keranjang
                            @php $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity'); @endphp
                            @if($cartCount > 0)
                                <span class="nav-badge">{{ $cartCount }}</span>
                            @endif
                        </a></li>
                        <li><a href="{{ route('orders.index') }}">📦 Pesanan</a></li>
                    @endif
                    <li><a href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary" style="font-family:'Inter',sans-serif">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}" class="btn btn-sm btn-primary">Daftar</a></li>
                @endauth
            </ul>
            <button class="mobile-toggle" onclick="document.getElementById('mobile-menu').classList.toggle('active')">
                ☰
            </button>
        </nav>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="mobile-menu">
            <ul>
                <li><a href="{{ route('shop.index') }}">Beranda</a></li>
                @auth
                    @if(auth()->user()->isAdmin())
                        <li><a href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                    @elseif(auth()->user()->isSeller())
                        <li><a href="{{ route('seller.dashboard') }}">Dashboard Seller</a></li>
                    @else
                        <li><a href="{{ route('cart.index') }}">🛒 Keranjang</a></li>
                        <li><a href="{{ route('orders.index') }}">📦 Pesanan</a></li>
                    @endif
                    <li><a href="{{ route('profile.edit') }}">Profil ({{ auth()->user()->name }})</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="container" style="margin-top:1rem">
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="container" style="margin-top:1rem">
                <div class="alert alert-error">❌ {{ session('error') }}</div>
            </div>
        @endif

        <!-- Content -->
        @yield('content')

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; {{ date('Y') }} <a href="{{ route('shop.index') }}">H&M Store</a>. All rights reserved.</p>
        </footer>
    </body>
</html>
