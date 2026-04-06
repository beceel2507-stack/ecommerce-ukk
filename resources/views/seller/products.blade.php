@extends('layouts.main')
@section('title', 'Produk Saya')

@section('content')
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-title">Seller Menu</div>
        <a href="{{ route('seller.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('seller.products') }}" class="active">📦 Produk Saya</a>
        <a href="{{ route('seller.orders') }}">🧾 Kelola Order</a>
    </aside>

    <div class="dashboard-content">
        <div class="page-header">
            <h1>📦 Produk Saya</h1>
            <a href="{{ route('seller.products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $product)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td><span class="badge badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span></td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-dark btn-sm">Edit</a>
                                    <form action="{{ route('seller.products.delete', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:2rem;color:var(--gray)">
                                Belum ada produk. <a href="{{ route('seller.products.create') }}" style="color:var(--primary)">Tambah sekarang!</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
