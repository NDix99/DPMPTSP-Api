<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermitTemplate;
use App\Models\Dinas;

class OtherPermitsSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Seeding Other Permit Templates...');

        $dpmptsp = Dinas::where('code', 'DPMPTSP')->first();
        $pupr = Dinas::where('code', 'PUPR')->first();
        $kesehatan = Dinas::where('code', 'KESEHATAN')->first();

        $templates = [
            [
                'id' => 3,
                'code' => 'SIUP',
                'name' => 'SIUP - Surat Izin Usaha Perdagangan',
                'dinas_id' => $dpmptsp->id,
                'category' => 'Izin Usaha',
                'blade_template_name' => 'permits.siup',
                'description' => 'Surat izin untuk menjalankan usaha perdagangan',
                'required_documents' => ['KTP', 'NPWP', 'Akta Pendirian', 'Domisili Usaha'],
                'form_fields' => [
                    'title' => 'Form Permohonan SIUP',
                    'sections' => [[
                        'id' => 'section-1',
                        'title' => 'Data Perusahaan',
                        'order' => 1,
                        'fields' => [
                            ['name' => 'nama_perusahaan', 'label' => 'Nama Perusahaan', 'type' => 'text', 'required' => true],
                            ['name' => 'bentuk_usaha', 'label' => 'Bentuk Usaha', 'type' => 'select', 'options' => ['PT', 'CV', 'Firma', 'Koperasi'], 'required' => true],
                            ['name' => 'alamat_perusahaan', 'label' => 'Alamat Perusahaan', 'type' => 'textarea', 'required' => true],
                            ['name' => 'bidang_usaha', 'label' => 'Bidang Usaha', 'type' => 'text', 'required' => true],
                            ['name' => 'modal_usaha', 'label' => 'Modal Usaha (Rp)', 'type' => 'number', 'required' => true],
                        ]
                    ]]
                ],
                'estimated_days' => 7,
                'order' => 3,
            ],
            [
                'id' => 4,
                'code' => 'TDP',
                'name' => 'TDP - Tanda Daftar Perusahaan',
                'dinas_id' => $dpmptsp->id,
                'category' => 'Izin Usaha',
                'blade_template_name' => 'permits.tdp',
                'description' => 'Tanda daftar perusahaan untuk badan usaha',
                'required_documents' => ['KTP', 'NPWP', 'Akta Pendirian', 'SK Kemenkumham'],
                'form_fields' => [
                    'title' => 'Form Permohonan TDP',
                    'sections' => [[
                        'id' => 'section-1',
                        'title' => 'Data Perusahaan',
                        'order' => 1,
                        'fields' => [
                            ['name' => 'nama_perusahaan', 'label' => 'Nama Perusahaan', 'type' => 'text', 'required' => true],
                            ['name' => 'npwp', 'label' => 'NPWP Perusahaan', 'type' => 'text', 'required' => true],
                            ['name' => 'alamat_perusahaan', 'label' => 'Alamat Perusahaan', 'type' => 'textarea', 'required' => true],
                        ]
                    ]]
                ],
                'estimated_days' => 5,
                'order' => 4,
            ],
            [
                'id' => 5,
                'code' => 'IMB',
                'name' => 'IMB - Izin Mendirikan Bangunan',
                'dinas_id' => $pupr->id,
                'category' => 'Izin Mendirikan Bangunan',
                'blade_template_name' => 'permits.imb',
                'description' => 'Izin untuk mendirikan bangunan',
                'required_documents' => ['KTP', 'Sertifikat Tanah', 'Gambar Rencana', 'PBB'],
                'form_fields' => [
                    'title' => 'Form Permohonan IMB',
                    'sections' => [[
                        'id' => 'section-1',
                        'title' => 'Data Bangunan',
                        'order' => 1,
                        'fields' => [
                            ['name' => 'jenis_bangunan', 'label' => 'Jenis Bangunan', 'type' => 'select', 'options' => ['Rumah Tinggal', 'Ruko', 'Gedung', 'Pabrik'], 'required' => true],
                            ['name' => 'luas_tanah', 'label' => 'Luas Tanah (m²)', 'type' => 'number', 'required' => true],
                            ['name' => 'luas_bangunan', 'label' => 'Luas Bangunan (m²)', 'type' => 'number', 'required' => true],
                            ['name' => 'alamat_bangunan', 'label' => 'Alamat Bangunan', 'type' => 'textarea', 'required' => true],
                        ]
                    ]]
                ],
                'estimated_days' => 14,
                'order' => 5,
            ],
            [
                'id' => 6,
                'code' => 'HO',
                'name' => 'HO - Izin Gangguan',
                'dinas_id' => $kesehatan->id,
                'category' => 'Izin Gangguan (HO)',
                'blade_template_name' => 'permits.ho',
                'description' => 'Izin gangguan untuk usaha yang berpotensi mengganggu lingkungan',
                'required_documents' => ['KTP', 'NPWP', 'Surat Pernyataan', 'Denah Lokasi'],
                'form_fields' => [
                    'title' => 'Form Permohonan HO',
                    'sections' => [[
                        'id' => 'section-1',
                        'title' => 'Data Usaha',
                        'order' => 1,
                        'fields' => [
                            ['name' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text', 'required' => true],
                            ['name' => 'jenis_kegiatan', 'label' => 'Jenis Kegiatan', 'type' => 'select', 'options' => ['Industri', 'Perdagangan', 'Jasa'], 'required' => true],
                            ['name' => 'alamat_usaha', 'label' => 'Alamat Usaha', 'type' => 'textarea', 'required' => true],
                        ]
                    ]]
                ],
                'estimated_days' => 10,
                'order' => 6,
            ],
            [
                'id' => 7,
                'code' => 'SITU',
                'name' => 'SITU - Surat Izin Tempat Usaha',
                'dinas_id' => $dpmptsp->id,
                'category' => 'Izin Usaha',
                'blade_template_name' => 'permits.situ',
                'description' => 'Surat izin untuk tempat usaha',
                'required_documents' => ['KTP', 'NPWP', 'Surat Sewa/Milik', 'Denah Lokasi'],
                'form_fields' => [
                    'title' => 'Form Permohonan SITU',
                    'sections' => [[
                        'id' => 'section-1',
                        'title' => 'Data Tempat Usaha',
                        'order' => 1,
                        'fields' => [
                            ['name' => 'nama_tempat_usaha', 'label' => 'Nama Tempat Usaha', 'type' => 'text', 'required' => true],
                            ['name' => 'alamat_usaha', 'label' => 'Alamat Usaha', 'type' => 'textarea', 'required' => true],
                            ['name' => 'luas_tempat', 'label' => 'Luas Tempat (m²)', 'type' => 'number', 'required' => true],
                        ]
                    ]]
                ],
                'estimated_days' => 7,
                'order' => 7,
            ],
            [
                'id' => 8,
                'code' => 'SIUJK',
                'name' => 'SIUJK - Surat Izin Usaha Jasa Konstruksi',
                'dinas_id' => $pupr->id,
                'category' => 'Izin Usaha',
                'blade_template_name' => 'permits.siujk',
                'description' => 'Surat izin untuk usaha jasa konstruksi',
                'required_documents' => ['KTP', 'NPWP', 'Akta Pendirian', 'Sertifikat Keahlian'],
                'form_fields' => [
                    'title' => 'Form Permohonan SIUJK',
                    'sections' => [[
                        'id' => 'section-1',
                        'title' => 'Data Perusahaan Konstruksi',
                        'order' => 1,
                        'fields' => [
                            ['name' => 'nama_perusahaan', 'label' => 'Nama Perusahaan', 'type' => 'text', 'required' => true],
                            ['name' => 'klasifikasi', 'label' => 'Klasifikasi Usaha', 'type' => 'select', 'options' => ['Kecil', 'Menengah', 'Besar'], 'required' => true],
                            ['name' => 'alamat_perusahaan', 'label' => 'Alamat Perusahaan', 'type' => 'textarea', 'required' => true],
                        ]
                    ]]
                ],
                'estimated_days' => 10,
                'order' => 8,
            ],
        ];

        foreach ($templates as $template) {
            PermitTemplate::updateOrCreate(
                ['code' => $template['code']],
                [
                    'name' => $template['name'],
                    'dinas_id' => $template['dinas_id'],
                    'category' => $template['category'],
                    'blade_template_name' => $template['blade_template_name'],
                    'description' => $template['description'],
                    'required_documents' => json_encode($template['required_documents']),
                    'form_fields' => json_encode($template['form_fields']),
                    'field_mapping' => json_encode([]),
                    'estimated_days' => $template['estimated_days'],
                    'fee' => 0,
                    'is_active' => true,
                    'order' => $template['order'],
                ]
            );
        }

        $this->command->info('✅ Other Permit Templates seeded successfully');
        $this->command->info('   - SIUP (ID: 3)');
        $this->command->info('   - TDP (ID: 4)');
        $this->command->info('   - IMB (ID: 5)');
        $this->command->info('   - HO (ID: 6)');
        $this->command->info('   - SITU (ID: 7)');
        $this->command->info('   - SIUJK (ID: 8)');
    }
}
