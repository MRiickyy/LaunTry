<?php

use App\Enums\PaymentStatus;
use App\Enums\UserRole;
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
        Schema::table('orders', function (Blueprint $table): void {
            $table->foreignId('customer_id')->nullable()->after('id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('subtotal')->default(0)->after('order_number');
            $table->string('discount_type', 20)->nullable()->after('subtotal');
            $table->unsignedBigInteger('discount_value')->default(0)->after('discount_type');
            $table->unsignedBigInteger('discount_amount')->default(0)->after('discount_value');
            $table->unsignedBigInteger('delivery_fee')->default(0)->after('discount_amount');
            $table->unsignedBigInteger('paid_amount')->default(0)->after('total_price');
            $table->foreignId('created_by')->nullable()->after('paid_amount')->constrained('users')->nullOnDelete();
        });

        $this->backfillCustomers();
        $this->backfillAmounts();

        Schema::table('orders', function (Blueprint $table): void {
            $table->unsignedBigInteger('customer_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('customer_id');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn([
                'subtotal',
                'discount_type',
                'discount_value',
                'discount_amount',
                'delivery_fee',
                'paid_amount',
            ]);
        });
    }

    /**
     * Create customer records from the legacy order columns.
     */
    private function backfillCustomers(): void
    {
        $groups = DB::table('orders')
            ->select('customer_name', 'customer_phone')
            ->distinct()
            ->orderBy('customer_name')
            ->get();

        foreach ($groups as $group) {
            $customerId = DB::table('customers')->insertGetId([
                'name' => $group->customer_name,
                'phone' => $group->customer_phone,
                'address' => null,
                'notes' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $query = DB::table('orders')
                ->whereNull('customer_id')
                ->where('customer_name', $group->customer_name);

            if ($group->customer_phone === null) {
                $query->whereNull('customer_phone');
            } else {
                $query->where('customer_phone', $group->customer_phone);
            }

            $query->update(['customer_id' => $customerId]);
        }
    }

    /**
     * Fill the new pricing columns from the legacy order values.
     */
    private function backfillAmounts(): void
    {
        DB::table('orders')->update(['subtotal' => DB::raw('total_price')]);

        DB::table('orders')
            ->where('payment_status', PaymentStatus::Paid->value)
            ->update(['paid_amount' => DB::raw('total_price')]);

        $adminId = DB::table('users')
            ->where('role', UserRole::Admin->value)
            ->orderBy('id')
            ->value('id');

        if ($adminId !== null) {
            DB::table('orders')->update(['created_by' => $adminId]);
        }
    }
};
