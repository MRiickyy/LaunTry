<?php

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
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('service_id');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn([
                'customer_name',
                'customer_phone',
                'quantity',
                'unit_price',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->string('customer_name', 100)->nullable()->after('order_number');
            $table->string('customer_phone', 20)->nullable()->after('customer_name');
            $table->foreignId('service_id')->nullable()->after('customer_phone')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 8, 2)->nullable()->after('service_id');
            $table->unsignedBigInteger('unit_price')->nullable()->after('quantity');
        });
    }
};
