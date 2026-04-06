@extends('layouts.main')
@section('title', 'Kelola Order Penjual')

@section('content')
<div class="dashboard-layout">
    <aside class="sidebar">
        <div class="sidebar-title">Seller Menu</div>
        <a href="{{ route('seller.dashboard') }}">📊 Dashboard</a>
        <a href="{{ route('seller.products') }}">📦 Produk Saya</a>
        <a href="{{ route('seller.orders') }}" class="active">🧾 Kelola Order</a>
    </aside>

    <div class="dashboard-content">
        <div class="page-header">
            <h1>🧾 Kelola Order Masuk</h1>
            <p>Kelola pesanan yang berisi produk-produk Anda.</p>
        </div>

        @if($orders->count() > 0)
            @foreach($orders as $order)
                <div class="card" style="margin-bottom:1.5rem;padding:1.5rem">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:0.5rem">
                        <div>
                            <strong style="font-size:1.1rem">{{ $order->order_number }}</strong>
                            <span style="color:var(--gray);margin-left:0.5rem;font-size:0.85rem">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            <br>
                            <br>
                            <small>Pembeli: <strong>{{ $order->user->name }}</strong></small>
                            <span style="margin: 0 0.5rem; color: #ccc">|</span>
                            <small>Metode: <strong style="text-transform: uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</strong></small>
                            <span style="margin: 0 0.5rem; color: #ccc">|</span>
                            <small>Pembayaran: 
                                <strong class="badge" style="background: {{ $order->payment && $order->payment->status == 'confirmed' ? 'var(--success-bg)' : '#fff3cd' }}; color: {{ $order->payment && $order->payment->status == 'confirmed' ? 'var(--success)' : '#856404' }}; padding: 2px 6px; font-size: 0.75rem; border: 1px solid currentColor">
                                    {{ ucfirst($order->payment->status ?? 'pending') }}
                                </strong>
                                @if($order->payment && $order->payment->status !== 'confirmed')
                                    <form action="{{ route('seller.orders.confirmPayment', $order) }}" method="POST" style="display:inline;margin-left:0.5rem">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-xs" style="padding:1px 5px;font-size:0.7rem">Konfirmasi Pembayaran</button>
                                    </form>
                                @endif
                            </small>
                        </div>
                        <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </div>

                    <div class="table-wrapper">
                        <table style="background:#f9fafb">
                            <thead>
                                <tr>
                                    <th>Produk Anda</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $sellerSubtotal = 0; @endphp
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product->name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                    </tr>
                                    @php $sellerSubtotal += ($item->price * $item->quantity); @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" style="text-align:right;font-weight:600">Total Pendapatan Anda:</td>
                                    <td style="font-weight:700;color:var(--success)">Rp {{ number_format($sellerSubtotal, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1rem;flex-wrap:wrap;gap:1rem;background:#fff;padding:1rem;border-radius:6px;border:1px solid #eee">
                        <div style="font-size:0.85rem">
                            Alamat Pengiriman: <br>
                            <span style="color:var(--gray)">{{ $order->shipping_address }}</span>
                        </div>
                        
                        <form action="{{ route('seller.orders.updateStatus', $order) }}" method="POST" style="display:flex;gap:0.5rem;align-items:center">
                            @csrf
                            @method('PATCH')
                            <label style="font-size:0.85rem;font-weight:600">Update Status:</label>
                            <select name="status" class="form-control" style="width:auto;padding:0.4rem;font-size:0.85rem">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="btn btn-dark btn-sm">Simpan</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @else
            <div style="text-align:center;padding:4rem;background:#fff;border-radius:8px">
                <p style="font-size:4rem;margin-bottom:1rem">🧾</p>
                <h3 style="margin-bottom:0.5rem">Belum ada pesanan masuk</h3>
                <p style="color:var(--gray)">Pesanan pelanggan akan muncul di sini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
