<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{
    CmsHero, CmsFeature, CmsService, CmsStat, CmsTestimonial,
    CmsNewsCategory, CmsAnnouncement, CmsServiceCategory, CmsAboutVisionMission,
    CmsOrganizationStructure, CmsOfficeLocation
};

class CmsSeederSimple extends Seeder
{
    public function run(): void
    {
        // Heroes - Carousel Slides (already seeded, skip if exists)
        if (CmsHero::count() == 0) {
            $heroes = [
                [
                    'title' => 'Perizinan Digital Terpadu',
                    'subtitle' => 'Sistem Pelayanan Perizinan Online Kabupaten Madiun',
                    'description' => 'Platform digital yang mengintegrasikan seluruh proses perizinan dalam satu sistem yang mudah, cepat, dan transparan.',
                    'badge' => 'Platform Perizinan Digital',
                    'image' => null,
                    'image_url' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&h=1080&fit=crop',
                    'cta_text' => 'Mulai Sekarang',
                    'cta_link' => '/register',
                    'is_active' => true,
                    'order' => 1
                ]
            ];
            
            foreach ($heroes as $hero) {
                CmsHero::create($hero);
            }
        }

        // Features (already seeded, skip if exists)
        if (CmsFeature::count() == 0) {
            $features = [
                ['title' => 'Pelayanan Cepat', 'description' => 'Proses perizinan yang efisien dan tepat waktu', 'icon' => 'clock'],
                ['title' => 'Online 24/7', 'description' => 'Akses layanan kapan saja dan dimana saja', 'icon' => 'globe'],
                ['title' => 'Transparan', 'description' => 'Informasi yang jelas dan dapat dipertanggungjawabkan', 'icon' => 'eye'],
                ['title' => 'Profesional', 'description' => 'Didukung oleh tim yang kompeten dan berpengalaman', 'icon' => 'users']
            ];
            foreach ($features as $feature) {
                CmsFeature::create(array_merge($feature, ['is_active' => true]));
            }
        }

        // Services (already seeded, skip if exists)
        if (CmsService::count() == 0) {
            $services = [
                ['title' => 'Izin Usaha', 'description' => 'SIUP, TDP, dan izin usaha lainnya', 'icon' => 'file-text', 'category' => 'Perizinan Usaha', 'estimated_time' => '3-5 hari kerja'],
                ['title' => 'Izin Mendirikan Bangunan', 'description' => 'IMB untuk pembangunan rumah dan gedung', 'icon' => 'building', 'category' => 'Perizinan Bangunan', 'estimated_time' => '7-14 hari kerja']
            ];
            foreach ($services as $service) {
                CmsService::create(array_merge($service, ['is_active' => true]));
            }
        }

        // Stats (already seeded, skip if exists)
        if (CmsStat::count() == 0) {
            $stats = [
                ['label' => 'Jenis Perizinan', 'value' => '50+', 'icon' => 'file-text'],
                ['label' => 'Pengguna Aktif', 'value' => '10000+', 'icon' => 'users'],
                ['label' => 'Kepuasan', 'value' => '95%', 'icon' => 'smile'],
                ['label' => 'Layanan Online', 'value' => '24/7', 'icon' => 'clock']
            ];
            foreach ($stats as $stat) {
                CmsStat::create(array_merge($stat, ['is_active' => true]));
            }
        }

        // Testimonials (already seeded, skip if exists)
        if (CmsTestimonial::count() == 0) {
            CmsTestimonial::create([
                'name' => 'Budi Santoso',
                'role' => 'CEO PT Maju Jaya',
                'content' => 'Pelayanan yang sangat memuaskan. Proses perizinan menjadi lebih mudah dan cepat.',
                'avatar' => '👨‍💼',
                'rating' => 5,
                'is_active' => true,
                'sort_order' => 1
            ]);
        }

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

        // Announcements
        if (CmsAnnouncement::count() == 0) {
            CmsAnnouncement::create([
                'title' => 'Libur Nasional',
                'content' => 'Pelayanan tutup pada tanggal 17 Agustus 2026',
                'category' => 'Pengumuman',
                'is_urgent' => false,
                'is_active' => true,
                'date' => now()
            ]);
        }

        // Service Categories
        if (CmsServiceCategory::count() == 0) {
            CmsServiceCategory::create([
                'name' => 'Perizinan Usaha',
                'slug' => 'perizinan-usaha',
                'description' => 'Layanan perizinan untuk berbagai jenis usaha',
                'icon' => 'briefcase',
                'is_active' => true,
                'sort_order' => 1
            ]);
        }

        // About Vision Mission
        if (CmsAboutVisionMission::count() == 0) {
            // Vision
            CmsAboutVisionMission::create([
                'type' => 'vision',
                'title' => 'Visi',
                'content' => 'Menjadi pusat pelayanan perizinan yang terpercaya, profesional, dan berorientasi pada kepuasan masyarakat serta mendukung peningkatan investasi dan kemudahan berusaha di Kabupaten Madiun.',
                'icon' => 'Eye',
                'color' => 'from-emerald-600 to-teal-600',
                'sort_order' => 1,
                'is_active' => true
            ]);

            // Mission
            CmsAboutVisionMission::create([
                'type' => 'mission',
                'title' => 'Misi',
                'content' => "1. Memberikan pelayanan perizinan yang cepat, mudah, transparan, dan akuntabel\n2. Meningkatkan iklim investasi dan kemudahan berusaha di daerah\n3. Mengembangkan sistem pelayanan berbasis teknologi informasi\n4. Meningkatkan kompetensi dan profesionalisme aparatur pelayanan\n5. Membangun koordinasi dan sinergi dengan instansi terkait",
                'icon' => 'Target',
                'color' => 'from-blue-600 to-indigo-600',
                'sort_order' => 2,
                'is_active' => true
            ]);
        }

        // Organization Structure
        if (CmsOrganizationStructure::count() == 0) {
            $organizationData = [
                ['position' => 'Kepala Dinas', 'name' => 'Dr. Budi Santoso, M.Si', 'nip' => '196501011990031001', 'department' => 'Pimpinan', 'sort_order' => 1],
                ['position' => 'Sekretaris', 'name' => 'Dra. Siti Aminah, M.M', 'nip' => '196702021991032001', 'department' => 'Sekretariat', 'sort_order' => 2],
                ['position' => 'Kepala Sub Bagian Umum dan Kepegawaian', 'name' => 'Eko Prasetyo, S.Sos', 'nip' => '197003031992031002', 'department' => 'Sekretariat', 'sort_order' => 3],
                ['position' => 'Kepala Sub Bagian Keuangan', 'name' => 'Fitri Handayani, S.E', 'nip' => '197104041993032001', 'department' => 'Sekretariat', 'sort_order' => 4],
                ['position' => 'Kepala Sub Bagian Perencanaan', 'name' => 'Gunawan Saputra, S.Kom', 'nip' => '197205051994031001', 'department' => 'Sekretariat', 'sort_order' => 5],
                ['position' => 'Kepala Bidang', 'name' => 'Ir. Ahmad Fauzi, M.T', 'nip' => '196806061990031003', 'department' => 'Pelayanan Perizinan', 'sort_order' => 6],
                ['position' => 'Kepala Seksi Pelayanan Perizinan Usaha', 'name' => 'Hendra Kusuma, S.T', 'nip' => '197307071995031001', 'department' => 'Pelayanan Perizinan', 'sort_order' => 7],
                ['position' => 'Kepala Seksi Pelayanan Non Perizinan', 'name' => 'Indah Permata, S.T', 'nip' => '197408081996032001', 'department' => 'Pelayanan Perizinan', 'sort_order' => 8],
                ['position' => 'Kepala Bidang', 'name' => 'Drs. Bambang Wijaya, M.Si', 'nip' => '196909091991031002', 'department' => 'Pengawasan dan Pengendalian', 'sort_order' => 9],
                ['position' => 'Kepala Seksi Pengawasan Perizinan', 'name' => 'Joko Widodo, S.H', 'nip' => '197510101997031001', 'department' => 'Pengawasan dan Pengendalian', 'sort_order' => 10],
                ['position' => 'Kepala Seksi Pengendalian dan Evaluasi', 'name' => 'Kartika Sari, S.H', 'nip' => '197611111998032001', 'department' => 'Pengawasan dan Pengendalian', 'sort_order' => 11],
                ['position' => 'Kepala Bidang', 'name' => 'Ir. Dewi Lestari, M.M', 'nip' => '197012121992032001', 'department' => 'Penanaman Modal', 'sort_order' => 12],
                ['position' => 'Kepala Seksi Promosi dan Kerjasama Investasi', 'name' => 'Lukman Hakim, S.E', 'nip' => '197701011999031001', 'department' => 'Penanaman Modal', 'sort_order' => 13],
                ['position' => 'Kepala Seksi Data dan Informasi Penanaman Modal', 'name' => 'Maya Anggraini, S.E', 'nip' => '197802022000032001', 'department' => 'Penanaman Modal', 'sort_order' => 14],
            ];

            foreach ($organizationData as $org) {
                CmsOrganizationStructure::create(array_merge($org, [
                    'photo' => null,
                    'is_active' => true
                ]));
            }
        }

        // Office Locations
        if (CmsOfficeLocation::count() == 0) {
            CmsOfficeLocation::create([
                'name' => 'Kantor DPMPTSP Kabupaten Madiun',
                'address' => 'Jl. Raya Madiun-Ponorogo No. 1, Kabupaten Madiun, Jawa Timur 63153',
                'phone' => '(0351) 464417',
                'hours' => 'Senin - Jumat: 08.00 - 16.00 WIB',
                'map_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.5!2d111.5239!3d-7.6298!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMzcnNDcuMyJTIDExMcKwMzEnMjYuMCJF!5e0!3m2!1sen!2sid!4v1234567890',
                'sort_order' => 1,
                'is_active' => true
            ]);
        }

        $this->command->info('✅ CMS data seeded successfully!');
    }
}
