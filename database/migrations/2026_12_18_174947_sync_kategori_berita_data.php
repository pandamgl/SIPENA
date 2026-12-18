<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Replace nama kategori lama agar relasi pengajuan_berita.kategori_id tetap terjaga
        DB::table('kategori_berita')
            ->where('nama_kategori', 'Riset Dosen')
            ->update(['nama_kategori' => 'Penelitian & Inovasi']);

        DB::table('kategori_berita')
            ->where('nama_kategori', 'Pengabdian Masyarakat')
            ->update(['nama_kategori' => 'Pengmas & Rekognisi']);

        $categories = [
            'Pengmas & Rekognisi',
            'Prestasi Mahasiswa',
            'Event',
            'Student Activity',
            'Penelitian & Inovasi',
            'Workshop',
            'Prestasi Dosen',
            'Promosi',
            'Kerjasama',
            'Ormawa',
            'Prestasi Lembaga',
            'PKKMB',
        ];

        foreach ($categories as $name) {
            DB::table('kategori_berita')->updateOrInsert(
                ['nama_kategori' => $name],
                ['nama_kategori' => $name]
            );
        }
    }

    public function down(): void
    {
        // Tidak menghapus data master saat rollback
    }
};
