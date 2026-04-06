@extends('layouts.main')
@section('title', 'Pesanan Saya')

@section('content')
<div class="container section">
    <h1 class="section-title">📦 Pesanan Saya</h1>

    @if($orders->count() > 0)
        @foreach($orders as $order)
            <div class="card" style="margin-bottom:1.5rem;padding:1.5rem">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:0.5rem">
                    <div>
                        <strong style="font-size:1.1rem">{{ $order->order_number }}</strong>
                        <span style="color:var(--gray);margin-left:0.5rem;font-size:0.85rem">{{ $order->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'Produk dihapus' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1rem;flex-wrap:wrap;gap:0.5rem">
                    <div style="font-size:0.85rem;color:var(--gray)">
                        Metode: <strong>
                            @if($order->payment_method == 'bank_transfer') Transfer Bank
                            @elseif($order->payment_method == 'e_wallet') E-Wallet
                            @else COD
                            @endif
                        </strong>
                        @if($order->payment)
                            | Pembayaran: <span class="badge badge-{{ $order->payment->status }}">{{ ucfirst($order->payment->status) }}</span>
                        @endif
                    </div>
                    <div style="font-size:1.2rem;font-weight:700;color:var(--primary)">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div style="text-align:center;padding:4rem;background:#fff;border-radius:8px">
            <p style="font-size:4rem;margin-bottom:1rem">📦</p>
            <h3 style="margin-bottom:0.5rem">Belum ada pesanan</h3>
            <p style="color:var(--gray);margin-bottom:1.5rem">Ayo mulai belanja!</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary">Mulai Belanja</a>
        </div>
    @endif
</div>
@endsection
