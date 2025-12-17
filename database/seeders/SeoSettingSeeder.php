<?php

namespace Database\Seeders;

use App\Models\SeoSetting;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SeoSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SeoSetting::create([
            'page_name' => 'home',
            'meta_title' => 'Enterize Consulting - Solusi Superapps & IT Expert',
            'meta_description' => 'Mitra transformasi digital terpercaya. Jasa pembuatan software, hardware integration, dan IT consulting.',
            'og_image' => 'assets/images/og-default.jpg'
        ]);
    }
}
