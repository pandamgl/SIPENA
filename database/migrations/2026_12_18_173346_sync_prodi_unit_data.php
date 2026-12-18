<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Replace nama lama agar relasi users.prodi_unit_id tetap terjaga tanpa duplikat
        DB::table('prodi_unit')
            ->where('nama_prodi_unit', 'S1 Teknik Informatika')
            ->update(['nama_prodi_unit' => 'S1 Informatika']);

        DB::table('prodi_unit')
            ->where('nama_prodi_unit', 'Humas / Internal')
            ->update(['nama_prodi_unit' => 'Sekretariat Pimpinan & Hubungan Masyarakat (Humas)']);

        $items = [
            // Prodi
            'D3 Teknik Telekomunikasi',
            'S1 Teknik Telekomunikasi',
            'S1 Teknik Elektro',
            'S1 Teknik Biomedis',
            'S1 Teknologi Pangan',
            'S1 Teknik Industri',
            'S1 Sistem Informasi',
            'S1 Teknik Logistik',
            'S1 Informatika',
            'S1 Rekayasa Perangkat Lunak',
            'S1 Sains Data',
            'S1 Bisnis Digital',
            'S1 Desain Komunikasi Visual',
            'S1 Desain Produk',

            // Unit
            'Sekretariat Pimpinan & Hubungan Masyarakat (Humas)',
            'Bagian Sistem dan Teknologi Informasi (STI / IT)',
            'Bagian Layanan Akademik',
            'Bagian Kemahasiswaan',
            'Bagian Riset, Pengabdian Masyarakat, dan Kerja Sama (Penelitian & Abdimas)',
            'Bagian Keuangan',
            'Bagian Sumber Daya Manusia (SDM)',
            'Bagian Logistik dan Aset',
            'Bagian Pemasaran dan Admisi (Marketing & Admission)',
            'Bagian Perencanaan Strategis dan Penjaminan Mutu',
            'Bagian Perpustakaan (Open Library)',
            'Bagian Pusat Bahasa',
            'Bagian Pengembangan Karier, Alumni, dan Endowment',
            'Bagian Pembelajaran Digital (Center of E-learning & Open Education)',
            'Bagian Layanan Laboratorium',
            'Satuan Pengamanan (Satpam) & Layanan Umum',
        ];

        foreach ($items as $name) {
            DB::table('prodi_unit')->updateOrInsert(
                ['nama_prodi_unit' => $name],
                ['nama_prodi_unit' => $name]
            );
        }
    }

    public function down(): void
    {
        // Tidak menghapus data master saat rollback agar relasi users aman
    }
};
