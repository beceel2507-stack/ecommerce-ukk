@extends('layouts.main')
@section('title', 'Dashboard Penjual')

@section('content')
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-title">Seller Menu</div>
        <a href="{{ route('seller.dashboard') }}" class="{{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
        <a href="{{ route('seller.products') }}" class="{{ request()->routeIs('seller.products*') ? 'active' : '' }}">📦 Produk Saya</a>
        <a href="{{ route('seller.orders') }}" class="{{ request()->routeIs('seller.orders*') ? 'active' : '' }}">🧾 Kelola Order</a>
    </aside>

    <div class="dashboard-content">
        <div class="dashboard-header">
            <h1>Dashboard Penjual</h1>
            <p>Selamat datang, {{ auth()->user()->name }}!</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-value">{{ $stats['total_products'] }}</div>
                <div class="stat-label">Total Produk</div>
            </div>
            <div class="stat-card stat-success">
                <div class="stat-value">{{ $stats['approved_products'] }}</div>
                <div class="stat-label">Sudah Disetujui</div>
            </div>
            <div class="stat-card stat-warning">
                <div class="stat-value">{{ $stats['pending_products'] }}</div>
                <div class="stat-label">Menunggu Verifikasi</div>
            </div>
            <div class="stat-card stat-danger">
                <div class="stat-value">{{ $stats['rejected_products'] }}</div>
                <div class="stat-label">Ditolak</div>
            </div>
        </div>

        <div class="page-header">
            <h3>📦 Produk Terbaru</h3>
            <a href="{{ route('seller.products.create') }}" class="btn btn-primary btn-sm">+ Tambah Produk</a>
        </div>

        @if($products->count() > 0)
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>{{ $product->stock }}</td>
                                <td><span class="badge badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align:center;padding:3rem;background:#fff;border-radius:8px">
                <p style="font-size:3rem;margin-bottom:1rem">📦</p>
                <p>Belum ada produk. <a href="{{ route('seller.products.create') }}" style="color:var(--primary)">Tambah produk sekarang!</a></p>
            </div>
        @endif
    </div>
</div>
@endsection
