<?php

use App\Enums\ServiceCategory;
use App\Enums\ServiceUnit;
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
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 120);
            $table->string('category', 50)->default(ServiceCategory::Kiloan->value)->index();
            $table->string('unit', 20)->default(ServiceUnit::Kg->value);
            $table->unsignedBigInteger('price');
            $table->unsignedSmallInteger('estimated_hours')->default(24);
            $table->decimal('min_quantity', 8, 2)->default(1);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
