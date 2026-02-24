<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dinas = \App\Models\Dinas::first();
        
        if (!$dinas) {
            $this->command->error('Dinas not found. Please run DinasSeeder first.');
            return;
        }

        // Sample Permit Template: Izin Mendirikan Bangunan (IMB)
        \App\Models\PermitTemplate::updateOrCreate(
            ['code' => 'IMB'],
            [
                'dinas_id' => $dinas->id,
                'name' => 'Izin Mendirikan Bangunan',
                'description' => 'Permohonan izin untuk mendirikan bangunan baru',
                'category' => 'Bangunan',
                'blade_template_name' => 'permits.imb_template',
                'form_fields' => [
                    'fields' => [
                        ['name' => 'nama_pemohon', 'label' => 'Nama Pemohon', 'type' => 'text', 'required' => true],
                        ['name' => 'nik', 'label' => 'NIK', 'type' => 'text', 'required' => true],
                        ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea', 'required' => true],
                        ['name' => 'lokasi_bangunan', 'label' => 'Lokasi Bangunan', 'type' => 'textarea', 'required' => true],
                        ['name' => 'luas_tanah', 'label' => 'Luas Tanah (m²)', 'type' => 'number', 'required' => true],
                        ['name' => 'luas_bangunan', 'label' => 'Luas Bangunan (m²)', 'type' => 'number', 'required' => true],
                    ]
                ],
                'field_mapping' => [
                    'nama_pemohon' => 'applicant_name',
                    'nik' => 'id_number',
                    'alamat' => 'address',
                    'lokasi_bangunan' => 'building_location',
                    'luas_tanah' => 'land_area',
                    'luas_bangunan' => 'building_area',
                ],
                'required_documents' => ['KTP', 'Surat Tanah', 'Denah Bangunan', 'IMB Tetangga'],
                'estimated_days' => 14,
                'fee' => 500000,
                'is_active' => true,
                'order' => 1,
            ]
        );

        $this->command->info('Permit templates seeded successfully.');
    }
}
