<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\ProdiUnit;
use App\Models\KategoriBerita;
use App\Models\User;

class SipenaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Prodi Unit (gunakan firstOrCreate agar aman jika migration sync sudah dijalankan)
        $prodi1 = ProdiUnit::firstOrCreate(['nama_prodi_unit' => 'S1 Informatika']);
        $prodi2 = ProdiUnit::firstOrCreate(['nama_prodi_unit' => 'S1 Sistem Informasi']);
        $prodi3 = ProdiUnit::firstOrCreate(['nama_prodi_unit' => 'Sekretariat Pimpinan & Hubungan Masyarakat (Humas)']);

        // 2. Kategori Berita
        KategoriBerita::firstOrCreate(['nama_kategori' => 'Penelitian & Inovasi']);
        KategoriBerita::firstOrCreate(['nama_kategori' => 'Prestasi Mahasiswa']);
        KategoriBerita::firstOrCreate(['nama_kategori' => 'Event']);

        // 3. Akun Super Admin
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make('password123'),
                'plain_password' => 'password123',
                'nama_lengkap' => 'Admin Humas',
                'nim_nik' => '19900101',
                'prodi_unit_id' => $prodi3->id,
                'role' => 'super_admin',
            ]
        );

        // 4. Akun User (Pengaju)
        User::firstOrCreate(
            ['username' => '2211102281'],
            [
                'password' => Hash::make('password123'),
                'plain_password' => 'password123',
                'nama_lengkap' => 'AGAM YOGI PRASETYO',
                'nim_nik' => '2211102281',
                'prodi_unit_id' => $prodi1->id,
                'role' => 'pengaju',
            ]
        );
    }
}