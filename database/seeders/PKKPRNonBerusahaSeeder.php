<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermitTemplate;
use App\Models\Dinas;

class PKKPRNonBerusahaSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Seeding PKKPR Non-Berusaha Template...');

        $dinas = Dinas::where('code', 'PUPR')->first();

        PermitTemplate::updateOrCreate(
            ['code' => 'PKKPR-NONBERUSAHA'],
            [
                'name' => 'PKKPR Non Berusaha (Perumahan)',
                'dinas_id' => $dinas->id,
                'description' => 'Persetujuan Kesesuaian Kegiatan Pemanfaatan Ruang untuk Kegiatan Non Berusaha (Perumahan)',
                'category' => 'Izin Mendirikan Bangunan',
                'blade_template_name' => 'permits.pkkpr_nonberusaha',
                'required_documents' => json_encode([
                    'KTP Pemohon',
                    'Surat Pernyataan Kepemilikan/Penguasaan Tanah',
                    'Gambar Situasi/Denah Lokasi',
                    'Rencana Teknis Bangunan',
                    'IMB (jika ada)'
                ]),
                'form_fields' => json_encode($this->getFormSchema()),
                'field_mapping' => json_encode([]),
                'estimated_days' => 14,
                'fee' => 0,
                'is_active' => true,
                'order' => 2,
            ]
        );

        $this->command->info('✅ PKKPR Non-Berusaha Template seeded successfully');
    }

    private function getFormSchema(): array
    {
        // COPIED FROM: dpmptsp-referensi/prisma/seeds/pkkpr-non-berusaha-form.ts
        // Struktur form LENGKAP sesuai referensi
        return [
            'title' => 'Form PKKPR Non Berusaha (Perumahan)',
            'hasFileUpload' => true,
            'variables' => [
                // Data Pemohon
                'nama_pemohon' => ['type' => 'text', 'label' => 'Nama Pemohon', 'required' => true],
                'nomor_ktp' => ['type' => 'text', 'label' => 'NIK/KTP', 'required' => true],
                'nomor_npwp' => ['type' => 'text', 'label' => 'NPWP', 'required' => false],
                'alamat_pemohon' => ['type' => 'text', 'label' => 'Alamat Pemohon', 'required' => true],
                'nomor_telepon' => ['type' => 'text', 'label' => 'No. Telepon', 'required' => true],
                'email' => ['type' => 'email', 'label' => 'E-mail', 'required' => true],
                
                // Alamat Pemohon - field alamat_pemohon (type: address_madiun)
                'alamat_pemohon_detail' => ['type' => 'text', 'label' => 'Detail Alamat Pemohon', 'required' => false],
                'alamat_pemohon_kecamatan' => ['type' => 'text', 'label' => 'Kecamatan Pemohon', 'required' => false],
                'alamat_pemohon_kelurahan' => ['type' => 'text', 'label' => 'Kelurahan Pemohon', 'required' => false],
                'alamat_pemohon_kabupaten' => ['type' => 'text', 'label' => 'Kabupaten Pemohon', 'required' => false],
                'alamat_pemohon_provinsi' => ['type' => 'text', 'label' => 'Provinsi Pemohon', 'required' => false],
                'alamat_pemohon_lengkap' => ['type' => 'text', 'label' => 'Alamat Pemohon Lengkap', 'required' => false],
                'alamat_pemohon_rt' => ['type' => 'text', 'label' => 'RT Pemohon', 'required' => false],
                'alamat_pemohon_rw' => ['type' => 'text', 'label' => 'RW Pemohon', 'required' => false],
                
                // Data Bangunan
                'jenis_bangunan' => ['type' => 'text', 'label' => 'Jenis Bangunan', 'required' => true],
                'fungsi_bangunan' => ['type' => 'text', 'label' => 'Fungsi Bangunan', 'required' => true],
                'jenis_kegiatan' => ['type' => 'text', 'label' => 'Jenis Kegiatan', 'required' => true],
                
                // Lokasi Kegiatan - field alamat (type: address_madiun)
                'alamat' => ['type' => 'text', 'label' => 'Alamat Lokasi', 'required' => true],
                'alamat_detail' => ['type' => 'text', 'label' => 'Detail Alamat Lokasi', 'required' => false],
                'alamat_kecamatan' => ['type' => 'text', 'label' => 'Kecamatan Lokasi', 'required' => false],
                'alamat_kelurahan' => ['type' => 'text', 'label' => 'Kelurahan Lokasi', 'required' => false],
                'alamat_kabupaten' => ['type' => 'text', 'label' => 'Kabupaten Lokasi', 'required' => false],
                'alamat_provinsi' => ['type' => 'text', 'label' => 'Provinsi Lokasi', 'required' => false],
                'alamat_lengkap' => ['type' => 'text', 'label' => 'Alamat Lokasi Lengkap', 'required' => false],
                'alamat_rt' => ['type' => 'text', 'label' => 'RT Lokasi', 'required' => false],
                'alamat_rw' => ['type' => 'text', 'label' => 'RW Lokasi', 'required' => false],
                
                // Legacy variables (untuk backward compatibility)
                'kelurahan' => ['type' => 'text', 'label' => 'Desa/Kelurahan', 'required' => false],
                'kecamatan' => ['type' => 'text', 'label' => 'Kecamatan', 'required' => false],
                'kabupaten' => ['type' => 'text', 'label' => 'Kabupaten', 'required' => false],
                'provinsi' => ['type' => 'text', 'label' => 'Provinsi', 'required' => false],
                
                'koordinat_geografis' => ['type' => 'text', 'label' => 'Koordinat Geografis', 'required' => true],
                'koordinat_batas' => ['type' => 'array', 'label' => 'Koordinat Batas Bidang', 'required' => false],
                'luas_tanah' => ['type' => 'number', 'label' => 'Luas Tanah (m²)', 'required' => true],
                'luas_bangunan' => ['type' => 'number', 'label' => 'Luas Bangunan (m²)', 'required' => true],
                'jumlah_lantai' => ['type' => 'number', 'label' => 'Jumlah Lantai', 'required' => true],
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
                    'title' => 'Data Pemohon',
                    'description' => 'Informasi identitas pemohon',
                    'order' => 1,
                    'fields' => [
                        ['name' => 'nama_pemohon', 'label' => 'Nama Lengkap Pemohon', 'type' => 'text', 'required' => true],
                        ['name' => 'nomor_ktp', 'label' => 'NIK/KTP', 'type' => 'text', 'required' => true],
                        ['name' => 'alamat_pemohon', 'label' => 'Alamat Pemohon', 'type' => 'address_madiun', 'required' => true],
                        ['name' => 'nomor_telepon', 'label' => 'No. Telepon', 'type' => 'text', 'required' => true],
                        ['name' => 'email', 'label' => 'E-mail', 'type' => 'email', 'required' => true],
                    ]
                ],
                [
                    'id' => 'section-2',
                    'title' => 'Data Bangunan',
                    'description' => 'Informasi bangunan yang akan dibangun',
                    'order' => 2,
                    'fields' => [
                        ['name' => 'jenis_bangunan', 'label' => 'Jenis Bangunan', 'type' => 'select', 'options' => ['Rumah Tinggal', 'Ruko', 'Gudang'], 'required' => true],
                        ['name' => 'fungsi_bangunan', 'label' => 'Fungsi Bangunan', 'type' => 'text', 'required' => true],
                        ['name' => 'luas_tanah', 'label' => 'Luas Tanah (m²)', 'type' => 'number', 'required' => true],
                        ['name' => 'luas_bangunan', 'label' => 'Luas Bangunan (m²)', 'type' => 'number', 'required' => true],
                        ['name' => 'jumlah_lantai', 'label' => 'Jumlah Lantai', 'type' => 'number', 'required' => true],
                    ]
                ],
                [
                    'id' => 'section-3',
                    'title' => 'Lokasi Kegiatan',
                    'description' => 'Informasi lokasi kegiatan',
                    'order' => 3,
                    'fields' => [
                        ['name' => 'alamat', 'label' => 'Alamat Lokasi', 'type' => 'address_madiun', 'required' => true],
                        ['name' => 'koordinat_geografis', 'label' => 'Koordinat Geografis', 'type' => 'text', 'required' => true],
                        ['name' => 'rencana_teknis', 'label' => 'Rencana Teknis Bangunan', 'type' => 'textarea', 'required' => true],
                    ]
                ],
            ]
        ];
    }
}
