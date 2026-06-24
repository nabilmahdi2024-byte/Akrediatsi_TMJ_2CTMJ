<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Criterion;
use App\Models\DocumentItem;

class PpeppMasterSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $map = [
            1 => [ // C1 - Budaya Mutu
                'penetapan' => [
                    'Kebijakan Tata Kelola',
                    'Standar Tata Kelola',
                    'SOP Administrasi Akademik',
                    'SOP Keuangan',
                    'SOP SDM',
                    'Indikator Kinerja Tata Kelola',
                ],
                'pelaksanaan' => [
                    'Pelaksanaan Administrasi Akademik',
                    'Pelaksanaan Administrasi Keuangan',
                    'Pelaksanaan Administrasi SDM',
                    'Pelaksanaan SOP',
                    'Pelaksanaan Tata Kelola',
                ],
                'evaluasi' => [
                    'Evaluasi Kinerja Tata Kelola',
                    'Evaluasi Administrasi Akademik',
                    'Evaluasi Administrasi Keuangan',
                    'Evaluasi Administrasi SDM',
                    'Survei Kepuasan Stakeholder',
                    'Analisis Akar Masalah',
                ],
                'pengendalian' => [
                    'Tindak Lanjut Hasil Evaluasi',
                    'Revisi SOP',
                    'Revisi Standar',
                    'Penetapan Rekomendasi',
                ],
                'peningkatan' => [
                    'Optimalisasi Tata Kelola',
                    'Digitalisasi Layanan',
                    'Penguatan Organisasi',
                    'Peningkatan Standar',
                ],
            ],
            2 => [ // C2 - Relevansi Pendidikan
                'penetapan' => [
                    'Standar Sarana dan Prasarana Pendidikan',
                    'Standar DTPR',
                    'Standar Pembiayaan Pendidikan',
                    'Standar Penerimaan Mahasiswa Baru',
                    'Standar Kurikulum OBE',
                    'Standar Proses Pembelajaran',
                    'Standar Penilaian Pembelajaran',
                    'Standar Kompetensi Lulusan',
                ],
                'pelaksanaan' => [
                    'Pengelolaan Sarana dan Prasarana',
                    'Penugasan DTPR',
                    'Pelaksanaan Pembiayaan Pendidikan',
                    'Penerimaan Mahasiswa Baru',
                    'Implementasi Kurikulum OBE',
                    'Pelaksanaan Pembelajaran',
                    'MBKM',
                    'Micro Credential',
                    'RPL',
                    'Praktikum',
                    'Sertifikasi Mahasiswa',
                ],
                'evaluasi' => [
                    'Evaluasi Sarana dan Prasarana',
                    'Evaluasi DTPR',
                    'Evaluasi Pembiayaan',
                    'Evaluasi PMB',
                    'Evaluasi CPL dan CPMK',
                    'Evaluasi Pembelajaran',
                    'Evaluasi Kompetensi Lulusan',
                    'Tracer Study',
                    'Kepuasan Mahasiswa',
                ],
                'pengendalian' => [
                    'Perbaikan Kurikulum',
                    'Perbaikan PMB',
                    'Perbaikan Pembelajaran',
                    'Perbaikan Sarana dan Prasarana',
                    'Tindak Lanjut Tracer Study',
                ],
                'peningkatan' => [
                    'Pengembangan Kurikulum',
                    'Pengembangan Laboratorium',
                    'Pengembangan Kompetensi Dosen',
                    'Peningkatan Prestasi Mahasiswa',
                    'Peningkatan Rekognisi Lulusan',
                ],
            ],
            3 => [ // C3 - Relevansi Penelitian
                'penetapan' => [
                    'Standar Sarana dan Prasarana Penelitian',
                    'Standar Pembiayaan Penelitian',
                    'Roadmap Penelitian',
                    'Standar Penelitian Dosen',
                    'Standar Penelitian Mahasiswa',
                    'Standar Kerjasama Penelitian',
                    'Standar Publikasi',
                    'Standar HKI',
                    'Standar Hibah',
                ],
                'pelaksanaan' => [
                    'Implementasi Roadmap Penelitian',
                    'Penelitian Dosen',
                    'Penelitian Mahasiswa',
                    'Kerjasama Penelitian',
                    'Perolehan Hibah',
                    'Publikasi Ilmiah',
                    'Perolehan HKI',
                ],
                'evaluasi' => [
                    'Evaluasi Roadmap Penelitian',
                    'Evaluasi Pendanaan',
                    'Evaluasi Hibah',
                    'Evaluasi Publikasi',
                    'Evaluasi HKI',
                    'Evaluasi Kerjasama',
                    'Evaluasi Kinerja Penelitian',
                ],
                'pengendalian' => [
                    'Tindak Lanjut Hasil Evaluasi',
                    'Revisi Roadmap',
                    'Perbaikan Pendanaan',
                    'Perbaikan Kinerja Publikasi',
                ],
                'peningkatan' => [
                    'Peningkatan Publikasi Nasional',
                    'Peningkatan Publikasi Internasional',
                    'Peningkatan HKI',
                    'Peningkatan Hibah',
                    'Peningkatan Kerjasama Penelitian',
                ],
            ],
            4 => [ // C4 - Relevansi Pengabdian kepada Masyarakat
                'penetapan' => [
                    'Standar Sarana dan Prasarana PkM',
                    'Standar Pembiayaan PkM',
                    'Roadmap PkM',
                    'Standar Layanan Kepakaran',
                    'Standar Kerjasama PkM',
                    'Standar Diseminasi',
                    'Standar HKI PkM',
                    'Standar Hibah PkM',
                ],
                'pelaksanaan' => [
                    'Implementasi Roadmap PkM',
                    'Pelaksanaan PkM',
                    'Pelibatan Mahasiswa',
                    'Kerjasama PkM',
                    'Diseminasi Hasil PkM',
                    'Perolehan Hibah PkM',
                    'Perolehan HKI PkM',
                ],
                'evaluasi' => [
                    'Evaluasi Roadmap PkM',
                    'Evaluasi Dampak PkM',
                    'Evaluasi Hibah PkM',
                    'Evaluasi HKI PkM',
                    'Evaluasi Kerjasama PkM',
                    'Evaluasi Kepuasan Mitra',
                ],
                'pengendalian' => [
                    'Tindak Lanjut Evaluasi PkM',
                    'Revisi Roadmap PkM',
                    'Perbaikan Program PkM',
                ],
                'peningkatan' => [
                    'Peningkatan Dampak PkM',
                    'Peningkatan Kerjasama',
                    'Peningkatan Hibah',
                    'Peningkatan HKI',
                    'Peningkatan Keberlanjutan Program',
                ],
            ],
            5 => [ // C5 - Akuntabilitas
                'penetapan' => [
                    'Standar Transparansi',
                    'Standar Efisiensi',
                    'Standar Efektivitas',
                    'Standar Kepatuhan',
                    'Standar Pelaporan',
                    'Standar Audit Internal',
                ],
                'pelaksanaan' => [
                    'Pelaporan Kinerja',
                    'Pelaporan Keuangan',
                    'Monitoring Kepatuhan',
                    'Audit Internal',
                    'Publikasi Informasi',
                ],
                'evaluasi' => [
                    'Evaluasi Transparansi',
                    'Evaluasi Efisiensi',
                    'Evaluasi Efektivitas',
                    'Evaluasi Kepatuhan',
                    'Evaluasi Audit',
                    'Kepuasan Stakeholder',
                ],
                'pengendalian' => [
                    'Tindak Lanjut Audit',
                    'Tindak Lanjut Evaluasi',
                    'Perbaikan Tata Kelola',
                ],
                'peningkatan' => [
                    'Penguatan Akuntabilitas',
                    'Penguatan Transparansi',
                    'Digitalisasi Pelaporan',
                    'Optimalisasi Sistem Monitoring',
                ],
            ],
            6 => [ // C6 - Visi dan Misi Prodi dan UPPS
                'penetapan' => [
                    'Visi Keilmuan',
                    'Keunggulan Program Studi',
                    'Strategi Diferensiasi',
                    'Target Rekognisi',
                    'Target Kerjasama Strategis',
                ],
                'pelaksanaan' => [
                    'Implementasi Visi Keilmuan',
                    'Program Unggulan',
                    'Inovasi Program Studi',
                    'Kerjasama Strategis',
                    'Rekognisi Nasional',
                    'Rekognisi Internasional',
                ],
                'evaluasi' => [
                    'Evaluasi Ketercapaian Visi',
                    'Evaluasi Program Unggulan',
                    'Evaluasi Inovasi',
                    'Evaluasi Kerjasama',
                    'Evaluasi Rekognisi',
                ],
                'pengendalian' => [
                    'Tindak Lanjut Evaluasi',
                    'Perbaikan Strategi Diferensiasi',
                    'Revisi Target',
                ],
                'peningkatan' => [
                    'Penguatan Keunggulan Program Studi',
                    'Penguatan Inovasi',
                    'Peningkatan Rekognisi Nasional',
                    'Peningkatan Rekognisi Internasional',
                    'Pengembangan Kerjasama Global',
                ],
            ],
        ];

        $criteria = Criterion::pluck('id', 'order_number')->toArray();

        foreach ($map as $order => $sections) {
            if (!isset($criteria[$order])) continue;

            $criterionId = $criteria[$order];
            $sort = 1;

            foreach ($sections as $category => $items) {
                foreach ($items as $name) {
                    DocumentItem::firstOrCreate([
                        'criterion_id' => $criterionId,
                        'name' => $name,
                    ], [
                        'description' => '',
                        'category' => 'input',
                        'ppepp_section' => $category,
                        'is_required' => false,
                        'sort_order' => $sort,
                    ]);

                    $sort++;
                }
            }
        }
    }
}
