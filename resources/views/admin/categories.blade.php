@extends('layouts.main')
@section('title', 'Kelola Kategori')

@section('content')
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-title">Admin Menu</div>
        <a href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('admin.categories') }}" class="active">📁 Kategori</a>
        <a href="{{ route('admin.products') }}">📦 Verifikasi Produk</a>
    </aside>

    <div class="dashboard-content">
        <div class="page-header">
            <h1>📁 Kelola Kategori</h1>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Slug</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $category)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td><code style="background:#f3f4f6;padding:2px 6px;border-radius:3px;font-size:0.85rem">{{ $category->slug }}</code></td>
                            <td>{{ $category->products_count }} produk</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-dark btn-sm">Edit</a>
                                    <form action="{{ route('admin.categories.delete', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;padding:2rem;color:var(--gray)">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
