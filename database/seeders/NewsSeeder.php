<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CmsNews;
use App\Models\CmsNewsCategory;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan kategori sudah ada
        $categories = [
            ['name' => 'Kegiatan', 'slug' => 'kegiatan', 'is_active' => true],
            ['name' => 'Pengumuman', 'slug' => 'pengumuman', 'is_active' => true],
            ['name' => 'Pelayanan', 'slug' => 'pelayanan', 'is_active' => true],
            ['name' => 'Kunjungan', 'slug' => 'kunjungan', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            CmsNewsCategory::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }

        // Data berita dengan gambar valid dari Unsplash
        $newsData = [
            [
                'title' => 'DPMPTSP Kabupaten Madiun Raih Penghargaan Pelayanan Publik Terbaik 2025',
                'slug' => 'dpmptsp-kabupaten-madiun-raih-penghargaan-pelayanan-publik-terbaik-2025',
                'summary' => 'Pemerintah Kabupaten Madiun melalui DPMPTSP kembali menorehkan prestasi gemilang di tingkat nasional dalam kategori pelayanan prima.',
                'content' => '<p>Pemerintah Kabupaten Madiun melalui DPMPTSP kembali menorehkan prestasi gemilang di tingkat nasional dalam kategori pelayanan prima. Penghargaan ini diberikan oleh Kementerian PANRB sebagai bentuk apresiasi atas inovasi dan dedikasi dalam memberikan pelayanan terbaik kepada masyarakat.</p><p>Kepala DPMPTSP menyampaikan bahwa pencapaian ini merupakan hasil kerja keras seluruh tim dalam menghadirkan sistem perizinan yang modern, transparan, dan efisien. "Kami berkomitmen untuk terus meningkatkan kualitas pelayanan demi kemudahan berusaha di Kabupaten Madiun," ujarnya.</p>',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop',
                'category' => 'Penghargaan',
                'author' => 'Admin',
                'published_at' => now()->subDays(1),
                'is_active' => true,
                'is_featured' => true,
                'views' => 245
            ],
            [
                'title' => 'Sosialisasi Implementasi OSS RBA untuk UMKM',
                'slug' => 'sosialisasi-implementasi-oss-rba-untuk-umkm',
                'summary' => 'DPMPTSP menggelar sosialisasi sistem OSS RBA (Online Single Submission Risk Based Approach) untuk pelaku UMKM di Kabupaten Madiun.',
                'content' => '<p>DPMPTSP Kabupaten Madiun menggelar sosialisasi sistem OSS RBA (Online Single Submission Risk Based Approach) untuk pelaku UMKM. Kegiatan ini bertujuan untuk memberikan pemahaman mengenai kemudahan perizinan berusaha melalui sistem online yang terintegrasi.</p><p>Dalam sosialisasi ini, para pelaku UMKM diberikan panduan lengkap mulai dari pendaftaran, pengisian data, hingga penerbitan izin usaha. Tim DPMPTSP juga memberikan pendampingan langsung untuk memastikan semua peserta dapat mengoperasikan sistem dengan baik.</p>',
                'image' => 'https://images.unsplash.com/photo-1560439514-4e9645039924?w=800&h=600&fit=crop',
                'category' => 'Kegiatan',
                'author' => 'Admin',
                'published_at' => now()->subDays(2),
                'is_active' => true,
                'is_featured' => true,
                'views' => 189
            ],
            [
                'title' => 'Kunjungan Kerja Kemenkeu/BKPM',
                'slug' => 'kunjungan-kerja-kemenkeu-bkpm',
                'summary' => 'Delegasi dari Kementerian Keuangan dan BKPM melakukan kunjungan kerja ke DPMPTSP Kabupaten Madiun untuk studi banding sistem pelayanan perizinan.',
                'content' => '<p>Delegasi dari Kementerian Keuangan dan BKPM melakukan kunjungan kerja ke DPMPTSP Kabupaten Madiun. Kunjungan ini bertujuan untuk melakukan studi banding terkait implementasi sistem pelayanan perizinan terpadu yang telah berhasil diterapkan.</p><p>Dalam kunjungan tersebut, tim dari pusat mendapatkan penjelasan lengkap mengenai sistem digitalisasi perizinan, integrasi data, dan inovasi pelayanan yang telah meningkatkan kepuasan masyarakat hingga 95%.</p>',
                'image' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=800&h=600&fit=crop',
                'category' => 'Kunjungan',
                'author' => 'Admin',
                'published_at' => now()->subDays(4),
                'is_active' => true,
                'is_featured' => true,
                'views' => 167
            ],
            [
                'title' => 'Forum Konsultasi Publik Standar Pelayanan',
                'slug' => 'forum-konsultasi-publik-standar-pelayanan',
                'summary' => 'DPMPTSP mengadakan forum konsultasi publik untuk mendengar masukan masyarakat terkait standar pelayanan perizinan.',
                'content' => '<p>DPMPTSP Kabupaten Madiun mengadakan forum konsultasi publik untuk mendengar masukan masyarakat terkait standar pelayanan perizinan. Forum ini dihadiri oleh berbagai stakeholder termasuk pelaku usaha, akademisi, dan masyarakat umum.</p><p>Berbagai masukan konstruktif diterima dalam forum ini, mulai dari penyederhanaan prosedur, pengurangan waktu proses, hingga peningkatan kualitas SDM. Semua masukan akan menjadi bahan evaluasi untuk perbaikan berkelanjutan.</p>',
                'image' => 'https://images.unsplash.com/photo-1591115765373-5207764f72e7?w=800&h=600&fit=crop',
                'category' => 'Pelayanan',
                'author' => 'Admin',
                'published_at' => now()->subDays(5),
                'is_active' => true,
                'is_featured' => false,
                'views' => 134
            ],
            [
                'title' => 'Peluncuran Aplikasi Mobile DPMPTSP',
                'slug' => 'peluncuran-aplikasi-mobile-dpmptsp',
                'summary' => 'DPMPTSP meluncurkan aplikasi mobile untuk memudahkan masyarakat mengakses layanan perizinan melalui smartphone.',
                'content' => '<p>DPMPTSP Kabupaten Madiun resmi meluncurkan aplikasi mobile yang memudahkan masyarakat mengakses layanan perizinan melalui smartphone. Aplikasi ini dilengkapi dengan berbagai fitur unggulan seperti tracking status perizinan real-time, notifikasi otomatis, dan konsultasi online.</p><p>Aplikasi tersedia untuk platform Android dan iOS, dapat diunduh gratis melalui Google Play Store dan App Store. Dengan aplikasi ini, masyarakat dapat mengurus perizinan kapan saja dan dimana saja tanpa harus datang ke kantor.</p>',
                'image' => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=800&h=600&fit=crop',
                'category' => 'Pengumuman',
                'author' => 'Admin',
                'published_at' => now()->subDays(7),
                'is_active' => true,
                'is_featured' => false,
                'views' => 298
            ],
            [
                'title' => 'Pelatihan Peningkatan Kapasitas SDM Perizinan',
                'slug' => 'pelatihan-peningkatan-kapasitas-sdm-perizinan',
                'summary' => 'Seluruh pegawai DPMPTSP mengikuti pelatihan peningkatan kapasitas untuk memberikan pelayanan yang lebih profesional.',
                'content' => '<p>Seluruh pegawai DPMPTSP Kabupaten Madiun mengikuti pelatihan peningkatan kapasitas untuk memberikan pelayanan yang lebih profesional. Pelatihan ini mencakup materi tentang standar pelayanan publik, komunikasi efektif, dan penguasaan teknologi informasi.</p><p>Pelatihan dilaksanakan selama 3 hari dengan menghadirkan narasumber dari berbagai instansi terkait. Diharapkan setelah pelatihan ini, kualitas pelayanan kepada masyarakat dapat meningkat secara signifikan.</p>',
                'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=800&h=600&fit=crop',
                'category' => 'Kegiatan',
                'author' => 'Admin',
                'published_at' => now()->subDays(10),
                'is_active' => true,
                'is_featured' => false,
                'views' => 156
            ],
            [
                'title' => 'Pembaruan Sistem Perizinan Online Versi 2.0',
                'slug' => 'pembaruan-sistem-perizinan-online-versi-2-0',
                'summary' => 'Sistem perizinan online DPMPTSP diperbarui ke versi 2.0 dengan berbagai fitur baru yang lebih user-friendly.',
                'content' => '<p>Sistem perizinan online DPMPTSP Kabupaten Madiun diperbarui ke versi 2.0 dengan berbagai fitur baru yang lebih user-friendly. Pembaruan ini mencakup tampilan interface yang lebih modern, proses yang lebih cepat, dan integrasi dengan berbagai sistem pemerintahan lainnya.</p><p>Fitur unggulan versi 2.0 antara lain: dashboard interaktif, upload dokumen drag & drop, preview dokumen online, dan sistem pembayaran terintegrasi. Semua fitur dirancang untuk memberikan pengalaman terbaik bagi pengguna.</p>',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&h=600&fit=crop',
                'category' => 'Pengumuman',
                'author' => 'Admin',
                'published_at' => now()->subDays(12),
                'is_active' => true,
                'is_featured' => false,
                'views' => 223
            ],
            [
                'title' => 'Survei Kepuasan Masyarakat Triwulan I 2025',
                'slug' => 'survei-kepuasan-masyarakat-triwulan-i-2025',
                'summary' => 'Hasil survei kepuasan masyarakat menunjukkan tingkat kepuasan mencapai 95% terhadap pelayanan DPMPTSP.',
                'content' => '<p>Hasil survei kepuasan masyarakat triwulan I 2025 menunjukkan tingkat kepuasan mencapai 95% terhadap pelayanan DPMPTSP Kabupaten Madiun. Angka ini meningkat 5% dibandingkan triwulan sebelumnya.</p><p>Aspek yang mendapat penilaian tertinggi adalah kecepatan pelayanan, keramahan petugas, dan kemudahan akses sistem online. Namun demikian, DPMPTSP tetap berkomitmen untuk terus melakukan perbaikan di berbagai aspek pelayanan.</p>',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=800&h=600&fit=crop',
                'category' => 'Pelayanan',
                'author' => 'Admin',
                'published_at' => now()->subDays(14),
                'is_active' => true,
                'is_featured' => false,
                'views' => 178
            ],
            [
                'title' => 'Kerjasama dengan Perbankan untuk Kemudahan Pembayaran',
                'slug' => 'kerjasama-dengan-perbankan-untuk-kemudahan-pembayaran',
                'summary' => 'DPMPTSP menjalin kerjasama dengan berbagai bank untuk memudahkan pembayaran retribusi perizinan.',
                'content' => '<p>DPMPTSP Kabupaten Madiun menjalin kerjasama dengan berbagai bank untuk memudahkan pembayaran retribusi perizinan. Kerjasama ini memungkinkan masyarakat melakukan pembayaran melalui berbagai channel seperti mobile banking, internet banking, dan ATM.</p><p>Dengan adanya kerjasama ini, masyarakat tidak perlu lagi datang ke kantor untuk melakukan pembayaran. Semua proses dapat dilakukan secara online, sehingga lebih efisien dan menghemat waktu.</p>',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&h=600&fit=crop',
                'category' => 'Pengumuman',
                'author' => 'Admin',
                'published_at' => now()->subDays(16),
                'is_active' => true,
                'is_featured' => false,
                'views' => 201
            ],
            [
                'title' => 'Workshop Digitalisasi UMKM',
                'slug' => 'workshop-digitalisasi-umkm',
                'summary' => 'DPMPTSP mengadakan workshop digitalisasi untuk membantu UMKM go digital dan meningkatkan daya saing.',
                'content' => '<p>DPMPTSP Kabupaten Madiun mengadakan workshop digitalisasi untuk membantu UMKM go digital dan meningkatkan daya saing. Workshop ini menghadirkan praktisi digital marketing dan e-commerce untuk berbagi pengalaman dan tips sukses berbisnis online.</p><p>Peserta workshop mendapatkan materi lengkap mulai dari pembuatan website, optimasi media sosial, hingga strategi pemasaran digital. Selain itu, juga diberikan pendampingan untuk mendaftarkan produk UMKM ke berbagai marketplace.</p>',
                'image' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=800&h=600&fit=crop',
                'category' => 'Kegiatan',
                'author' => 'Admin',
                'published_at' => now()->subDays(18),
                'is_active' => true,
                'is_featured' => false,
                'views' => 142
            ],
            [
                'title' => 'Layanan Konsultasi Gratis Setiap Hari Kerja',
                'slug' => 'layanan-konsultasi-gratis-setiap-hari-kerja',
                'summary' => 'DPMPTSP menyediakan layanan konsultasi gratis untuk masyarakat yang ingin berkonsultasi tentang perizinan.',
                'content' => '<p>DPMPTSP Kabupaten Madiun menyediakan layanan konsultasi gratis untuk masyarakat yang ingin berkonsultasi tentang perizinan. Layanan ini tersedia setiap hari kerja mulai pukul 08.00 - 16.00 WIB.</p><p>Masyarakat dapat berkonsultasi langsung di kantor DPMPTSP atau melalui telepon dan WhatsApp. Tim konsultan kami siap membantu memberikan informasi lengkap mengenai jenis perizinan, persyaratan, prosedur, dan estimasi waktu penyelesaian.</p>',
                'image' => 'https://images.unsplash.com/photo-1553877522-43269d4ea984?w=800&h=600&fit=crop',
                'category' => 'Pelayanan',
                'author' => 'Admin',
                'published_at' => now()->subDays(20),
                'is_active' => true,
                'is_featured' => false,
                'views' => 187
            ],
            [
                'title' => 'Integrasi Data dengan Dukcapil untuk Verifikasi NIK',
                'slug' => 'integrasi-data-dengan-dukcapil-untuk-verifikasi-nik',
                'summary' => 'Sistem perizinan DPMPTSP kini terintegrasi dengan Dukcapil untuk verifikasi NIK secara otomatis.',
                'content' => '<p>Sistem perizinan DPMPTSP Kabupaten Madiun kini terintegrasi dengan Dinas Kependudukan dan Pencatatan Sipil (Dukcapil) untuk verifikasi NIK secara otomatis. Integrasi ini mempercepat proses verifikasi data pemohon dan mengurangi risiko kesalahan data.</p><p>Dengan integrasi ini, pemohon tidak perlu lagi melampirkan fotokopi KTP karena data akan diambil langsung dari database Dukcapil. Hal ini juga meningkatkan keamanan data dan mencegah pemalsuan dokumen.</p>',
                'image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=800&h=600&fit=crop',
                'category' => 'Pengumuman',
                'author' => 'Admin',
                'published_at' => now()->subDays(22),
                'is_active' => true,
                'is_featured' => false,
                'views' => 165
            ],
        ];

        foreach ($newsData as $news) {
            CmsNews::updateOrCreate(
                ['slug' => $news['slug']],
                $news
            );
        }

        $this->command->info('✅ News seeder completed! Created/Updated ' . count($newsData) . ' news items.');
    }
}
