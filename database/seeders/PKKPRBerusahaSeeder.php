<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermitTemplate;
use App\Models\Dinas;

class PKKPRBerusahaSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Seeding PKKPR Berusaha Template...');

        $dinas = Dinas::where('code', 'PUPR')->first();
        if (!$dinas) {
            $dinas = Dinas::create([
                'name' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'code' => 'PUPR',
                'description' => 'Dinas PUPR Kabupaten Madiun',
            ]);
        }

        $formFields = $this->getFormSchema();

        PermitTemplate::updateOrCreate(
            ['code' => 'PKKPR-BERUSAHA'],
            [
                'name' => 'PKKPR Berusaha (UMK)',
                'dinas_id' => $dinas->id,
                'description' => 'Persetujuan Kesesuaian Kegiatan Pemanfaatan Ruang untuk Kegiatan Berusaha UMK',
                'category' => 'Izin Mendirikan Bangunan',
                'blade_template_name' => 'permits.pkkpr_berusaha',
                'required_documents' => json_encode([
                    'KTP Pemohon',
                    'NPWP',
                    'Surat Pernyataan Kepemilikan/Penguasaan Tanah',
                    'Gambar Situasi/Denah Lokasi',
                    'Rencana Teknis Bangunan'
                ]),
                'form_fields' => json_encode($formFields),
                'field_mapping' => json_encode([]),
                'estimated_days' => 14,
                'fee' => 0,
                'is_active' => true,
                'order' => 1,
            ]
        );

        $this->command->info('✅ PKKPR Berusaha Template seeded successfully');
    }

    private function getFormSchema(): array
    {
        // COPIED FROM: dpmptsp-referensi/prisma/seeds/pkkpr-berusaha-form.ts
        // Struktur form LENGKAP sesuai referensi
        return [
            'title' => 'Form PKKPR Berusaha (UMK)',
            'hasFileUpload' => true,
            'variables' => [
                // Data Pelaku Usaha
                'nama_pelaku_usaha' => ['type' => 'text', 'label' => 'Nama Pelaku Usaha', 'required' => true],
                'nomor_npwp' => ['type' => 'text', 'label' => 'NPWP', 'required' => true],
                'alamat_usaha' => ['type' => 'text', 'label' => 'Alamat Kantor', 'required' => true],
                'nomor_telepon' => ['type' => 'text', 'label' => 'No. Telepon', 'required' => true],
                'email' => ['type' => 'email', 'label' => 'E-mail', 'required' => true],
                
                // Data Usaha
                'status_penanaman_modal' => ['type' => 'text', 'label' => 'Status Penanaman Modal', 'required' => true],
                'kode_klasifikasi' => ['type' => 'text', 'label' => 'Kode KBLI', 'required' => true],
                'judul_kbli' => ['type' => 'text', 'label' => 'Judul KBLI', 'required' => true],
                'skala_usaha' => ['type' => 'text', 'label' => 'Skala Usaha', 'required' => true],
                
                // Lokasi Usaha - field alamat (type: address_madiun)
                'alamat' => ['type' => 'text', 'label' => 'Alamat Lokasi', 'required' => true],
                'alamat_detail' => ['type' => 'text', 'label' => 'Detail Alamat Lokasi', 'required' => false],
                'alamat_kecamatan' => ['type' => 'text', 'label' => 'Kecamatan Lokasi', 'required' => false],
                'alamat_kelurahan' => ['type' => 'text', 'label' => 'Kelurahan Lokasi', 'required' => false],
                'alamat_kabupaten' => ['type' => 'text', 'label' => 'Kabupaten Lokasi', 'required' => false],
                'alamat_provinsi' => ['type' => 'text', 'label' => 'Provinsi Lokasi', 'required' => false],
                'alamat_lengkap' => ['type' => 'text', 'label' => 'Alamat Lokasi Lengkap', 'required' => false],
                'alamat_rt' => ['type' => 'text', 'label' => 'RT Lokasi', 'required' => false],
                'alamat_rw' => ['type' => 'text', 'label' => 'RW Lokasi', 'required' => false],
                
                // Alamat Kantor - field alamat_usaha (type: address_madiun)
                'alamat_usaha_detail' => ['type' => 'text', 'label' => 'Detail Alamat Kantor', 'required' => false],
                'alamat_usaha_kecamatan' => ['type' => 'text', 'label' => 'Kecamatan Kantor', 'required' => false],
                'alamat_usaha_kelurahan' => ['type' => 'text', 'label' => 'Kelurahan Kantor', 'required' => false],
                'alamat_usaha_kabupaten' => ['type' => 'text', 'label' => 'Kabupaten Kantor', 'required' => false],
                'alamat_usaha_provinsi' => ['type' => 'text', 'label' => 'Provinsi Kantor', 'required' => false],
                'alamat_usaha_lengkap' => ['type' => 'text', 'label' => 'Alamat Kantor Lengkap', 'required' => false],
                'alamat_usaha_rt' => ['type' => 'text', 'label' => 'RT Kantor', 'required' => false],
                'alamat_usaha_rw' => ['type' => 'text', 'label' => 'RW Kantor', 'required' => false],
                
                // Legacy variables (untuk backward compatibility)
                'kelurahan' => ['type' => 'text', 'label' => 'Desa/Kelurahan', 'required' => false],
                'kecamatan' => ['type' => 'text', 'label' => 'Kecamatan', 'required' => false],
                'kabupaten' => ['type' => 'text', 'label' => 'Kabupaten', 'required' => false],
                'provinsi' => ['type' => 'text', 'label' => 'Provinsi', 'required' => false],
                
                'koordinat_geografis' => ['type' => 'text', 'label' => 'Koordinat Geografis', 'required' => true],
                'koordinat_batas' => ['type' => 'array', 'label' => 'Koordinat Batas Bidang', 'required' => true],
                'luas_tanah' => ['type' => 'number', 'label' => 'Luas Tanah (m²)', 'required' => true],
                'rencana_teknis' => ['type' => 'text', 'label' => 'Rencana Teknis Bangunan', 'required' => true],
                'application_number' => ['type' => 'text', 'label' => 'Nomor Permohonan', 'required' => true],
                'tanggal_terbit' => ['type' => 'date', 'label' => 'Tanggal Terbit', 'required' => true],
                'nomor_surat' => ['type' => 'text', 'label' => 'Nomor Surat', 'required' => false],
                
                // Peta Variables (untuk Verifikator/Admin)
                'peta_lokasi_1' => ['type' => 'image', 'label' => 'Peta Lokasi 1', 'required' => false],
                'peta_lokasi_2' => ['type' => 'image', 'label' => 'Peta Lokasi 2', 'required' => false],
                'peta_keterangan_letak' => ['type' => 'image', 'label' => 'Peta Keterangan Letak Bidang', 'required' => false],
                'peta_koordinat_batas' => ['type' => 'image', 'label' => 'Peta Koordinat Batas', 'required' => false],
                
                // Data Persetujuan (untuk Admin/Verifikator)
                'luas_tanah_disetujui' => ['type' => 'number', 'label' => 'Luas Tanah Disetujui (m²)', 'required' => false],
                'jenis_peruntukan' => ['type' => 'text', 'label' => 'Jenis Peruntukan Pemanfaatan Ruang', 'required' => false],
                'kode_klasifikasi_disetujui' => ['type' => 'text', 'label' => 'Kode KBLI Disetujui', 'required' => false],
                'judul_kbli_disetujui' => ['type' => 'text', 'label' => 'Judul KBLI Disetujui', 'required' => false],
                'koefisien_dasar_bangunan' => ['type' => 'number', 'label' => 'KDB Maksimum (%)', 'required' => false],
                'koefisien_lantai_bangunan' => ['type' => 'number', 'label' => 'KLB Maksimum (%)', 'required' => false],
                
                // TTE & Koordinat
                'qr_code_tte' => ['type' => 'image', 'label' => 'QR Code TTE', 'required' => false],
                'tabel_koordinat' => ['type' => 'text', 'label' => 'Tabel Koordinat HTML', 'required' => false],
                
                // Admin Variables
                'catatan_admin' => ['type' => 'text', 'label' => 'Catatan Admin', 'required' => false],
                'status_kelengkapan' => ['type' => 'text', 'label' => 'Status Kelengkapan', 'required' => false],
            ],
            'sections' => [
                [
                    'id' => 'section-1',
                    'title' => 'Data Pelaku Usaha',
                    'description' => 'Informasi identitas pelaku usaha',
                    'order' => 1,
                    'fields' => [
                        ['name' => 'nama_pelaku_usaha', 'label' => 'Nama Pelaku Usaha', 'type' => 'text', 'required' => true],
                        ['name' => 'nomor_npwp', 'label' => 'NPWP', 'type' => 'text', 'required' => true],
                        ['name' => 'alamat_usaha', 'label' => 'Alamat Kantor', 'type' => 'address_madiun', 'required' => true],
                        ['name' => 'nomor_telepon', 'label' => 'No. Telepon', 'type' => 'text', 'required' => true],
                        ['name' => 'email', 'label' => 'E-mail', 'type' => 'email', 'required' => true],
                    ]
                ],
                [
                    'id' => 'section-2',
                    'title' => 'Data Usaha',
                    'description' => 'Informasi usaha yang dijalankan',
                    'order' => 2,
                    'fields' => [
                        ['name' => 'status_penanaman_modal', 'label' => 'Status Penanaman Modal', 'type' => 'select', 'options' => ['PMDN', 'PMA', 'NON_FASILITAS'], 'required' => true],
                        ['name' => 'kode_klasifikasi', 'label' => 'Kode KBLI', 'type' => 'text', 'required' => true],
                        ['name' => 'judul_kbli', 'label' => 'Judul KBLI', 'type' => 'text', 'required' => true],
                        ['name' => 'skala_usaha', 'label' => 'Skala Usaha', 'type' => 'select', 'options' => ['MIKRO', 'KECIL', 'MENENGAH'], 'required' => true],
                    ]
                ],
                [
                    'id' => 'section-3',
                    'title' => 'Lokasi Usaha',
                    'description' => 'Informasi lokasi kegiatan usaha',
                    'order' => 3,
                    'fields' => [
                        ['name' => 'alamat', 'label' => 'Alamat Lokasi Usaha', 'type' => 'address_madiun', 'required' => true],
                        ['name' => 'koordinat_geografis', 'label' => 'Koordinat Geografis', 'type' => 'text', 'required' => true],
                        ['name' => 'koordinat_batas', 'label' => 'Koordinat Batas Bidang', 'type' => 'array', 'required' => true],
                        ['name' => 'luas_tanah', 'label' => 'Luas Tanah (m²)', 'type' => 'number', 'required' => true],
                        ['name' => 'rencana_teknis', 'label' => 'Rencana Teknis Bangunan', 'type' => 'textarea', 'required' => true],
                    ]
                ],
            ]
        ];
    }
}
