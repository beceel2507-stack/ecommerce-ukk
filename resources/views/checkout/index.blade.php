@extends('layouts.main')
@section('title', 'Checkout')

@section('content')
<div class="container section">
    <h1 class="section-title">📋 Checkout</h1>

    <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:2rem">
        <div>
            <!-- Order Summary -->
            <div class="table-wrapper" style="margin-bottom:2rem">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" style="font-weight:700;text-align:right">Total:</td>
                            <td style="font-weight:700;color:var(--primary)">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div>
            <!-- Checkout Form -->
            <div class="card" style="padding:1.5rem">
                <h3 style="margin-bottom:1.5rem">Detail Pengiriman & Pembayaran</h3>

                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="shipping_address">Alamat Pengiriman</label>
                        <textarea name="shipping_address" id="shipping_address" class="form-control" required placeholder="Masukkan alamat lengkap pengiriman...">{{ auth()->user()->address }}</textarea>
                        @error('shipping_address')
                            <p style="color:var(--danger);font-size:0.8rem;margin-top:0.3rem">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_method">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" class="form-control" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="bank_transfer">Transfer Bank</option>
                            <option value="e_wallet">E-Wallet (OVO/GoPay/DANA)</option>
                            <option value="cod">COD (Bayar di Tempat)</option>
                        </select>
                        @error('payment_method')
                            <p style="color:var(--danger);font-size:0.8rem;margin-top:0.3rem">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;font-size:1rem;padding:0.8rem;margin-top:1rem">
                        💳 Buat Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
