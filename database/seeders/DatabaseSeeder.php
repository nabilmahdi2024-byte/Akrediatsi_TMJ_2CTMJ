<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // URUTAN INI PENTING — jangan dibalik!
        // Roles harus ada sebelum Users bisa dibuat
        $this->call([
            RolesSeeder::class,
            AdminUserSeeder::class,
            CriteriaSeeder::class,
            PpeppMasterSeeder::class,
            DocumentItemsSeeder::class,
        ]);
    }
}
