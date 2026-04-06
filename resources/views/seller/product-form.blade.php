@extends('layouts.main')
@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-title">Seller Menu</div>
        <a href="{{ route('seller.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('seller.products') }}" class="active">📦 Produk Saya</a>
        <a href="{{ route('seller.orders') }}">🧾 Kelola Order</a>
    </aside>

    <div class="dashboard-content">
        <div class="dashboard-header">
            <h1>{{ isset($product) ? '✏️ Edit Produk' : '➕ Tambah Produk Baru' }}</h1>
            <p>{{ isset($product) ? 'Perubahan akan memerlukan verifikasi ulang admin.' : 'Produk akan menunggu verifikasi admin sebelum tampil di toko.' }}</p>
        </div>

        <div class="card" style="max-width:700px;padding:2rem">
            <form action="{{ isset($product) ? route('seller.products.update', $product) : route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($product))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="name">Nama Produk</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name ?? '') }}" required>
                    @error('name') <p style="color:var(--danger);font-size:0.8rem;margin-top:0.3rem">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="category_id">Kategori</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p style="color:var(--danger);font-size:0.8rem;margin-top:0.3rem">{{ $message }}</p> @enderror
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                    <div class="form-group">
                        <label for="price">Harga (Rp)</label>
                        <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price ?? '') }}" min="0" required>
                        @error('price') <p style="color:var(--danger);font-size:0.8rem;margin-top:0.3rem">{{ $message }}</p> @enderror
                    </div>

                    <div class="form-group">
                        <label for="stock">Stok</label>
                        <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock ?? '') }}" min="0" required>
                        @error('stock') <p style="color:var(--danger);font-size:0.8rem;margin-top:0.3rem">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="image">Gambar Produk</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    @if(isset($product) && $product->image)
                        <p style="font-size:0.8rem;color:var(--gray);margin-top:0.3rem">Gambar saat ini: {{ $product->image }}</p>
                    @endif
                </div>

                <div class="actions" style="margin-top:1.5rem">
                    <button type="submit" class="btn btn-primary">{{ isset($product) ? 'Simpan Perubahan' : 'Upload Produk' }}</button>
                    <a href="{{ route('seller.products') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
