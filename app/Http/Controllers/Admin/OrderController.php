<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DiscountType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderStoreRequest;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a paginated list of laundry orders and their history.
     */
    public function index(Request $request): View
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

    /**
     * Show the form for creating a new order.
     */
    public function create(): View
    {
        $services = Service::query()
            ->active()
            ->orderBy('name')
            ->get();

        $maxEstimatedHours = (int) ($services->max('estimated_hours') ?: 24);

        return view('admin.orders.create', [
            'customers' => Customer::query()
                ->orderBy('name')
                ->get(['id', 'name', 'phone']),
            'services' => $services,
            'discountTypes' => DiscountType::cases(),
            'estimatedDefault' => now()->addHours($maxEstimatedHours)->format('Y-m-d\TH:i'),
        ]);
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(OrderStoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $order = DB::transaction(function () use ($request, $validated): Order {
            $customer = ! empty($validated['customer_id'])
                ? Customer::query()->findOrFail((int) $validated['customer_id'])
                : Customer::query()->create([
                    'name' => $validated['customer_name'],
                    'phone' => $validated['customer_phone'] ?: null,
                    'address' => $validated['customer_address'] ?: null,
                    'notes' => $validated['customer_notes'] ?: null,
                ]);

            $services = Service::query()
                ->whereIn('id', collect($validated['items'])->pluck('service_id'))
                ->get()
                ->keyBy('id');

            $receivedAt = now();
            $items = [];
            $subtotal = 0;
            $maxEstimatedHours = 0;

            foreach ($validated['items'] as $item) {
                $service = $services->get((int) $item['service_id']);
                $quantity = (float) $item['quantity'];
                $lineSubtotal = (int) round($service->price * $quantity);

                $items[] = [
                    'service_id' => $service->id,
                    'service_name' => $service->name,
                    'unit' => $service->unit->value,
                    'quantity' => $quantity,
                    'unit_price' => $service->price,
                    'subtotal' => $lineSubtotal,
                ];

                $subtotal += $lineSubtotal;
                $maxEstimatedHours = max($maxEstimatedHours, $service->estimated_hours);
            }

            $discountType = DiscountType::from($validated['discount_type'] ?? DiscountType::Fixed->value);
            $discountValue = (int) ($validated['discount_value'] ?? 0);
            $discountAmount = $discountType === DiscountType::Percent
                ? (int) round($subtotal * $discountValue / 100)
                : min($discountValue, $subtotal);

            if ($discountValue === 0) {
                $discountType = null;
                $discountAmount = 0;
            }

            $deliveryFee = (int) ($validated['delivery_fee'] ?? 0);
            $totalPrice = $subtotal - $discountAmount + $deliveryFee;
            $paidAmount = (int) ($validated['paid_amount'] ?? 0);

            $paymentStatus = match (true) {
                $paidAmount === 0 => PaymentStatus::Unpaid,
                $paidAmount >= $totalPrice => PaymentStatus::Paid,
                default => PaymentStatus::PartiallyPaid,
            };

            $estimatedCompletedAt = ! empty($validated['estimated_completed_at'])
                ? Carbon::parse($validated['estimated_completed_at'])
                : $receivedAt->copy()->addHours($maxEstimatedHours ?: 24);

            $order = $customer->orders()->create([
                'order_number' => Order::generateOrderNumber($receivedAt),
                'subtotal' => $subtotal,
                'discount_type' => $discountType,
                'discount_value' => $discountType === null ? 0 : $discountValue,
                'discount_amount' => $discountAmount,
                'delivery_fee' => $deliveryFee,
                'total_price' => $totalPrice,
                'paid_amount' => $paidAmount,
                'status' => OrderStatus::Received,
                'payment_status' => $paymentStatus,
                'notes' => $validated['notes'] ?: null,
                'received_at' => $receivedAt,
                'estimated_completed_at' => $estimatedCompletedAt,
                'created_by' => $request->user()?->id,
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('status', "Pesanan {$order->order_number} berhasil dibuat.");
    }

    /**
     * Advance or cancel the specified order status.
     */
    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $validated = $request->validated();
        $targetStatus = OrderStatus::from($validated['status']);

        if (! $order->status->canTransitionTo($targetStatus)) {
            return redirect()
                ->back()
                ->with('error', "Status pesanan tidak dapat diubah dari {$order->status->label()} ke {$targetStatus->label()}.");
        }

        $updates = [
            'status' => $targetStatus,
            'cancelled_at' => null,
            'cancellation_reason' => null,
            'completed_at' => null,
        ];

        if ($targetStatus === OrderStatus::Cancelled) {
            $updates['cancelled_at'] = now();
            $updates['cancellation_reason'] = $validated['cancellation_reason'];
        } elseif ($targetStatus === OrderStatus::Completed) {
            $updates['completed_at'] = now();
        }

        $order->update($updates);

        $message = $targetStatus === OrderStatus::Cancelled
            ? "Pesanan {$order->order_number} telah dibatalkan."
            : "Status pesanan {$order->order_number} diubah menjadi {$targetStatus->label()}.";

        return redirect()
            ->back()
            ->with('status', $message);
    }
}
