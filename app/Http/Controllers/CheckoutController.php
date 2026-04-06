<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang Anda kosong!');
        }

        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        return view('checkout.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:bank_transfer,e_wallet,cod',
        ]);

        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang Anda kosong!');
        }

        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'total' => $total,
            'status' => 'pending',
            'shipping_address' => $request->shipping_address,
            'payment_method' => $request->payment_method,
        ]);

        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);

            // Reduce stock
            $item->product->decrement('stock', $item->quantity);
        }

        // Create payment
        Payment::create([
            'order_id' => $order->id,
            'method' => $request->payment_method,
            'amount' => $total,
            'status' => 'pending',
        ]);

        // Clear cart
        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('checkout.confirmation', $order)->with('success', 'Order berhasil dibuat!');
    }

    public function confirmation(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.product', 'payment']);

        return view('checkout.confirmation', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate(['proof_image' => 'required|image|max:2048']);

        $path = $request->file('proof_image')->store('payment_proofs', 'public');

        $order->payment->update([
            'proof_image' => $path,
            'status' => 'confirmed',
        ]);

        return redirect()->route('orders.index')->with('success', 'Bukti pembayaran berhasil diunggah!');
    }

    public function orders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->with(['items.product', 'payment'])
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }
}
