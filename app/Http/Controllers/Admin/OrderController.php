<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a paginated list of laundry orders and their history.
     */
    public function __invoke(Request $request): View
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'status' => $request->string('status')->toString(),
            'payment' => $request->string('payment')->toString(),
        ];

        $orders = Order::query()
            ->with(['customer', 'items'])
            ->filter($filters)
            ->orderByDesc('received_at')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'filters' => $filters,
            'statuses' => OrderStatus::cases(),
            'paymentStatuses' => PaymentStatus::cases(),
            'summary' => Order::statusSummary(),
        ]);
    }
}
