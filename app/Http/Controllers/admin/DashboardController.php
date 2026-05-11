<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = Order::with(['orderUpdates', 'product', 'user'])->get();

        // Status terbaru tiap order
        $orders->map(function ($order) {
            $order->current_status =
                optional($order->orderUpdates->last())->status
                ?? $order->status_pembayaran;

            return $order;
        });

        // Stat cards
        $totalProduk  = Product::count();
        $totalPesanan = $orders->count();

        $totalPendapatan = $orders
            ->where('current_status', 'Selesai')
            ->sum('total_harga');

        $totalPembeli = User::where('role', 'pembeli')->count();

        $pesananPending = $orders
            ->where('current_status', 'Pending')
            ->count();

        // Chart penjualan
        $chartPenjualan = Order::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('COUNT(*) as total_order'),
                DB::raw('SUM(total_harga) as total_pendapatan')
            )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $labels = [];
        $dataOrder = [];
        $dataPendapatan = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');

            $found = $chartPenjualan->firstWhere('tanggal', $date);

            $labels[] = now()->subDays($i)
                ->locale('id')
                ->isoFormat('D MMM');

            $dataOrder[] = $found ? (int) $found->total_order : 0;

            $dataPendapatan[] = $found
                ? (float) $found->total_pendapatan
                : 0;
        }

        // Produk terlaris
        $produkTerlaris = Order::select(
                'product_id',
                DB::raw('SUM(jumlah) as total_terjual'),
                DB::raw('SUM(total_harga) as total_revenue')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Pesanan terbaru
        $pesananTerbaru = Order::with([
                'user',
                'product',
                'orderUpdates'
            ])
            ->latest()
            ->limit(5)
            ->get();

        // Status breakdown
        $statusBreakdown = [
            'Pending' => 0,
            'Proses' => 0,
            'Packing' => 0,
            'Pengantaran' => 0,
            'Selesai' => 0,
        ];

        foreach ($orders as $order) {
            $status = $order->current_status;

            if (isset($statusBreakdown[$status])) {
                $statusBreakdown[$status]++;
            }
        }

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalPesanan',
            'totalPendapatan',
            'totalPembeli',
            'pesananPending',
            'labels',
            'dataOrder',
            'dataPendapatan',
            'produkTerlaris',
            'pesananTerbaru',
            'statusBreakdown'
        ));
    }
}