<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Appearance Settings
            ['key' => 'app_theme', 'value' => 'default', 'type' => 'string', 'group' => 'appearance', 'description' => 'Template tema aplikasi'],
            ['key' => 'font_family', 'value' => 'Inter', 'type' => 'string', 'group' => 'appearance', 'description' => 'Font family'],
            ['key' => 'font_size', 'value' => '14', 'type' => 'integer', 'group' => 'appearance', 'description' => 'Ukuran font (px)'],
            ['key' => 'sidebar_color', 'value' => '#f8f9fa', 'type' => 'string', 'group' => 'appearance', 'description' => 'Warna sidebar'],
            ['key' => 'primary_color', 'value' => '#0d6efd', 'type' => 'string', 'group' => 'appearance', 'description' => 'Warna primary'],
            
            // General Settings
            ['key' => 'app_name', 'value' => 'DiArsip', 'type' => 'string', 'group' => 'general', 'description' => 'Nama aplikasi'],
            ['key' => 'app_description', 'value' => 'Sistem Pengelolaan Arsip Digital', 'type' => 'string', 'group' => 'general', 'description' => 'Deskripsi aplikasi'],
            ['key' => 'items_per_page', 'value' => '10', 'type' => 'integer', 'group' => 'general', 'description' => 'Jumlah item per halaman'],
            ['key' => 'max_file_size', 'value' => '10240', 'type' => 'integer', 'group' => 'general', 'description' => 'Maksimal ukuran file (KB)'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
