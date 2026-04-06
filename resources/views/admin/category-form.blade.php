@extends('layouts.main')
@section('title', isset($category) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-title">Admin Menu</div>
        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('admin.categories') }}" class="active">📁 Kategori</a>
        <a href="{{ route('admin.products') }}">📦 Verifikasi Produk</a>
    </aside>

    <div class="dashboard-content">
        <div class="dashboard-header">
            <h1>{{ isset($category) ? '✏️ Edit Kategori' : '➕ Tambah Kategori Baru' }}</h1>
        </div>

        <div class="card" style="max-width:600px;padding:2rem">
            <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($category))
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="name">Nama Kategori</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required>
                    @error('name') <p style="color:var(--danger);font-size:0.8rem;margin-top:0.3rem">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description" class="form-control">{{ old('description', $category->description ?? '') }}</textarea>
                    @error('description') <p style="color:var(--danger);font-size:0.8rem;margin-top:0.3rem">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label for="image">Gambar (opsional)</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                    @if(isset($category) && $category->image)
                        <p style="font-size:0.8rem;color:var(--gray);margin-top:0.3rem">Gambar saat ini: {{ $category->image }}</p>
                    @endif
                </div>

                <div class="actions" style="margin-top:1.5rem">
                    <button type="submit" class="btn btn-primary">{{ isset($category) ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
                    <a href="{{ route('admin.categories') }}" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
