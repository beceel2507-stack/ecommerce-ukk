@extends('layouts.main')
@section('title', 'Belanja Fashion Online')

@section('content')
<!-- Hero -->
<section class="hero">
    <h1>Welcome to H<span>&</span>M</h1>
    <p>Temukan koleksi fashion terlengkap dan terbaru dengan harga terbaik. Belanja mudah, pengiriman cepat!</p>
    <a href="#products" class="btn btn-primary" style="font-size:1rem; padding:0.8rem 2.5rem">Mulai Belanja →</a>
</section>

<div class="container">
    <!-- Search -->
    <section class="section">
        <form action="{{ route('shop.index') }}" method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Cari produk..." value="{{ request('search') }}" class="form-control">
            <button type="submit" class="btn btn-dark">Cari</button>
        </form>

        <!-- Categories -->
        <div class="category-pills">
            <a href="{{ route('shop.index') }}" class="category-pill {{ !request('category') ? 'active' : '' }}">Semua</a>
            @foreach($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                   class="category-pill {{ request('category') == $category->slug ? 'active' : '' }}">
                    {{ $category->name }} ({{ $category->products_count }})
                </a>
            @endforeach
        </div>
    </section>

    <!-- Products -->
    <section id="products">
        <h2 class="section-title">🛍️ Produk Terbaru</h2>

        @if($products->count() > 0)
            <div class="grid grid-4">
                @foreach($products as $product)
                    <div class="card product-card">
                        <div class="product-image">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width:100%;height:280px;object-fit:cover">
                            @else
                                📷 No Image
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="product-category">{{ $product->category->name ?? 'Uncategorized' }}</div>
                            <div class="product-name"><a href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></div>
                            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            <div style="margin-top:0.8rem">
                                @auth
                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-dark btn-sm" style="width:100%">+ Keranjang</button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-dark btn-sm" style="width:100%;display:block">Login untuk beli</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top:2rem; text-align:center">
                {{ $products->links() }}
            </div>
        @else
            <div style="text-align:center; padding:3rem; color:var(--gray)">
                <p style="font-size:3rem; margin-bottom:1rem">🔍</p>
                <p>Tidak ada produk ditemukan.</p>
            </div>
        @endif
    </section>
</div>
@endsection
