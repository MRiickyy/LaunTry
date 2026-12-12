<?php

namespace Database\Seeders;

use App\Enums\ServiceCategory;
use App\Enums\ServiceUnit;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Seed default laundry services and prices idempotently.
     */
    public function run(): void
    {
        $services = [
            [
                'code' => 'CKS-REG',
                'name' => 'Cuci Kering Setrika Reguler',
                'category' => ServiceCategory::Kiloan,
                'unit' => ServiceUnit::Kg,
                'price' => 7000,
                'estimated_hours' => 48,
                'min_quantity' => 2,
                'description' => 'Cuci bersih, pengeringan mesin, setrika uap, dan lipat rapi.',
                'is_active' => true,
            ],
            [
                'code' => 'CKS-EXP',
                'name' => 'Cuci Kering Setrika Ekspres',
                'category' => ServiceCategory::Kiloan,
                'unit' => ServiceUnit::Kg,
                'price' => 12000,
                'estimated_hours' => 12,
                'min_quantity' => 2,
                'description' => 'Layanan kilat selesai di hari yang sama.',
                'is_active' => true,
            ],
            [
                'code' => 'CKL-REG',
                'name' => 'Cuci Kering Lipat Reguler',
                'category' => ServiceCategory::Kiloan,
                'unit' => ServiceUnit::Kg,
                'price' => 5500,
                'estimated_hours' => 48,
                'min_quantity' => 2,
                'description' => 'Cuci dan pengeringan tanpa setrika, pakaian dilipat rapi.',
                'is_active' => true,
            ],
            [
                'code' => 'STR-KG',
                'name' => 'Setrika Uap Kiloan',
                'category' => ServiceCategory::Setrika,
                'unit' => ServiceUnit::Kg,
                'price' => 4500,
                'estimated_hours' => 24,
                'min_quantity' => 2,
                'description' => 'Setrika uap plus pewangi pakaian.',
                'is_active' => true,
            ],
            [
                'code' => 'BED-COV',
                'name' => 'Cuci Bed Cover Besar',
                'category' => ServiceCategory::Satuan,
                'unit' => ServiceUnit::Pcs,
                'price' => 35000,
                'estimated_hours' => 72,
                'min_quantity' => 1,
                'description' => 'Pencucian khusus bed cover ukuran queen atau king.',
                'is_active' => true,
            ],
            [
                'code' => 'JAS-DRY',
                'name' => 'Perawatan Jas dan Kebaya',
                'category' => ServiceCategory::Khusus,
                'unit' => ServiceUnit::Set,
                'price' => 45000,
                'estimated_hours' => 72,
                'min_quantity' => 1,
                'description' => 'Pencucian lembut untuk bahan sensitif dan pakaian formal.',
                'is_active' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['code' => $service['code']],
                $service,
            );
        }
    }
}
