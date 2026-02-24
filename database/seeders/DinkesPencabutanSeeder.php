<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermitTemplate;
use App\Models\Dinas;

class DinkesPencabutanSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Seeding Dinkes Pencabutan Perijinan Template...');

        $kesehatan = Dinas::where('code', 'KESEHATAN')->first();
        if (!$kesehatan) {
            $kesehatan = Dinas::create([
                'name' => 'Dinas Kesehatan',
                'code' => 'KESEHATAN',
                'description' => 'Dinas Kesehatan Kabupaten Madiun',
            ]);
        }

        $formFields = $this->getFormSchema();

        PermitTemplate::updateOrCreate(
            ['code' => 'DINKES-PENCABUTAN'],
            [
                'name' => 'Pencabutan Izin Praktek SIP/SIPA',
                'dinas_id' => $kesehatan->id,
                'description' => 'Permohonan Pencabutan Surat Izin Praktek (SIP) atau Surat Izin Praktek Apoteker (SIPA)',
                'category' => 'Pencabutan Izin',
                'blade_template_name' => 'permits.dinkes_pencabutan_perijinan',
                'required_documents' => json_encode([
                    'Surat Permohonan Pencabutan Bermaterai Rp. 10.000',
                    'Surat Pengunduran dari Fasyankes Bermaterai Rp. 10.000',
                    'Izin Asli (SIP/SIPA)',
                    'Rekomendasi dari Dinkes',
                    'KTP Pemohon',
                    'Foto Copy SIPA/SIP yang akan dicabut'
                ]),
                'form_fields' => json_encode($formFields),
                'field_mapping' => json_encode([]),
                'estimated_days' => 7,
                'fee' => 0,
                'is_active' => true,
                'order' => 9,
            ]
        );

        $this->command->info('✅ Dinkes Pencabutan Perijinan Template seeded successfully');
    }

    private function getFormSchema(): array
    {
        return [
            'title' => 'Form Pencabutan Izin Praktek SIP/SIPA',
            'hasFileUpload' => true,
            'variables' => [
                // Data Pemohon (User fills)
                'nama_pemohon' => ['type' => 'text', 'label' => 'Nama Lengkap Pemohon', 'required' => true, 'visibility' => 'user'],
                'alamat_pemohon' => ['type' => 'text', 'label' => 'Alamat Pemohon', 'required' => true, 'visibility' => 'user'],
                'nomor_telepon' => ['type' => 'text', 'label' => 'Nomor Telepon', 'required' => true, 'visibility' => 'user'],
                'email' => ['type' => 'email', 'label' => 'Email', 'required' => true, 'visibility' => 'user'],
                
                // Data Izin yang Akan Dicabut (User fills)
                'nomor_sipa' => ['type' => 'text', 'label' => 'Nomor SIPA/SIP', 'required' => true, 'visibility' => 'user'],
                'tempat_praktek' => ['type' => 'text', 'label' => 'Nama Tempat Praktek', 'required' => true, 'visibility' => 'user'],
                'alamat_tempat_praktek' => ['type' => 'text', 'label' => 'Alamat Tempat Praktek', 'required' => true, 'visibility' => 'user'],
                'alasan_pencabutan' => ['type' => 'textarea', 'label' => 'Alasan Pencabutan', 'required' => true, 'visibility' => 'user'],
                
                // Checklist Persyaratan (User fills)
                'persyaratan_1' => ['type' => 'select', 'label' => 'Surat Permohonan Bermaterai', 'options' => ['ada', 'tidak'], 'required' => true, 'visibility' => 'user'],
                'keterangan_1' => ['type' => 'text', 'label' => 'Keterangan Persyaratan 1', 'required' => false, 'visibility' => 'user'],
                
                'persyaratan_2' => ['type' => 'select', 'label' => 'Surat Pengunduran dari Fasyankes', 'options' => ['ada', 'tidak'], 'required' => true, 'visibility' => 'user'],
                'keterangan_2' => ['type' => 'text', 'label' => 'Keterangan Persyaratan 2', 'required' => false, 'visibility' => 'user'],
                
                'persyaratan_3' => ['type' => 'select', 'label' => 'Izin Asli', 'options' => ['ada', 'tidak'], 'required' => true, 'visibility' => 'user'],
                'keterangan_3' => ['type' => 'text', 'label' => 'Keterangan Persyaratan 3', 'required' => false, 'visibility' => 'user'],
                
                'persyaratan_4' => ['type' => 'select', 'label' => 'Rekomendasi dari Dinkes', 'options' => ['ada', 'tidak'], 'required' => false, 'visibility' => 'user'],
                'keterangan_4' => ['type' => 'text', 'label' => 'Keterangan Persyaratan 4', 'required' => false, 'visibility' => 'user'],
                
                'tanggal_pengajuan' => ['type' => 'date', 'label' => 'Tanggal Pengajuan', 'required' => true, 'visibility' => 'user'],
                
                // Data Verifikasi (Verifikator fills)
                'nomor_rekomendasi_dinkes' => ['type' => 'text', 'label' => 'Nomor Rekomendasi Dinkes', 'required' => false, 'visibility' => 'verifikator'],
                'tanggal_rekomendasi_dinkes' => ['type' => 'date', 'label' => 'Tanggal Rekomendasi Dinkes', 'required' => false, 'visibility' => 'verifikator'],
                'catatan_verifikator' => ['type' => 'textarea', 'label' => 'Catatan Verifikator', 'required' => false, 'visibility' => 'verifikator'],
                'status_kelengkapan' => ['type' => 'select', 'label' => 'Status Kelengkapan', 'options' => ['lengkap', 'tidak_lengkap'], 'required' => false, 'visibility' => 'verifikator'],
                
                // Data Surat (Admin/System fills)
                'nomor_surat' => ['type' => 'text', 'label' => 'Nomor Surat Pencabutan', 'required' => false, 'visibility' => 'admin'],
                'tanggal_terbit' => ['type' => 'date', 'label' => 'Tanggal Terbit Surat', 'required' => false, 'visibility' => 'admin'],
                'nama_kepala_dinas' => ['type' => 'text', 'label' => 'Nama Kepala Dinas', 'required' => false, 'visibility' => 'admin'],
                'nip_kepala_dinas' => ['type' => 'text', 'label' => 'NIP Kepala Dinas', 'required' => false, 'visibility' => 'admin'],
                
                // TTE & Assets
                'qr_code_tte' => ['type' => 'image', 'label' => 'QR Code TTE', 'required' => false, 'visibility' => 'admin'],
                'logo_dinas' => ['type' => 'image', 'label' => 'Logo Dinas', 'required' => false, 'visibility' => 'admin'],
                'footer_tte' => ['type' => 'image', 'label' => 'Footer TTE', 'required' => false, 'visibility' => 'admin'],
            ],
            'sections' => [
                [
                    'id' => 'section-1',
                    'title' => 'Data Pemohon',
                    'description' => 'Informasi identitas pemohon pencabutan izin',
                    'order' => 1,
                    'visibleToRoles' => ['USER'],
                    'fields' => [
                        ['id' => 'nama_pemohon', 'name' => 'nama_pemohon', 'label' => 'Nama Lengkap Pemohon', 'type' => 'text', 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'alamat_pemohon', 'name' => 'alamat_pemohon', 'label' => 'Alamat Pemohon', 'type' => 'textarea', 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 2],
                        ['id' => 'nomor_telepon', 'name' => 'nomor_telepon', 'label' => 'Nomor Telepon', 'type' => 'text', 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'email', 'name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                    ]
                ],
                [
                    'id' => 'section-2',
                    'title' => 'Data Izin yang Akan Dicabut',
                    'description' => 'Informasi izin praktek yang akan dicabut',
                    'order' => 2,
                    'visibleToRoles' => ['USER'],
                    'fields' => [
                        ['id' => 'nomor_sipa', 'name' => 'nomor_sipa', 'label' => 'Nomor SIPA/SIP', 'type' => 'text', 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'tempat_praktek', 'name' => 'tempat_praktek', 'label' => 'Nama Tempat Praktek', 'type' => 'text', 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'alamat_tempat_praktek', 'name' => 'alamat_tempat_praktek', 'label' => 'Alamat Tempat Praktek', 'type' => 'textarea', 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 2],
                        ['id' => 'alasan_pencabutan', 'name' => 'alasan_pencabutan', 'label' => 'Alasan Pencabutan', 'type' => 'textarea', 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 2, 'placeholder' => 'Jelaskan alasan mengapa izin praktek akan dicabut'],
                        ['id' => 'tanggal_pengajuan', 'name' => 'tanggal_pengajuan', 'label' => 'Tanggal Pengajuan', 'type' => 'date', 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                    ]
                ],
                [
                    'id' => 'section-3',
                    'title' => 'Checklist Persyaratan',
                    'description' => 'Kelengkapan dokumen persyaratan pencabutan izin',
                    'order' => 3,
                    'visibleToRoles' => ['USER'],
                    'fields' => [
                        ['id' => 'persyaratan_1', 'name' => 'persyaratan_1', 'label' => 'Surat Permohonan Pencabutan Bermaterai Rp. 10.000', 'type' => 'select', 'options' => ['ada', 'tidak'], 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'keterangan_1', 'name' => 'keterangan_1', 'label' => 'Keterangan', 'type' => 'text', 'required' => false, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'persyaratan_2', 'name' => 'persyaratan_2', 'label' => 'Surat Pengunduran dari Fasyankes Bermaterai Rp. 10.000', 'type' => 'select', 'options' => ['ada', 'tidak'], 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'keterangan_2', 'name' => 'keterangan_2', 'label' => 'Keterangan', 'type' => 'text', 'required' => false, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'persyaratan_3', 'name' => 'persyaratan_3', 'label' => 'Melampirkan Izin Asli', 'type' => 'select', 'options' => ['ada', 'tidak'], 'required' => true, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'keterangan_3', 'name' => 'keterangan_3', 'label' => 'Keterangan', 'type' => 'text', 'required' => false, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                        ['id' => 'persyaratan_4', 'name' => 'persyaratan_4', 'label' => 'Rekomendasi dari Dinkes', 'type' => 'select', 'options' => ['ada', 'tidak'], 'required' => false, 'visibleToRoles' => ['USER'], 'columnSpan' => 1, 'helpText' => 'Akan diisi oleh verifikator'],
                        ['id' => 'keterangan_4', 'name' => 'keterangan_4', 'label' => 'Keterangan', 'type' => 'text', 'required' => false, 'visibleToRoles' => ['USER'], 'columnSpan' => 1],
                    ]
                ],
                [
                    'id' => 'section-4',
                    'title' => 'Verifikasi Dinkes',
                    'description' => 'Data verifikasi dari Dinas Kesehatan (Diisi oleh Verifikator)',
                    'order' => 4,
                    'visibleToRoles' => ['VERIFIKATOR', 'ADMIN'],
                    'fields' => [
                        ['id' => 'nomor_rekomendasi_dinkes', 'name' => 'nomor_rekomendasi_dinkes', 'label' => 'Nomor Rekomendasi Dinkes', 'type' => 'text', 'required' => false, 'visibleToRoles' => ['VERIFIKATOR', 'ADMIN'], 'columnSpan' => 1, 'placeholder' => 'Contoh: 441.7/9656/402.102/2025'],
                        ['id' => 'tanggal_rekomendasi_dinkes', 'name' => 'tanggal_rekomendasi_dinkes', 'label' => 'Tanggal Rekomendasi Dinkes', 'type' => 'date', 'required' => false, 'visibleToRoles' => ['VERIFIKATOR', 'ADMIN'], 'columnSpan' => 1],
                        ['id' => 'status_kelengkapan', 'name' => 'status_kelengkapan', 'label' => 'Status Kelengkapan Berkas', 'type' => 'select', 'options' => ['lengkap', 'tidak_lengkap'], 'required' => false, 'visibleToRoles' => ['VERIFIKATOR', 'ADMIN'], 'columnSpan' => 1],
                        ['id' => 'catatan_verifikator', 'name' => 'catatan_verifikator', 'label' => 'Catatan Verifikator', 'type' => 'textarea', 'required' => false, 'visibleToRoles' => ['VERIFIKATOR', 'ADMIN'], 'columnSpan' => 2, 'placeholder' => 'Catatan tambahan dari verifikator'],
                    ]
                ],
                [
                    'id' => 'section-5',
                    'title' => 'Data Surat Pencabutan',
                    'description' => 'Informasi surat pencabutan (Diisi oleh Admin)',
                    'order' => 5,
                    'visibleToRoles' => ['ADMIN'],
                    'fields' => [
                        ['id' => 'nomor_surat', 'name' => 'nomor_surat', 'label' => 'Nomor Surat Pencabutan', 'type' => 'text', 'required' => false, 'visibleToRoles' => ['ADMIN'], 'columnSpan' => 1, 'placeholder' => 'Contoh: 441.7/____/402.106/2025'],
                        ['id' => 'tanggal_terbit', 'name' => 'tanggal_terbit', 'label' => 'Tanggal Terbit Surat', 'type' => 'date', 'required' => false, 'visibleToRoles' => ['ADMIN'], 'columnSpan' => 1],
                        ['id' => 'nama_kepala_dinas', 'name' => 'nama_kepala_dinas', 'label' => 'Nama Kepala Dinas', 'type' => 'text', 'required' => false, 'visibleToRoles' => ['ADMIN'], 'columnSpan' => 1],
                        ['id' => 'nip_kepala_dinas', 'name' => 'nip_kepala_dinas', 'label' => 'NIP Kepala Dinas', 'type' => 'text', 'required' => false, 'visibleToRoles' => ['ADMIN'], 'columnSpan' => 1],
                    ]
                ],
            ]
        ];
    }
}
