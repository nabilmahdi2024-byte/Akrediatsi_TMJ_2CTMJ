<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $criteria = [
        [
            'order_number' => 1,
            'name'         => 'Budaya Mutu',
            'description'  => 'Sistem penjaminan mutu internal (SPMI), siklus PPEPP, dan audit mutu.',
            'color_hex'    => '#639922',
            'icon'         => 'ti-medal',
        ],
        [
            'order_number' => 2,
            'name'         => 'Relevansi Pendidikan',
            'description'  => 'Kurikulum OBE, CPL, RPS, tracer study, dan survei pengguna lulusan.',
            'color_hex'    => '#378ADD',
            'icon'         => 'ti-school',
        ],
        [
            'order_number' => 3,
            'name'         => 'Relevansi Penelitian',
            'description'  => 'Riset dosen, publikasi SINTA/Scopus, HKI, dan keterlibatan mahasiswa.',
            'color_hex'    => '#7F77DD',
            'icon'         => 'ti-microscope',
        ],
        [
            'order_number' => 4,
            'name'         => 'Relevansi PkM',
            'description'  => 'Pengabdian masyarakat, mitra, luaran, dan survei kepuasan.',
            'color_hex'    => '#BA7517',
            'icon'         => 'ti-building-community',
        ],
        [
            'order_number' => 5,
            'name'         => 'Akuntabilitas',
            'description'  => 'Tata kelola, keuangan, manajemen risiko, dan kepatuhan PDDIKTI.',
            'color_hex'    => '#D85A30',
            'icon'         => 'ti-shield-check',
        ],
        [
            'order_number' => 6,
            'name'         => 'Visi dan Misi Prodi dan UPPS',
            'description'  => 'Visi dan misi prodi serta peran UPPS dalam program studi.',
            'color_hex'    => '#1D9E75',
            'icon'         => 'ti-star',
        ],
    ];
foreach ($criteria as $criterion) {
        \App\Models\Criterion::create($criterion);
    }
    
}
}
