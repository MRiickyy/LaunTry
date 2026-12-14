<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $start = now()->subDays(13)->startOfDay();

        // Pendapatan per hari (14 hari terakhir), pesanan batal tidak dihitung
        $totals = Order::query()
            ->where('status', '!=', OrderStatus::Cancelled)
            ->where('received_at', '>=', $start)
            ->get(['received_at', 'total_price'])
            ->groupBy(fn ($order) => $order->received_at->toDateString())
            ->map(fn ($group) => $group->sum('total_price'));

        $dailyRevenue = [];
        for ($i = 0; $i < 14; $i++) {
            $date = $start->copy()->addDays($i)->toDateString();
            $dailyRevenue[$date] = (int) ($totals[$date] ?? 0);
        }

        // Pesanan terbaru
        $recentOrders = Order::query()
            ->with(['customer', 'items'])
            ->latest('received_at')
            ->limit(5)
            ->get()
            ->map(fn ($order) => [
                'kode' => $order->order_number,
                'pelanggan' => $order->customer?->name ?? '-',
                'info' => $order->itemsSummary(),
                'status' => $order->status->label(),
                'tone' => match ($order->status) {
                    OrderStatus::Received => 'slate',
                    OrderStatus::Washing => 'sky',
                    OrderStatus::Drying => 'amber',
                    OrderStatus::Ironing => 'violet',
                    OrderStatus::Ready => 'emerald',
                    OrderStatus::Completed => 'teal',
                    OrderStatus::Cancelled => 'rose',
                },
                'total' => (int) $order->total_price,
                'waktu' => $order->received_at->copy()->locale('id')->translatedFormat('j M, H:i'),
            ])
            ->all();

        return view('admin.dashboard', [
            'admin' => $request->user(),
            'periode' => $start->copy()->locale('id')->translatedFormat('j M').' - '.now()->locale('id')->translatedFormat('j M Y'),
            'dailyRevenue' => $dailyRevenue,
            'today' => now()->toDateString(),
            'totalRevenue' => array_sum($dailyRevenue),
            'recentOrders' => $recentOrders,
            'summary' => Order::statusSummary(),
            'todayCount' => Order::query()->whereDate('received_at', today())->count(),
        ]);
    }
}
