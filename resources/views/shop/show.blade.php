@extends('layouts.main')
@section('title', $product->name)

@section('content')
<div class="container">
    <div class="product-detail">
        <div>
            <div class="product-detail-image" style="border-radius:8px">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width:100%;height:500px;object-fit:cover;border-radius:8px">
                @else
                    📷 No Image
                @endif
            </div>
        </div>
        <div class="product-detail-info">
            <p style="color:var(--gray);font-size:0.85rem;text-transform:uppercase;letter-spacing:1px">{{ $product->category->name ?? '' }}</p>
            <h1>{{ $product->name }}</h1>
            <div class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

            <p class="description">{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>

            <p style="margin-bottom:1rem;font-size:0.9rem">
                <strong>Stok:</strong>
                @if($product->stock > 0)
                    <span style="color:var(--success)">{{ $product->stock }} tersedia</span>
                @else
                    <span style="color:var(--danger)">Habis</span>
                @endif
            </p>

            <p style="margin-bottom:1.5rem;font-size:0.9rem;color:var(--gray)">
                Dijual oleh: <strong style="color:var(--dark)">{{ $product->seller->name ?? 'Unknown' }}</strong>
            </p>

            @auth
                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <div class="quantity-control">
                            <label style="font-weight:600">Jumlah:</label>
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;font-size:1rem;padding:1rem">🛒 Tambah ke Keranjang</button>
                    </form>
                @else
                    <button class="btn btn-dark" style="width:100%;opacity:0.5" disabled>Stok Habis</button>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;font-size:1rem;padding:1rem;display:block">Login untuk membeli</a>
            @endauth
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <section class="section">
            <h2 class="section-title">Produk Terkait</h2>
            <div class="grid grid-4">
                @foreach($relatedProducts as $related)
                    <div class="card product-card">
                        <div class="product-image">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" style="width:100%;height:280px;object-fit:cover">
                            @else
                                📷 No Image
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="product-category">{{ $related->category->name ?? '' }}</div>
                            <div class="product-name"><a href="{{ route('shop.show', $related) }}">{{ $related->name }}</a></div>
                            <div class="product-price">Rp {{ number_format($related->price, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
