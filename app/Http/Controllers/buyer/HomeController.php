<?php

namespace App\Http\Controllers\Buyer;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->latest()->paginate(12);
        return view('buyer.home', compact('products'));
    }

    public function show(Product $product)
    {
        return view('buyer.detail', compact('product'));
    }

    public function checkout(Product $product)
    {
        return view('buyer.checkout', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'jumlah'           => 'required|integer|min:1|max:' . $product->stok,
            'jenis_pembayaran' => 'required|in:COD,Transfer',
        ]);

        $total = $product->harga * $request->jumlah;

        $transaction = Order::create([
            'user_id'          => auth()->id(),
            'product_id'       => $product->id,
            'nama_barang'      => $product->nama_barang,
            'jumlah'           => $request->jumlah,
            'total_harga'      => $total,
            'jenis_pembayaran' => $request->jenis_pembayaran,
            'status_pembayaran' => 'Pending',
        ]);

        // Kurangi stok
        $product->decrement('stok', $request->jumlah);

        // Buat order update awal
        $transaction->orderUpdates()->create(['status' => 'Proses']);

        return redirect()->route('buyer.riwayat')->with('success', 'Pesanan berhasil dibuat!');
    }

    public function riwayat()
    {
        $orders = Order::with(['product', 'orderUpdates'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        return view('buyer.riwayat', compact('orders'));
    }
}