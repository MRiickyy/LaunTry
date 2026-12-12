<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_number', 30)->unique();
            $table->string('customer_name', 100);
            $table->string('customer_phone', 20)->nullable();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 8, 2);
            $table->unsignedBigInteger('unit_price');
            $table->unsignedBigInteger('total_price');
            $table->string('status', 20)->default(OrderStatus::Received->value)->index();
            $table->string('payment_status', 20)->default(PaymentStatus::Unpaid->value)->index();
            $table->text('notes')->nullable();
            $table->timestamp('received_at')->index();
            $table->timestamp('estimated_completed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
