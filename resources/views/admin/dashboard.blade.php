@extends('layouts.main')
@section('title', 'Dashboard Admin')

@section('content')
<div class="dashboard-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-title">Admin Menu</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
        <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">📁 Kategori</a>
        <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">📦 Verifikasi Produk</a>
    </aside>

    <div class="dashboard-content">
        <div class="dashboard-header">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang, {{ auth()->user()->name }}!</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-value">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Total Pembeli</div>
            </div>
            <div class="stat-card stat-success">
                <div class="stat-value">{{ $stats['total_sellers'] }}</div>
                <div class="stat-label">Total Penjual</div>
            </div>
            <div class="stat-card stat-warning">
                <div class="stat-value">{{ $stats['total_products'] }}</div>
                <div class="stat-label">Total Produk</div>
            </div>
            <div class="stat-card stat-danger">
                <div class="stat-value">{{ $stats['pending_products'] }}</div>
                <div class="stat-label">Menunggu Verifikasi</div>
            </div>
            <div class="stat-card stat-success">
                <div class="stat-value">{{ $stats['total_categories'] }}</div>
                <div class="stat-label">Total Kategori</div>
            </div>
        </div>

        <!-- Pending Products -->
        @if($pendingProducts->count() > 0)
            <h3 style="margin-bottom:1rem">⏳ Produk Menunggu Verifikasi</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Penjual</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingProducts as $product)
                            <tr>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>{{ $product->seller->name ?? '-' }}</td>
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>
                                    <div class="actions">
                                        <form action="{{ route('admin.products.approve', $product) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-success btn-sm">✓ Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.products.reject', $product) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-danger btn-sm">✗ Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
