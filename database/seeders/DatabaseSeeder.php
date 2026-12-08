<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun admin untuk praktikum (password di-hash otomatis oleh model User).
        User::updateOrCreate(
            ['email' => 'admin@merch.test'],
            ['name' => 'Admin Merch', 'password' => 'password', 'is_admin' => true],
        );

        // Akun staf untuk praktikum pembatasan middleware admin.
        User::updateOrCreate(
            ['email' => 'staf@merch.test'],
            ['name' => 'Staf Merch', 'password' => 'password', 'is_admin' => false],
        );

        $this->call(ProductSeeder::class);
    }
}
