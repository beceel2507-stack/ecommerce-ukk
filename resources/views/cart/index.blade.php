@extends('layouts.main')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="container section">
    <h1 class="section-title">🛒 Keranjang Belanja</h1>

    @if($cartItems->count() > 0)
        <div class="table-wrapper" style="margin-bottom:2rem">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:1rem">
                                    <div style="width:60px;height:60px;background:#e5e7eb;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:0.7rem;overflow:hidden">
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" style="width:100%;height:100%;object-fit:cover">
                                        @else
                                            📷
                                        @endif
                                    </div>
                                    <div>
                                        <strong>{{ $item->product->name }}</strong>
                                        <br><small style="color:var(--gray)">{{ $item->product->category->name ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.update', $item) }}" method="POST" style="display:flex;gap:0.3rem;align-items:center">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" style="width:60px;padding:0.3rem;border:1px solid #e5e7eb;border-radius:4px;text-align:center">
                                    <button type="submit" class="btn btn-dark btn-sm">Update</button>
                                </form>
                            </td>
                            <td><strong>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</strong></td>
                            <td>
                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="cart-summary" style="max-width:400px;margin-left:auto">
            <h3 style="margin-bottom:1rem">Ringkasan Belanja</h3>
            <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem">
                <span>Total Item</span>
                <span>{{ $cartItems->sum('quantity') }} produk</span>
            </div>
            <div class="cart-total">
                <span>Total</span>
                <span style="color:var(--primary)">Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('checkout.index') }}" class="btn btn-primary" style="width:100%;margin-top:1rem;font-size:1rem;padding:0.8rem">Checkout →</a>
        </div>
    @else
        <div style="text-align:center;padding:4rem;background:#fff;border-radius:8px">
            <p style="font-size:4rem;margin-bottom:1rem">🛒</p>
            <h3 style="margin-bottom:0.5rem">Keranjang Anda kosong</h3>
            <p style="color:var(--gray);margin-bottom:1.5rem">Ayo mulai belanja dan temukan produk favoritmu!</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Mulai Belanja</a>
        </div>
    @endif
</div>
@endsection
