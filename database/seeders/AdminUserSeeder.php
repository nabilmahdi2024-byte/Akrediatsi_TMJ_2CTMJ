<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $coordinatorRole = \App\Models\Role::where('name', 'coordinator')->first();

    \App\Models\User::create([
        'name'     => 'Admin Koordinator',
        'email'    => 'admin@accredittrack.test',
        // Hash::make() mengenkripsi password — JANGAN simpan plain text
        'password' => \Illuminate\Support\Facades\Hash::make('password123'),
        'role_id'  => $coordinatorRole->id,
        'prodi'    => 'Teknik Informatika',
    ]);
}
}
