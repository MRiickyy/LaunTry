<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the default admin account for local and test environments only.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('AdminSeeder dilewati di produksi. Buat akun admin dengan kredensial aman.');

            return;
        }

        User::query()->updateOrCreate(
            ['email' => 'admin@launtry.test'],
            [
                'name' => 'Admin LaunTry',
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
        );
    }
}
