@extends('layouts.main')
@section('title', 'Verifikasi Produk')

@section('content')
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-title">Admin Menu</div>
        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('admin.categories') }}">📁 Kategori</a>
        <a href="{{ route('admin.products') }}" class="active">📦 Verifikasi Produk</a>
    </aside>

    <div class="dashboard-content">
        <div class="page-header">
            <h1>📦 Verifikasi Produk</h1>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Penjual</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->seller->name ?? '-' }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td><span class="badge badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span></td>
                            <td>
                                <div class="actions">
                                    @if($product->status === 'pending')
                                        <form action="{{ route('admin.products.approve', $product) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-success btn-sm">✓ Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.products.reject', $product) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-danger btn-sm">✗ Tolak</button>
                                        </form>
                                    @else
                                        <span style="font-size:0.8rem;color:var(--gray)">-</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:2rem;color:var(--gray)">Tidak ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
