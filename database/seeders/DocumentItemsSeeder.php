<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentItemsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    // ambil semua kriteria berdasarkan order_number
    $criteria = \App\Models\Criterion::pluck('id', 'order_number');

    $items = [
        // ── Kriteria 1: Budaya Mutu ──────────────────────────────
        [
            'criterion_id' => $criteria[1],
            'name'         => 'Kebijakan & Manual SPMI',
            'description'  => 'Dokumen arah mutu dan panduan teknis siklus mutu institusi.',
            'category'     => 'input',
            'sort_order'   => 1,
        ],
        [
            'criterion_id' => $criteria[1],
            'name'         => 'Dokumen Standar SPMI',
            'description'  => 'Target mutu akademik dan non-akademik di atas SN-Dikti.',
            'category'     => 'input',
            'sort_order'   => 2,
        ],
        [
            'criterion_id' => $criteria[1],
            'name'         => 'Formulir SPMI',
            'description'  => 'Instrumen dan format isian pelaksanaan siklus mutu.',
            'category'     => 'process',
            'sort_order'   => 3,
        ],
        [
            'criterion_id' => $criteria[1],
            'name'         => 'Laporan Audit Mutu Internal (AMI)',
            'description'  => 'Bukti pelaksanaan audit tahunan dan SK tim auditor.',
            'category'     => 'process',
            'sort_order'   => 4,
        ],
        [
            'criterion_id' => $criteria[1],
            'name'         => 'Risalah Rapat Tinjauan Manajemen',
            'description'  => 'Notulen RTM dan rencana tindak lanjut temuan audit.',
            'category'     => 'output',
            'sort_order'   => 5,
        ],
        [
            'criterion_id' => $criteria[1],
            'name'         => 'Bukti Peningkatan Standar',
            'description'  => 'Dokumen resmi kenaikan target standar mutu.',
            'category'     => 'outcome',
            'sort_order'   => 6,
        ],

        // ── Kriteria 2: Relevansi Pendidikan ─────────────────────
        [
            'criterion_id' => $criteria[2],
            'name'         => 'Dokumen Kurikulum OBE',
            'description'  => 'Kurikulum berbasis luaran dengan Profil Lulusan dan CPL.',
            'category'     => 'input',
            'sort_order'   => 1,
        ],
        [
            'criterion_id' => $criteria[2],
            'name'         => 'Matriks Pemetaan CPL',
            'description'  => 'Keselarasan CPL, bahan kajian, dan mata kuliah.',
            'category'     => 'input',
            'sort_order'   => 2,
        ],
        [
            'criterion_id' => $criteria[2],
            'name'         => 'Rencana Pembelajaran Semester (RPS)',
            'description'  => 'RPS dengan metode Case Method atau Team-Based Project.',
            'category'     => 'process',
            'sort_order'   => 3,
        ],
        [
            'criterion_id' => $criteria[2],
            'name'         => 'Portofolio Evaluasi Hasil Belajar',
            'description'  => 'Rubrik penilaian, contoh ujian, dan tugas mahasiswa.',
            'category'     => 'process',
            'sort_order'   => 4,
        ],
        [
            'criterion_id' => $criteria[2],
            'name'         => 'Laporan Tracer Study',
            'description'  => 'Hasil pelacakan masa tunggu, bidang kerja, dan gaji alumni.',
            'category'     => 'outcome',
            'sort_order'   => 5,
        ],
        [
            'criterion_id' => $criteria[2],
            'name'         => 'Laporan Survei Pengguna Lulusan',
            'description'  => 'Penilaian perusahaan atas performa dan etika alumni.',
            'category'     => 'outcome',
            'sort_order'   => 6,
        ],
        // ── Kriteria 3: Relevansi Penelitian ─────────────────────
        [
            'criterion_id' => $criteria[3],
            'name'         => 'Peta Jalan (Roadmap) Penelitian',
            'description'  => 'Dokumen resmi arah pengembangan riset dosen dan mahasiswa di program studi.',
            'category'     => 'input',
            'sort_order'   => 1,
        ],
        [
            'criterion_id' => $criteria[3],
            'name'         => 'Tabel LKPS Penelitian Dosen',
            'description'  => 'Data kuantitatif judul riset, nama dosen, tahun, dan sumber pendanaan (internal/nasional/internasional).',
            'category'     => 'input',
            'sort_order'   => 2,
        ],
        [
            'criterion_id' => $criteria[3],
            'name'         => 'Tabel & Bukti Keterlibatan Mahasiswa',
            'description'  => 'Daftar judul tugas akhir mahasiswa yang menjadi bagian dari proyek riset dosen tetap.',
            'category'     => 'process',
            'sort_order'   => 3,
        ],
        [
            'criterion_id' => $criteria[3],
            'name'         => 'Bukti Publikasi Ilmiah',
            'description'  => 'Pindaian artikel ilmiah utuh yang terbit di jurnal nasional terakreditasi atau jurnal internasional bereputasi.',
            'category'     => 'process',
            'sort_order'   => 4,
        ],
        [
            'criterion_id' => $criteria[3],
            'name'         => 'Sertifikat HKI & Paten',
            'description'  => 'Bukti legal hak cipta, paten, atau desain industri hasil riset dari DJKI Kemenkumham.',
            'category'     => 'outcome',
            'sort_order'   => 5,
        ],
        [
            'criterion_id' => $criteria[3],
            'name'         => 'Bukti Integrasi Riset dalam Kuliah',
            'description'  => 'Dokumen RPS atau modul ajar yang membuktikan hasil riset dosen dimasukkan ke dalam materi perkuliahan.',
            'category'     => 'outcome',
            'sort_order'   => 6,
        ],

        // ── Kriteria 4: Relevansi Pengabdian kepada Masyarakat (PkM) ──
        [
            'criterion_id' => $criteria[4],
            'name'         => 'Peta Jalan (Roadmap) PkM',
            'description'  => 'Dokumen resmi mengenai arah dan fokus kegiatan pengabdian masyarakat prodi.',
            'category'     => 'input',
            'sort_order'   => 1,
        ],
        [
            'criterion_id' => $criteria[4],
            'name'         => 'Tabel LKPS PkM Dosen',
            'description'  => 'Data kuantitatif judul kegiatan PkM, nama dosen, lokasi mitra, dan sumber pendanaan.',
            'category'     => 'input',
            'sort_order'   => 2,
        ],
        [
            'criterion_id' => $criteria[4],
            'name'         => 'Surat Tugas & Laporan Akhir PkM',
            'description'  => 'Bukti legalitas penugasan dosen-mahasiswa serta laporan pertanggungjawaban kegiatan.',
            'category'     => 'process',
            'sort_order'   => 3,
        ],
        [
            'criterion_id' => $criteria[4],
            'name'         => 'Naskah Kerja Sama Mitra (MoA/IA)',
            'description'  => 'Perjanjian kerja sama dengan desa binaan, sekolah, UMKM, atau instansi mitra PkM.',
            'category'     => 'process',
            'sort_order'   => 4,
        ],
        [
            'criterion_id' => $criteria[4],
            'name'         => 'Laporan Survei Kepuasan Mitra',
            'description'  => 'Hasil kuesioner yang mengukur tingkat kebermanfaatan kegiatan PkM bagi masyarakat sasaran.',
            'category'     => 'outcome',
            'sort_order'   => 5,
        ],
        [
            'criterion_id' => $criteria[4],
            'name'         => 'Bukti Luaran PkM',
            'description'  => 'Artikel jurnal PkM, berita publikasi di media massa, atau produk teknologi tepat guna yang diserahkan ke mitra.',
            'category'     => 'outcome',
            'sort_order'   => 6,
        ],

        // ── Kriteria 5: Akuntabilitas ─────────────────────────────
        [
            'criterion_id' => $criteria[5],
            'name'         => 'Statuta & Struktur Organisasi (OTK)',
            'description'  => 'Dokumen hukum tata kerja organisasi dan uraian tugas pengelola prodi.',
            'category'     => 'input',
            'sort_order'   => 1,
        ],
        [
            'criterion_id' => $criteria[5],
            'name'         => 'Laporan Keuangan Terpindai (Audit)',
            'description'  => 'Hasil audit keuangan tahunan dari BPI kampus atau Kantor Akuntan Publik.',
            'category'     => 'input',
            'sort_order'   => 2,
        ],
        [
            'criterion_id' => $criteria[5],
            'name'         => 'Dokumen Manajemen Risiko (Risk Register)',
            'description'  => 'Daftar potensi risiko pengelolaan prodi beserta rencana mitigasinya.',
            'category'     => 'process',
            'sort_order'   => 3,
        ],
        [
            'criterion_id' => $criteria[5],
            'name'         => 'Bukti Validitas PDDIKTI',
            'description'  => 'Tangkapan layar tingkat kepatuhan dan validasi pelaporan data prodi di PDDIKTI.',
            'category'     => 'process',
            'sort_order'   => 4,
        ],
        [
            'criterion_id' => $criteria[5],
            'name'         => 'Buku Kode Etik & Bukti Penegakan',
            'description'  => 'Dokumen aturan perilaku sivitas akademika beserta rekam jejak penyelesaian pelanggaran.',
            'category'     => 'outcome',
            'sort_order'   => 5,
        ],
        [
            'criterion_id' => $criteria[5],
            'name'         => 'Laporan Survei Kepuasan Tata Pamong',
            'description'  => 'Analisis hasil kuesioner dosen dan staf mengenai transparansi, keadilan, dan kepemimpinan prodi.',
            'category'     => 'outcome',
            'sort_order'   => 6,
        ],

        // ── Kriteria 6: Visi dan Misi Prodi dan UPPS ─────────────────────────
        [
            'criterion_id' => $criteria[6],
            'name'         => 'Dokumen Penyelarasan Misi (Alignment Misi)',
            'description'  => 'Dokumen analisis yang membuktikan visi-misi prodi searah dengan fokus universitas.',
            'category'     => 'input',
            'sort_order'   => 1,
        ],
        [
            'criterion_id' => $criteria[6],
            'name'         => 'Naskah Akademik Keunggulan Lokal/Spesifik',
            'description'  => 'Dokumen yang menjelaskan posisi keunikan rumpun ilmu atau kompetensi khas prodi.',
            'category'     => 'input',
            'sort_order'   => 2,
        ],
        [
            'criterion_id' => $criteria[6],
            'name'         => 'Kurikulum Berbasis Kekhasan',
            'description'  => 'Mata kuliah pilihan atau wajib beserta RPS yang mencerminkan keunikan misi.',
            'category'     => 'process',
            'sort_order'   => 3,
        ],
        [
            'criterion_id' => $criteria[6],
            'name'         => 'Portofolio Produk/Karya Unggulan',
            'description'  => 'Bukti fisik, paten, atau publikasi yang menjadi ikon keunggulan kompetitif prodi.',
            'category'     => 'outcome',
            'sort_order'   => 4,
        ],
        [
            'criterion_id' => $criteria[6],
            'name'         => 'Sertifikat Rekognisi/Penghargaan Eksternal',
            'description'  => 'Piagam atau penghargaan dari asosiasi profesi atau lembaga internasional.',
            'category'     => 'outcome',
            'sort_order'   => 5,
        ],
    ];

    foreach ($items as $item) {
        \App\Models\DocumentItem::create($item);
    }
}
}
