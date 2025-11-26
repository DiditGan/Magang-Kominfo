<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@diarsip.com',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        // ...existing code untuk categories...
        $umum = Category::firstOrCreate(
            ['name' => 'Umum'],
            ['description' => 'Kategori dokumen umum']
        );

        Category::firstOrCreate(
            ['name' => 'Kepegawaian'],
            ['description' => 'Dokumen kepegawaian', 'parent_id' => $umum->id]
        );

        Category::firstOrCreate(
            ['name' => 'Keuangan'],
            ['description' => 'Dokumen keuangan', 'parent_id' => $umum->id]
        );

        $pelayanan = Category::firstOrCreate(
            ['name' => 'Pelayanan'],
            ['description' => 'Kategori pelayanan']
        );

        Category::firstOrCreate(
            ['name' => 'Pengaduan'],
            ['description' => 'Dokumen pengaduan', 'parent_id' => $pelayanan->id]
        );

        $administrasi = Category::firstOrCreate(
            ['name' => 'Administrasi'],
            ['description' => 'Kategori administrasi']
        );

        Category::firstOrCreate(
            ['name' => 'Surat Masuk'],
            ['description' => 'Surat masuk', 'parent_id' => $administrasi->id]
        );

        Category::firstOrCreate(
            ['name' => 'Surat Keluar'],
            ['description' => 'Surat keluar', 'parent_id' => $administrasi->id]
        );
    }
}
