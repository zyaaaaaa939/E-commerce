<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderUpdate;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'product', 'orderUpdates'])
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'product', 'orderUpdates']);

        return view('admin.orders.show', compact('order'));
    }

public function updateStatus(Request $request, Order $order)    {
        $request->validate([
            'status' => 'required|in:Proses,Packing,Pengantaran,Selesai',
        ]);

        if ($order->orderUpdates()->exists()) {

            $order->orderUpdates()
                ->latest()
                ->first()
                ->update([
                    'status' => $request->status
                ]);

        } else {

            OrderUpdate::create([
                'order_id' => $order->id,
                'status' => $request->status,
            ]);
        }

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Status pesanan berhasil diupdate!');
    }
}