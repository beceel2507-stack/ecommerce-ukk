@extends('layouts.main')
@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="container section">
    <div class="confirmation-box">
        <div class="icon">✅</div>
        <h2 style="margin-bottom:0.5rem">Pesanan Berhasil Dibuat!</h2>
        <p style="color:var(--gray);margin-bottom:2rem">Terima kasih! Pesanan Anda sedang diproses.</p>

        <div style="text-align:left;background:#f9fafb;padding:1.5rem;border-radius:8px;margin-bottom:2rem">
            <h4 style="margin-bottom:1rem">Detail Pesanan</h4>
            <table style="width:100%">
                <tr>
                    <td style="padding:0.4rem 0;color:var(--gray)">No. Order</td>
                    <td style="padding:0.4rem 0;font-weight:600">{{ $order->order_number }}</td>
                </tr>
                <tr>
                    <td style="padding:0.4rem 0;color:var(--gray)">Total</td>
                    <td style="padding:0.4rem 0;font-weight:700;color:var(--primary)">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td style="padding:0.4rem 0;color:var(--gray)">Metode Pembayaran</td>
                    <td style="padding:0.4rem 0">
                        @if($order->payment_method == 'bank_transfer') Transfer Bank
                        @elseif($order->payment_method == 'e_wallet') E-Wallet
                        @else COD
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding:0.4rem 0;color:var(--gray)">Alamat</td>
                    <td style="padding:0.4rem 0">{{ $order->shipping_address }}</td>
                </tr>
                <tr>
                    <td style="padding:0.4rem 0;color:var(--gray)">Status</td>
                    <td style="padding:0.4rem 0"><span class="badge badge-pending">{{ $order->status }}</span></td>
                </tr>
            </table>
        </div>

        <h4 style="margin-bottom:1rem;text-align:left">Item Pesanan</h4>
        <div class="table-wrapper" style="margin-bottom:2rem">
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
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($order->payment_method !== 'cod' && (!$order->payment || $order->payment->status === 'pending'))
            <div style="text-align:left;background:#fef3c7;padding:1.5rem;border-radius:8px;margin-bottom:2rem">
                <h4 style="margin-bottom:0.5rem">📤 Upload Bukti Pembayaran</h4>
                <p style="font-size:0.85rem;color:#92400e;margin-bottom:1rem">Kirim bukti transfer untuk mempercepat proses pesanan Anda.</p>
                <form action="{{ route('checkout.uploadProof', $order) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="proof_image" class="form-control" accept="image/*" required style="margin-bottom:0.5rem">
                    <button type="submit" class="btn btn-warning btn-sm">Upload Bukti</button>
                </form>
            </div>
        @endif

        <div class="actions" style="justify-content:center">
            <a href="{{ route('orders.index') }}" class="btn btn-dark">Lihat Semua Pesanan</a>
            <a href="{{ route('shop.index') }}" class="btn btn-outline">Lanjut Belanja</a>
        </div>
    </div>
</div>
@endsection
