<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CmsGallery;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $galleries = [
            // Images
            [
                'title' => 'Pelayanan Terpadu Satu Pintu',
                'description' => 'Gedung DPMPTSP Kabupaten Madiun yang modern dan nyaman untuk melayani masyarakat',
                'type' => 'image',
                'image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800&h=600&fit=crop',
                'video_url' => null,
                'thumbnail' => null,
                'category' => 'Fasilitas',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'title' => 'Ruang Tunggu yang Nyaman',
                'description' => 'Ruang tunggu ber-AC dengan fasilitas WiFi gratis untuk kenyamanan pemohon',
                'type' => 'image',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&h=600&fit=crop',
                'video_url' => null,
                'thumbnail' => null,
                'category' => 'Fasilitas',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'title' => 'Sosialisasi OSS RBA',
                'description' => 'Kegiatan sosialisasi sistem OSS RBA kepada pelaku UMKM di Kabupaten Madiun',
                'type' => 'image',
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&h=600&fit=crop',
                'video_url' => null,
                'thumbnail' => null,
                'category' => 'Kegiatan',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'title' => 'Kunjungan Kerja BKPM',
                'description' => 'Kunjungan kerja delegasi BKPM untuk studi banding sistem pelayanan perizinan',
                'type' => 'image',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop',
                'video_url' => null,
                'thumbnail' => null,
                'category' => 'Kegiatan',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'title' => 'Penyerahan Penghargaan',
                'description' => 'Penyerahan penghargaan pelayanan publik terbaik tingkat nasional',
                'type' => 'image',
                'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&h=600&fit=crop',
                'video_url' => null,
                'thumbnail' => null,
                'category' => 'Penghargaan',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'title' => 'Loket Pelayanan Modern',
                'description' => 'Loket pelayanan dengan sistem antrian digital dan paperless',
                'type' => 'image',
                'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=800&h=600&fit=crop',
                'video_url' => null,
                'thumbnail' => null,
                'category' => 'Fasilitas',
                'is_active' => true,
                'sort_order' => 6
            ],
            
            // Videos
            [
                'title' => 'Profil DPMPTSP Kabupaten Madiun',
                'description' => 'Video profil lengkap DPMPTSP Kabupaten Madiun dan layanan yang tersedia',
                'type' => 'video',
                'image' => null,
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => 'https://images.unsplash.com/photo-1492691527719-9d1e07e534b4?w=800&h=600&fit=crop',
                'category' => 'Profil',
                'is_active' => true,
                'sort_order' => 7
            ],
            [
                'title' => 'Tutorial Pengajuan Izin Online',
                'description' => 'Panduan lengkap cara mengajukan izin usaha melalui sistem online',
                'type' => 'video',
                'image' => null,
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&h=600&fit=crop',
                'category' => 'Tutorial',
                'is_active' => true,
                'sort_order' => 8
            ],
            [
                'title' => 'Workshop Digitalisasi UMKM',
                'description' => 'Dokumentasi workshop digitalisasi untuk pelaku UMKM',
                'type' => 'video',
                'image' => null,
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=800&h=600&fit=crop',
                'category' => 'Kegiatan',
                'is_active' => true,
                'sort_order' => 9
            ],
            [
                'title' => 'Testimoni Pelaku Usaha',
                'description' => 'Testimoni kepuasan pelaku usaha terhadap layanan DPMPTSP',
                'type' => 'video',
                'image' => null,
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'thumbnail' => 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=800&h=600&fit=crop',
                'category' => 'Testimoni',
                'is_active' => true,
                'sort_order' => 10
            ],
            [
                'title' => 'Pelatihan SDM Perizinan',
                'description' => 'Kegiatan pelatihan peningkatan kapasitas SDM di bidang perizinan',
                'type' => 'image',
                'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&h=600&fit=crop',
                'video_url' => null,
                'thumbnail' => null,
                'category' => 'Kegiatan',
                'is_active' => true,
                'sort_order' => 11
            ],
            [
                'title' => 'Sistem Informasi Perizinan',
                'description' => 'Dashboard sistem informasi perizinan yang terintegrasi',
                'type' => 'image',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&h=600&fit=crop',
                'video_url' => null,
                'thumbnail' => null,
                'category' => 'Teknologi',
                'is_active' => true,
                'sort_order' => 12
            ],
        ];

        foreach ($galleries as $gallery) {
            CmsGallery::create($gallery);
        }

        $this->command->info('✅ Gallery seeder completed! Created ' . count($galleries) . ' gallery items (images & videos).');
    }
}
