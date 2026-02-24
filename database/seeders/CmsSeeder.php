<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{
    CmsHero, CmsFeature, CmsService, CmsStat, CmsTestimonial,
    CmsNewsCategory, CmsNews, CmsAnnouncement, CmsAboutVisionMission,
    CmsContactInfo, CmsContact, CmsSocialMedia, CmsServiceCategory,
    CmsServiceDetail, CmsOfficeLocation, CmsGallery, CmsFacility,
    CmsOrganizationStructure, CmsAchievement, CmsAward
};

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // Heroes - Carousel Slides
        $heroes = [
            [
                'title' => 'Perizinan Digital Terpadu',
                'subtitle' => 'Sistem Pelayanan Perizinan Online Kabupaten Madiun',
                'description' => 'Platform digital yang mengintegrasikan seluruh proses perizinan dalam satu sistem yang mudah, cepat, dan transparan untuk kemudahan berusaha di Kabupaten Madiun.',
                'badge' => 'Platform Perizinan Digital',
                'image' => null,
                'image_url' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&h=1080&fit=crop',
                'cta_text' => 'Mulai Sekarang',
                'cta_link' => '/register',
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Layanan Cepat & Efisien',
                'subtitle' => 'Proses Perizinan Lebih Mudah dan Transparan',
                'description' => 'Dengan sistem online, Anda dapat mengajukan perizinan kapan saja dan dimana saja. Tracking status real-time dan notifikasi otomatis memudahkan Anda memantau proses perizinan.',
                'badge' => 'Pelayanan Prima',
                'image' => null,
                'image_url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1920&h=1080&fit=crop',
                'cta_text' => 'Pelajari Lebih Lanjut',
                'cta_link' => '/layanan',
                'is_active' => true,
                'order' => 2
            ],
            [
                'title' => 'Berbagai Jenis Perizinan',
                'subtitle' => '50+ Layanan Perizinan Tersedia',
                'description' => 'Dari izin usaha, IMB, izin lingkungan, hingga izin gangguan. Semua dapat diurus dalam satu platform terintegrasi dengan persyaratan yang jelas dan proses yang terstandar.',
                'badge' => 'Layanan Lengkap',
                'image' => null,
                'image_url' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1920&h=1080&fit=crop',
                'cta_text' => 'Lihat Layanan',
                'cta_link' => '/layanan',
                'is_active' => true,
                'order' => 3
            ],
            [
                'title' => 'Konsultasi Gratis',
                'subtitle' => 'Tim Ahli Siap Membantu Anda',
                'description' => 'Butuh bantuan dalam mengurus perizinan? Tim kami siap memberikan konsultasi gratis setiap hari kerja. Hubungi kami melalui telepon, WhatsApp, atau datang langsung ke kantor.',
                'badge' => 'Dukungan Profesional',
                'image' => null,
                'image_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=1920&h=1080&fit=crop',
                'cta_text' => 'Hubungi Kami',
                'cta_link' => '/profil/kontak',
                'is_active' => true,
                'order' => 4
            ],
            [
                'title' => 'Bergabung Bersama 10.000+ Pengguna',
                'subtitle' => 'Dipercaya oleh Ribuan Pelaku Usaha',
                'description' => 'Lebih dari 10.000 pengguna aktif telah merasakan kemudahan perizinan digital. Tingkat kepuasan 95% membuktikan komitmen kami dalam memberikan pelayanan terbaik.',
                'badge' => 'Terpercaya',
                'image' => null,
                'image_url' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=1920&h=1080&fit=crop',
                'cta_text' => 'Daftar Sekarang',
                'cta_link' => '/register',
                'is_active' => true,
                'order' => 5
            ]
        ];
        
        foreach ($heroes as $hero) {
            CmsHero::create($hero);
        }

        // Features
        $features = [
            ['title' => 'Pelayanan Cepat', 'description' => 'Proses perizinan yang efisien dan tepat waktu', 'icon' => 'clock'],
            ['title' => 'Online 24/7', 'description' => 'Akses layanan kapan saja dan dimana saja', 'icon' => 'globe'],
            ['title' => 'Transparan', 'description' => 'Informasi yang jelas dan dapat dipertanggungjawabkan', 'icon' => 'eye'],
            ['title' => 'Profesional', 'description' => 'Didukung oleh tim yang kompeten dan berpengalaman', 'icon' => 'users']
        ];
        foreach ($features as $feature) {
            CmsFeature::create(array_merge($feature, ['is_active' => true]));
        }

        // Services
        $services = [
            ['title' => 'Izin Usaha', 'description' => 'SIUP, TDP, dan izin usaha lainnya untuk mendukung bisnis Anda', 'icon' => 'file-text', 'category' => 'Perizinan Usaha', 'estimated_time' => '3-5 hari kerja'],
            ['title' => 'Izin Mendirikan Bangunan', 'description' => 'IMB untuk pembangunan rumah, gedung, dan infrastruktur', 'icon' => 'building', 'category' => 'Perizinan Bangunan', 'estimated_time' => '7-14 hari kerja'],
            ['title' => 'Izin Lingkungan', 'description' => 'AMDAL, UKL-UPL untuk kegiatan yang berdampak lingkungan', 'icon' => 'shield', 'category' => 'Perizinan Lingkungan', 'estimated_time' => '14-30 hari kerja'],
            ['title' => 'Izin Gangguan (HO)', 'description' => 'Izin tempat usaha yang tidak mengganggu lingkungan sekitar', 'icon' => 'check-circle', 'category' => 'Perizinan Usaha', 'estimated_time' => '5-7 hari kerja'],
            ['title' => 'Izin Tata Ruang', 'description' => 'SITU dan izin pemanfaatan ruang sesuai peruntukan', 'icon' => 'map-pin', 'category' => 'Perizinan Tata Ruang', 'estimated_time' => '7-10 hari kerja'],
            ['title' => 'Izin Lainnya', 'description' => 'SIUJK, PKKPR, dan berbagai izin teknis lainnya', 'icon' => 'award', 'category' => 'Perizinan Lainnya', 'estimated_time' => '5-14 hari kerja']
        ];
        foreach ($services as $service) {
            CmsService::create(array_merge($service, ['is_active' => true]));
        }

        // Stats
        $stats = [
            ['label' => 'Jenis Perizinan', 'value' => '50+', 'icon' => 'file-text'],
            ['label' => 'Pengguna Aktif', 'value' => '10000+', 'icon' => 'users'],
            ['label' => 'Kepuasan', 'value' => '95%', 'icon' => 'smile'],
            ['label' => 'Layanan Online', 'value' => '24/7', 'icon' => 'clock']
        ];
        foreach ($stats as $stat) {
            CmsStat::create(array_merge($stat, ['is_active' => true]));
        }

        // Testimonials
        CmsTestimonial::create([
            'name' => 'Budi Santoso',
            'role' => 'CEO PT Maju Jaya',
            'content' => 'Pelayanan yang sangat memuaskan. Proses perizinan menjadi lebih mudah dan cepat.',
            'avatar' => '👨‍💼',
            'rating' => 5,
            'is_active' => true,
            'sort_order' => 1
        ]);

        // News Categories (skip if already exists from NewsSeeder)
        $categories = [
            ['name' => 'Berita Umum', 'slug' => 'berita-umum'],
            ['name' => 'Pengumuman', 'slug' => 'pengumuman'],
            ['name' => 'Kegiatan', 'slug' => 'kegiatan']
        ];
        foreach ($categories as $category) {
            CmsNewsCategory::firstOrCreate(
                ['slug' => $category['slug']],
                array_merge($category, ['is_active' => true])
            );
        }

        // News - Skip, already handled by NewsSeeder

        // Announcements
        CmsAnnouncement::create([
            'title' => 'Libur Nasional',
            'content' => 'Pelayanan tutup pada tanggal 17 Agustus 2026',
            'category' => 'Pengumuman',
            'is_urgent' => false,
            'is_active' => true,
            'date' => now()
        ]);

        // About Vision Mission
        CmsAboutVisionMission::create([
            'about_title' => 'Tentang DPMPTSP',
            'about_content' => 'DPMPTSP adalah instansi pemerintah yang bertugas menyelenggarakan pelayanan perizinan dan non perizinan secara terpadu dengan prinsip koordinasi, integrasi, sinkronisasi, simplifikasi, keamanan dan kepastian.',
            'about_image' => '/images/about.jpg',
            'vision_title' => 'Visi',
            'vision_content' => 'Menjadi pusat pelayanan perizinan yang terpercaya, profesional, dan berorientasi pada kepuasan masyarakat.',
            'mission_title' => 'Misi',
            'mission_content' => '1. Memberikan pelayanan perizinan yang cepat, mudah, dan transparan\n2. Meningkatkan iklim investasi daerah\n3. Mengembangkan sistem pelayanan berbasis teknologi',
            'is_active' => true
        ]);

        // Contact Info
        CmsContactInfo::create([
            'address' => 'Jl. Raya Madiun No. 123, Kabupaten Madiun, Jawa Timur 63153',
            'phone' => '(0351) 123-456',
            'fax' => '(0351) 123-457',
            'email' => 'info@dpmptsp.madiunkab.go.id',
            'website' => 'https://dpmptsp.madiunkab.go.id',
            'working_hours' => 'Senin - Jumat: 08.00 - 16.00 WIB',
            'map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450"></iframe>',
            'is_active' => true
        ]);

        // Contacts
        $contacts = [
            ['type' => 'phone', 'label' => 'Telepon', 'value' => '(0351) 123-456', 'icon' => 'phone', 'order' => 1],
            ['type' => 'email', 'label' => 'Email', 'value' => 'info@dpmptsp.madiunkab.go.id', 'icon' => 'mail', 'order' => 2],
            ['type' => 'whatsapp', 'label' => 'WhatsApp', 'value' => '0812-3456-789', 'icon' => 'message-circle', 'order' => 3]
        ];
        foreach ($contacts as $contact) {
            CmsContact::create(array_merge($contact, ['is_active' => true]));
        }

        // Social Media
        $socialMedia = [
            ['platform' => 'Facebook', 'url' => 'https://facebook.com/dpmptsp', 'icon' => 'facebook', 'order' => 1],
            ['platform' => 'Twitter', 'url' => 'https://twitter.com/dpmptsp', 'icon' => 'twitter', 'order' => 2],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com/dpmptsp', 'icon' => 'instagram', 'order' => 3],
            ['platform' => 'YouTube', 'url' => 'https://youtube.com/dpmptsp', 'icon' => 'youtube', 'order' => 4]
        ];
        foreach ($socialMedia as $social) {
            CmsSocialMedia::create(array_merge($social, ['is_active' => true]));
        }

        // Service Categories
        $serviceCategory = CmsServiceCategory::create([
            'name' => 'Perizinan Usaha',
            'description' => 'Layanan perizinan untuk berbagai jenis usaha',
            'icon' => 'briefcase',
            'is_active' => true,
            'sort_order' => 1
        ]);

        // Service Details
        CmsServiceDetail::create([
            'category_id' => $serviceCategory->id,
            'name' => 'Izin Usaha Mikro Kecil (IUMK)',
            'description' => 'Perizinan untuk usaha mikro dan kecil',
            'processing_time' => '3 hari kerja',
            'difficulty' => 'Mudah',
            'requirements' => 'KTP, NPWP, Surat Keterangan Domisili',
            'status' => 'Aktif',
            'is_active' => true,
            'sort_order' => 1
        ]);

        // Office Locations
        CmsOfficeLocation::create([
            'name' => 'Kantor Pusat DPMPTSP',
            'address' => 'Jl. Contoh No. 123',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'postal_code' => '12345',
            'phone' => '(021) 1234567',
            'email' => 'info@dpmptsp.go.id',
            'latitude' => -6.2088,
            'longitude' => 106.8456,
            'is_main' => true,
            'is_active' => true,
            'order' => 1
        ]);

        // Gallery
        CmsGallery::create([
            'title' => 'Gedung DPMPTSP',
            'description' => 'Gedung kantor DPMPTSP yang modern',
            'image' => '/images/gallery-1.jpg',
            'category' => 'Fasilitas',
            'is_active' => true,
            'order' => 1
        ]);

        // Facilities
        CmsFacility::create([
            'name' => 'Ruang Tunggu Ber-AC',
            'description' => 'Ruang tunggu yang nyaman dengan AC',
            'image' => '/images/facility-1.jpg',
            'category' => 'Ruang Publik',
            'is_active' => true,
            'order' => 1
        ]);

        // Organization Structure
        CmsOrganizationStructure::create([
            'name' => 'Dr. John Doe',
            'position' => 'Kepala Dinas',
            'level' => 1,
            'parent_id' => null,
            'photo' => '/images/org-1.jpg',
            'email' => 'kepala@dpmptsp.go.id',
            'phone' => '08123456789',
            'is_active' => true,
            'order' => 1
        ]);

        // Achievements
        CmsAchievement::create([
            'title' => 'Penghargaan Pelayanan Publik Terbaik',
            'description' => 'Meraih penghargaan pelayanan publik terbaik tingkat nasional',
            'year' => 2025,
            'image' => '/images/achievement-1.jpg',
            'is_active' => true,
            'order' => 1
        ]);

        // Awards
        CmsAward::create([
            'title' => 'Top 99 Inovasi Pelayanan Publik',
            'description' => 'Masuk dalam 99 inovasi pelayanan publik terbaik',
            'year' => 2025,
            'image' => '/images/award-1.jpg',
            'issuer' => 'Kementerian PANRB',
            'is_active' => true,
            'order' => 1
        ]);
    }
}
