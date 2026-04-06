<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Order;

class SellerController extends Controller
{
    public function dashboard()
    {
        $seller = auth()->user();
        $stats = [
            'total_products' => $seller->products()->count(),
            'approved_products' => $seller->products()->where('status', 'approved')->count(),
            'pending_products' => $seller->products()->where('status', 'pending')->count(),
            'rejected_products' => $seller->products()->where('status', 'rejected')->count(),
        ];

        $products = $seller->products()->with('category')->latest()->take(5)->get();

        return view('seller.dashboard', compact('stats', 'products'));
    }

    public function products()
    {
        $products = auth()->user()->products()->with('category')->latest()->get();
        return view('seller.products', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        return view('seller.product-form', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'category_id', 'description', 'price', 'stock');
        $data['seller_id'] = auth()->id();
        $data['slug'] = Str::slug($request->name) . '-' . Str::random(5);
        $data['status'] = 'pending';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('seller.products')->with('success', 'Produk berhasil ditambahkan! Menunggu verifikasi admin.');
    }

    public function editProduct(Product $product)
    {
        if ($product->seller_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::all();
        return view('seller.product-form', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        if ($product->seller_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('name', 'category_id', 'description', 'price', 'stock');
        $data['status'] = 'pending'; // Re-submit for approval after edit

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('seller.products')->with('success', 'Produk berhasil diperbarui! Menunggu verifikasi ulang.');
    }

    public function deleteProduct(Product $product)
    {
        if ($product->seller_id !== auth()->id()) {
            abort(403);
        }

        $product->delete();
        return redirect()->route('seller.products')->with('success', 'Produk berhasil dihapus.');
    }

    public function orders()
    {
        $seller = auth()->user();
        // Get orders that contain at least one product from this seller
        $orders = \App\Models\Order::whereHas('items.product', function ($query) use ($seller) {
            $query->where('seller_id', $seller->id);
        })->with(['user', 'items' => function ($query) use ($seller) {
            $query->whereHas('product', function ($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })->with('product');
        }])->latest()->get();

        return view('seller.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, \App\Models\Order $order)
    {
        $seller = auth()->user();
        
        // Ensure the order has items from this seller
        $hasSellerProduct = $order->items()->whereHas('product', function ($query) use ($seller) {
            $query->where('seller_id', $seller->id);
        })->exists();

        if (!$hasSellerProduct) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        // If order is completed, also mark payment as confirmed
        if ($request->status === 'completed' && $order->payment) {
            $order->payment->update(['status' => 'confirmed']);
        }

        return redirect()->route('seller.orders')->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function confirmPayment(Order $order)
    {
        // Security check
        $hasSellerProduct = $order->items()->whereHas('product', function ($q) {
            $q->where('seller_id', auth()->id());
        })->exists();

        if (!$hasSellerProduct) {
            abort(403);
        }

        if ($order->payment) {
            $order->payment->update(['status' => 'confirmed']);
        }

        return redirect()->back()->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }
}
