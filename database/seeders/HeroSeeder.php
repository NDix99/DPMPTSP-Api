<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CmsHero;

class HeroSeeder extends Seeder
{
    public function run(): void
    {
        $heroes = [
            [
                'title' => 'Selamat Datang di DPMPTSP',
                'subtitle' => 'Pelayanan Perizinan Terpadu',
                'description' => 'Kami hadir untuk memberikan pelayanan perizinan yang cepat, mudah, dan transparan untuk kemajuan usaha Anda',
                'badge' => 'Layanan Unggulan',
                'image' => '/images/hero-1.jpg',
                'cta_text' => 'Ajukan Izin Sekarang',
                'cta_link' => '/login',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Proses Perizinan Lebih Cepat',
                'subtitle' => 'Sistem Online 24/7',
                'description' => 'Ajukan dan pantau status perizinan Anda kapan saja, dimana saja melalui sistem online kami',
                'badge' => 'Efisien',
                'image' => '/images/hero-2.jpg',
                'cta_text' => 'Pelajari Lebih Lanjut',
                'cta_link' => '/services',
                'is_active' => true,
                'order' => 2
            ],
            [
                'title' => 'Investasi Mudah Dimulai',
                'subtitle' => 'Dukungan Penuh untuk Investor',
                'description' => 'Dapatkan kemudahan dalam mengurus perizinan investasi dengan pendampingan dari tim profesional kami',
                'badge' => 'Investasi',
                'image' => '/images/hero-3.jpg',
                'cta_text' => 'Hubungi Kami',
                'cta_link' => '/contact',
                'is_active' => true,
                'order' => 3
            ]
        ];

        foreach ($heroes as $hero) {
            CmsHero::create($hero);
        }
    }
}
