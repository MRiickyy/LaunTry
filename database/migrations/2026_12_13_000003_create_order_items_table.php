<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->string('service_name', 120);
            $table->string('unit', 20);
            $table->decimal('quantity', 8, 2);
            $table->unsignedBigInteger('unit_price');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });

        $this->backfillOrderItems();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }

    /**
     * Create order items from the legacy single-service order columns.
     */
    private function backfillOrderItems(): void
    {
        $services = DB::table('services')
            ->select('id', 'name', 'unit')
            ->get()
            ->keyBy('id');

        DB::table('orders')
            ->select('id', 'service_id', 'quantity', 'unit_price')
            ->orderBy('id')
            ->chunkById(200, function ($orders) use ($services): void {
                $rows = [];

                foreach ($orders as $order) {
                    $service = $services->get($order->service_id);

                    $rows[] = [
                        'order_id' => $order->id,
                        'service_id' => $order->service_id,
                        'service_name' => $service->name ?? "Layanan #{$order->service_id}",
                        'unit' => $service->unit ?? 'pcs',
                        'quantity' => $order->quantity,
                        'unit_price' => $order->unit_price,
                        'subtotal' => (int) round($order->unit_price * $order->quantity),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if ($rows !== []) {
                    DB::table('order_items')->insert($rows);
                }
            });
    }
};
