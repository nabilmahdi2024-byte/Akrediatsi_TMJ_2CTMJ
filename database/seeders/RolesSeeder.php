<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $roles = [
        [
            'name'         => 'coordinator',
            'display_name' => 'Koordinator Prodi',
            'permissions'  => json_encode(['upload', 'review', 'manage_users', 'export']),
        ],
        [
            'name'         => 'assessor',
            'display_name' => 'Lead Assessor / QA',
            'permissions'  => json_encode(['review', 'give_feedback', 'export']),
        ],
        [
            'name'         => 'staff',
            'display_name' => 'Staf Akademik',
            'permissions'  => json_encode(['upload', 'view']),
        ],
    ];

    foreach ($roles as $role) {
        \App\Models\Role::create($role);
    }
}
}
