<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Seed sample laundry orders for local and test environments only.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('OrderSeeder dilewati di produksi karena hanya berisi data demo.');

            return;
        }

        $services = Service::query()
            ->whereIn('code', [
                'CKS-REG',
                'CKS-EXP',
                'CKL-REG',
                'STR-KG',
                'BED-COV',
                'JAS-DRY',
            ])
            ->get()
            ->keyBy('code');

        $orders = [
            [
                'order_number' => 'LT-2026-0001',
                'customer_name' => 'Rina Kartika',
                'customer_phone' => '0812-3456-7890',
                'service_code' => 'CKS-REG',
                'quantity' => 3.5,
                'status' => OrderStatus::Received,
                'payment_status' => PaymentStatus::Unpaid,
                'notes' => 'Pisahkan pakaian putih dari pakaian berwarna.',
                'hours_ago' => 2,
            ],
            [
                'order_number' => 'LT-2026-0002',
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '0813-2211-3344',
                'service_code' => 'CKS-EXP',
                'quantity' => 2,
                'status' => OrderStatus::Washing,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 74,
            ],
            [
                'order_number' => 'LT-2026-0003',
                'customer_name' => 'Siti Aminah',
                'customer_phone' => '0857-8899-1122',
                'service_code' => 'CKL-REG',
                'quantity' => 5,
                'status' => OrderStatus::Drying,
                'payment_status' => PaymentStatus::Paid,
                'notes' => 'Tanpa pewangi tambahan.',
                'hours_ago' => 20,
            ],
            [
                'order_number' => 'LT-2026-0004',
                'customer_name' => 'Andi Pratama',
                'customer_phone' => '0821-4455-6677',
                'service_code' => 'STR-KG',
                'quantity' => 4,
                'status' => OrderStatus::Ironing,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 26,
            ],
            [
                'order_number' => 'LT-2026-0005',
                'customer_name' => 'Dewi Lestari',
                'customer_phone' => '0812-7788-9900',
                'service_code' => 'BED-COV',
                'quantity' => 2,
                'status' => OrderStatus::Ready,
                'payment_status' => PaymentStatus::Unpaid,
                'notes' => 'Bed cover ukuran queen.',
                'hours_ago' => 44,
            ],
            [
                'order_number' => 'LT-2026-0006',
                'customer_name' => 'Joko Susilo',
                'customer_phone' => '0818-3344-5566',
                'service_code' => 'JAS-DRY',
                'quantity' => 1,
                'status' => OrderStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 80,
            ],
            [
                'order_number' => 'LT-2026-0007',
                'customer_name' => 'Maya Anggraini',
                'customer_phone' => '0896-1122-3344',
                'service_code' => 'CKS-REG',
                'quantity' => 2.5,
                'status' => OrderStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 90,
            ],
            [
                'order_number' => 'LT-2026-0008',
                'customer_name' => 'Rizky Ramadhan',
                'customer_phone' => '0813-5566-7788',
                'service_code' => 'CKS-EXP',
                'quantity' => 3,
                'status' => OrderStatus::Cancelled,
                'payment_status' => PaymentStatus::Unpaid,
                'notes' => 'Pelanggan membatalkan pesanan.',
                'hours_ago' => 100,
            ],
            [
                'order_number' => 'LT-2026-0009',
                'customer_name' => 'Nur Aisyah',
                'customer_phone' => '0822-9988-7766',
                'service_code' => 'STR-KG',
                'quantity' => 6,
                'status' => OrderStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 120,
            ],
            [
                'order_number' => 'LT-2026-0010',
                'customer_name' => 'Fajar Nugroho',
                'customer_phone' => '0851-2233-4455',
                'service_code' => 'CKL-REG',
                'quantity' => 4.5,
                'status' => OrderStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 150,
            ],
            [
                'order_number' => 'LT-2026-0011',
                'customer_name' => 'Intan Permata',
                'customer_phone' => '0812-1010-2020',
                'service_code' => 'BED-COV',
                'quantity' => 1,
                'status' => OrderStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'notes' => 'Bed cover ukuran king.',
                'hours_ago' => 180,
            ],
            [
                'order_number' => 'LT-2026-0012',
                'customer_name' => 'Hendra Wijaya',
                'customer_phone' => '0817-3030-4040',
                'service_code' => 'CKS-REG',
                'quantity' => 8,
                'status' => OrderStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 210,
            ],
            [
                'order_number' => 'LT-2026-0013',
                'customer_name' => 'Putri Maharani',
                'customer_phone' => '0813-9090-8080',
                'service_code' => 'JAS-DRY',
                'quantity' => 2,
                'status' => OrderStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 240,
            ],
            [
                'order_number' => 'LT-2026-0014',
                'customer_name' => 'Agus Setiawan',
                'customer_phone' => '0821-7070-6060',
                'service_code' => 'CKS-REG',
                'quantity' => 3,
                'status' => OrderStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 270,
            ],
            [
                'order_number' => 'LT-2026-0015',
                'customer_name' => 'Lina Marlina',
                'customer_phone' => '0857-5050-6060',
                'service_code' => 'STR-KG',
                'quantity' => 2,
                'status' => OrderStatus::Completed,
                'payment_status' => PaymentStatus::Paid,
                'notes' => null,
                'hours_ago' => 300,
            ],
        ];

        foreach ($orders as $order) {
            $service = $services->get($order['service_code']);

            if ($service === null) {
                continue;
            }

            $customer = Customer::query()->firstOrCreate(
                ['phone' => $order['customer_phone']],
                ['name' => $order['customer_name']],
            );

            $receivedAt = now()->subHours($order['hours_ago'])->startOfHour();
            $estimatedCompletedAt = $receivedAt->copy()->addHours($service->estimated_hours);
            $subtotal = (int) round($service->price * $order['quantity']);
            $paidAmount = $order['payment_status'] === PaymentStatus::Paid ? $subtotal : 0;

            $laundryOrder = Order::query()->updateOrCreate(
                ['order_number' => $order['order_number']],
                [
                    'customer_id' => $customer->id,
                    'subtotal' => $subtotal,
                    'discount_type' => null,
                    'discount_value' => 0,
                    'discount_amount' => 0,
                    'delivery_fee' => 0,
                    'total_price' => $subtotal,
                    'paid_amount' => $paidAmount,
                    'status' => $order['status'],
                    'payment_status' => $order['payment_status'],
                    'notes' => $order['notes'],
                    'received_at' => $receivedAt,
                    'estimated_completed_at' => $estimatedCompletedAt,
                    'completed_at' => $order['status'] === OrderStatus::Completed
                        ? $estimatedCompletedAt
                        : null,
                ],
            );

            $laundryOrder->items()->delete();
            $laundryOrder->items()->create([
                'service_id' => $service->id,
                'service_name' => $service->name,
                'unit' => $service->unit->value,
                'quantity' => $order['quantity'],
                'unit_price' => $service->price,
                'subtotal' => $subtotal,
            ]);
        }
    }
}
