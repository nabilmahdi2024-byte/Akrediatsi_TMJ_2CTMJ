<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;

class LkpsEntry extends Model
{
    protected $fillable = [
        'section_slug',
        'section_title',
        'entry_title',
        'data',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
    ];

    protected $casts = [
        'data' => 'array',
        'file_size' => 'integer',
    ];

    public static function sectionConfig(): array
    {
        return [
            'halaman-muka' => [
                'title' => 'Halaman Muka',
                'description' => 'Logo, nama perguruan tinggi, nama program studi, kota, dan tahun.',
                'fields' => [
                    'university_name' => ['label' => 'Nama Perguruan Tinggi', 'type' => 'text'],
                    'program_name' => ['label' => 'Nama Program Studi', 'type' => 'text'],
                    'city' => ['label' => 'Kota', 'type' => 'text'],
                    'year' => ['label' => 'Tahun', 'type' => 'number'],
                    'logo' => ['label' => 'Logo Perguruan Tinggi', 'type' => 'file'],
                ],
                'single' => true,
            ],
            'identitas-pengusul' => [
                'title' => 'Identitas Pengusul',
                'description' => 'Informasi perguruan tinggi, UPPS, jenis program, alamat, kontak, dan surat resmi.',
                'fields' => [
                    'perguruan_tinggi' => ['label' => 'Perguruan Tinggi', 'type' => 'text'],
                    'upps' => ['label' => 'UPPS', 'type' => 'text'],
                    'jenis_program' => ['label' => 'Jenis Program', 'type' => 'text'],
                    'nama_program_studi' => ['label' => 'Nama Program Studi', 'type' => 'text'],
                    'alamat' => ['label' => 'Alamat', 'type' => 'text'],
                    'nomor_telepon' => ['label' => 'Nomor Telepon', 'type' => 'text'],
                    'email' => ['label' => 'Email', 'type' => 'text'],
                    'website' => ['label' => 'Website', 'type' => 'text'],
                    'nomor_sk_pendirian_pt' => ['label' => 'Nomor SK Pendirian PT', 'type' => 'text'],
                    'tanggal_sk_pendirian_pt' => ['label' => 'Tanggal SK Pendirian PT', 'type' => 'date'],
                    'pejabat_penandatangan' => ['label' => 'Pejabat Penandatangan', 'type' => 'text'],
                    'nomor_sk_pembukaan_ps' => ['label' => 'Nomor SK Pembukaan PS', 'type' => 'text'],
                    'tanggal_sk_pembukaan_ps' => ['label' => 'Tanggal SK Pembukaan PS', 'type' => 'date'],
                    'tahun_pertama_menerima_mahasiswa' => ['label' => 'Tahun Pertama Menerima Mahasiswa', 'type' => 'number'],
                    'peringkat_akreditasi_terbaru' => ['label' => 'Peringkat Akreditasi Terbaru', 'type' => 'text'],
                    'nomor_sk_ban_pt' => ['label' => 'Nomor SK BAN-PT', 'type' => 'text'],
                    'bukti_file' => ['label' => 'Upload Bukti Dokumen', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'identitas-program-studi' => [
                'title' => 'Daftar Program Studi',
                'description' => 'Daftar program studi, status, nomor SK, tanggal kadaluarsa, jumlah mahasiswa, dan bukti.',
                'fields' => [
                    'jenis_program' => ['label' => 'Jenis Program', 'type' => 'text'],
                    'nama_program_studi' => ['label' => 'Nama Program Studi', 'type' => 'text'],
                    'status_peringkat' => ['label' => 'Status/Peringkat', 'type' => 'text'],
                    'nomor_sk' => ['label' => 'Nomor SK', 'type' => 'text'],
                    'tanggal_kadaluarsa' => ['label' => 'Tanggal Kadaluarsa', 'type' => 'date'],
                    'jumlah_mahasiswa' => ['label' => 'Jumlah Mahasiswa', 'type' => 'number'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'tim-penyusun' => [
                'title' => 'Identitas Tim Penyusun',
                'description' => 'Nama, NIDN, jabatan, tanggal pengisian, tanda tangan, dan bukti tanda tangan.',
                'fields' => [
                    'name' => ['label' => 'Nama', 'type' => 'text'],
                    'nidn' => ['label' => 'NIDN', 'type' => 'text'],
                    'jabatan' => ['label' => 'Jabatan', 'type' => 'text'],
                    'tanggal_pengisian' => ['label' => 'Tanggal Pengisian', 'type' => 'date'],
                    'tanda_tangan' => ['label' => 'Tanda Tangan', 'type' => 'text'],
                    'bukti_file' => ['label' => 'Upload Bukti Tanda Tangan', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'struktur-organisasi' => [
                'title' => 'Struktur Organisasi UPPS dan PS',
                'description' => 'Struktur organisasi, unit kerja, nama ketua, periode jabatan, pendidikan, jabatan fungsional, dan tupoksi.',
                'fields' => [
                    'unit_kerja' => ['label' => 'Unit Kerja', 'type' => 'text'],
                    'nama_ketua' => ['label' => 'Nama Ketua', 'type' => 'text'],
                    'periode_jabatan' => ['label' => 'Periode Jabatan', 'type' => 'text'],
                    'pendidikan_terakhir' => ['label' => 'Pendidikan Terakhir', 'type' => 'text'],
                    'jabatan_fungsional' => ['label' => 'Jabatan Fungsional', 'type' => 'text'],
                    'tugas_pokok_dan_fungsi' => ['label' => 'Tugas Pokok dan Fungsi', 'type' => 'textarea'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'sumber-pendanaan' => [
                'title' => 'Sumber Pendanaan',
                'description' => 'Sumber pendanaan TS-2, TS-1, TS, dan bukti pendukung.',
                'fields' => [
                    'ts_2' => ['label' => 'TS-2', 'type' => 'number'],
                    'ts_1' => ['label' => 'TS-1', 'type' => 'number'],
                    'ts' => ['label' => 'TS', 'type' => 'number'],
                    'link_bukti' => ['label' => 'Link Bukti', 'type' => 'text'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'penggunaan-dana' => [
                'title' => 'Penggunaan Dana',
                'description' => 'Realisasi penggunaan dana untuk pendidikan, penelitian, PKM, dan bukti.',
                'fields' => [
                    'pendidikan' => ['label' => 'Pendidikan', 'type' => 'number'],
                    'penelitian' => ['label' => 'Penelitian', 'type' => 'number'],
                    'pkm' => ['label' => 'PKM', 'type' => 'number'],
                    'ts_2' => ['label' => 'TS-2', 'type' => 'number'],
                    'ts_1' => ['label' => 'TS-1', 'type' => 'number'],
                    'ts' => ['label' => 'TS', 'type' => 'number'],
                    'link_bukti' => ['label' => 'Link Bukti', 'type' => 'text'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'ewmp-dtpr' => [
                'title' => 'EWMP DTPR',
                'description' => 'Data beban kerja dosen: pengajaran, penelitian, PKM, manajemen, dan total SKS.',
                'fields' => [
                    'nama_dosen' => ['label' => 'Nama Dosen', 'type' => 'text'],
                    'sks_pengajaran' => ['label' => 'SKS Pengajaran', 'type' => 'number'],
                    'sks_penelitian' => ['label' => 'SKS Penelitian', 'type' => 'number'],
                    'sks_pkm' => ['label' => 'SKS PKM', 'type' => 'number'],
                    'sks_manajemen' => ['label' => 'SKS Manajemen', 'type' => 'number'],
                    'total_sks' => ['label' => 'Total SKS', 'type' => 'number'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'kualifikasi-tendik' => [
                'title' => 'Kualifikasi Tendik',
                'description' => 'Jenis tendik, pendidikan terakhir, unit kerja, dan bukti sertifikasi.',
                'fields' => [
                    'jenis_tendik' => ['label' => 'Jenis Tendik', 'type' => 'text'],
                    'pendidikan_terakhir' => ['label' => 'Pendidikan Terakhir', 'type' => 'text'],
                    'unit_kerja' => ['label' => 'Unit Kerja', 'type' => 'text'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'spmi' => [
                'title' => 'SPMI',
                'description' => 'Unit SPMI, dokumen, jumlah auditor, sertifikasi, frekuensi audit, dan bukti.',
                'fields' => [
                    'unit_spmi' => ['label' => 'Unit SPMI', 'type' => 'text'],
                    'nama_unit' => ['label' => 'Nama Unit', 'type' => 'text'],
                    'dokumen_spmi' => ['label' => 'Dokumen SPMI', 'type' => 'text'],
                    'jumlah_auditor' => ['label' => 'Jumlah Auditor', 'type' => 'number'],
                    'certified' => ['label' => 'Certified', 'type' => 'number'],
                    'non_certified' => ['label' => 'Non Certified', 'type' => 'number'],
                    'frekuensi_audit' => ['label' => 'Frekuensi Audit', 'type' => 'text'],
                    'bukti_auditor_file' => ['label' => 'Upload Bukti Auditor', 'type' => 'file'],
                    'laporan_audit_file' => ['label' => 'Upload Laporan Audit', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'relevansi-pendidikan' => [
                'title' => 'Relevansi Pendidikan',
                'description' => 'Data pendidikan dan kurikulum relevan untuk akreditasi prodi.',
                'fields' => [
                    'summary' => ['label' => 'Ringkasan Relevansi Pendidikan', 'type' => 'textarea'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'relevansi-penelitian' => [
                'title' => 'Relevansi Penelitian',
                'description' => 'Bukti penelitian, publikasi, HKI, dan sarana pendukung penelitian.',
                'fields' => [
                    'summary' => ['label' => 'Ringkasan Relevansi Penelitian', 'type' => 'textarea'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'relevansi-pkm' => [
                'title' => 'Relevansi PKM',
                'description' => 'Bukti PKM, jurnal/prosiding, hak cipta, dan dukungan infrastruktur.',
                'fields' => [
                    'summary' => ['label' => 'Ringkasan Relevansi PKM', 'type' => 'textarea'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
            'akuntabilitas' => [
                'title' => 'Akuntabilitas',
                'description' => 'Sistem tata kelola, keuangan, PDDIKTI, dan kepatuhan auditor.',
                'fields' => [
                    'summary' => ['label' => 'Ringkasan Akuntabilitas', 'type' => 'textarea'],
                    'bukti_file' => ['label' => 'Upload Bukti', 'type' => 'file'],
                ],
                'single' => false,
            ],
        ];
    }
}
