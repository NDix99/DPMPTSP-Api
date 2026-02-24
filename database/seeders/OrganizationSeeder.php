<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CmsOrganizationStructure;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        CmsOrganizationStructure::truncate();

        // Kepala Dinas
        CmsOrganizationStructure::create([
            'position' => 'Kepala Dinas',
            'name' => 'Dr. Budi Santoso, M.Si',
            'nip' => '196501011990031001',
            'department' => 'Pimpinan',
            'photo' => null,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Sekretaris
        CmsOrganizationStructure::create([
            'position' => 'Sekretaris',
            'name' => 'Dra. Siti Aminah, M.M',
            'nip' => '196702021991032001',
            'department' => 'Sekretariat',
            'photo' => null,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Kepala Sub Bagian Umum dan Kepegawaian
        CmsOrganizationStructure::create([
            'position' => 'Kepala Sub Bagian Umum dan Kepegawaian',
            'name' => 'Eko Prasetyo, S.Sos',
            'nip' => '197003031992031002',
            'department' => 'Sekretariat',
            'photo' => null,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // Kepala Sub Bagian Keuangan
        CmsOrganizationStructure::create([
            'position' => 'Kepala Sub Bagian Keuangan',
            'name' => 'Fitri Handayani, S.E',
            'nip' => '197104041993032001',
            'department' => 'Sekretariat',
            'photo' => null,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        // Kepala Sub Bagian Perencanaan
        CmsOrganizationStructure::create([
            'position' => 'Kepala Sub Bagian Perencanaan',
            'name' => 'Gunawan Saputra, S.Kom',
            'nip' => '197205051994031001',
            'department' => 'Sekretariat',
            'photo' => null,
            'sort_order' => 5,
            'is_active' => true,
        ]);

        // Kepala Bidang Pelayanan Perizinan
        CmsOrganizationStructure::create([
            'position' => 'Kepala Bidang',
            'name' => 'Ir. Ahmad Fauzi, M.T',
            'nip' => '196806061990031003',
            'department' => 'Pelayanan Perizinan',
            'photo' => null,
            'sort_order' => 6,
            'is_active' => true,
        ]);

        // Kepala Seksi Pelayanan Perizinan Usaha
        CmsOrganizationStructure::create([
            'position' => 'Kepala Seksi Pelayanan Perizinan Usaha',
            'name' => 'Hendra Kusuma, S.T',
            'nip' => '197307071995031001',
            'department' => 'Pelayanan Perizinan',
            'photo' => null,
            'sort_order' => 7,
            'is_active' => true,
        ]);

        // Kepala Seksi Pelayanan Non Perizinan
        CmsOrganizationStructure::create([
            'position' => 'Kepala Seksi Pelayanan Non Perizinan',
            'name' => 'Indah Permata, S.T',
            'nip' => '197408081996032001',
            'department' => 'Pelayanan Perizinan',
            'photo' => null,
            'sort_order' => 8,
            'is_active' => true,
        ]);

        // Kepala Bidang Pengawasan dan Pengendalian
        CmsOrganizationStructure::create([
            'position' => 'Kepala Bidang',
            'name' => 'Drs. Bambang Wijaya, M.Si',
            'nip' => '196909091991031002',
            'department' => 'Pengawasan dan Pengendalian',
            'photo' => null,
            'sort_order' => 9,
            'is_active' => true,
        ]);

        // Kepala Seksi Pengawasan Perizinan
        CmsOrganizationStructure::create([
            'position' => 'Kepala Seksi Pengawasan Perizinan',
            'name' => 'Joko Widodo, S.H',
            'nip' => '197510101997031001',
            'department' => 'Pengawasan dan Pengendalian',
            'photo' => null,
            'sort_order' => 10,
            'is_active' => true,
        ]);

        // Kepala Seksi Pengendalian dan Evaluasi
        CmsOrganizationStructure::create([
            'position' => 'Kepala Seksi Pengendalian dan Evaluasi',
            'name' => 'Kartika Sari, S.H',
            'nip' => '197611111998032001',
            'department' => 'Pengawasan dan Pengendalian',
            'photo' => null,
            'sort_order' => 11,
            'is_active' => true,
        ]);

        // Kepala Bidang Penanaman Modal
        CmsOrganizationStructure::create([
            'position' => 'Kepala Bidang',
            'name' => 'Ir. Dewi Lestari, M.M',
            'nip' => '197012121992032001',
            'department' => 'Penanaman Modal',
            'photo' => null,
            'sort_order' => 12,
            'is_active' => true,
        ]);

        // Kepala Seksi Promosi dan Kerjasama Investasi
        CmsOrganizationStructure::create([
            'position' => 'Kepala Seksi Promosi dan Kerjasama Investasi',
            'name' => 'Lukman Hakim, S.E',
            'nip' => '197701011999031001',
            'department' => 'Penanaman Modal',
            'photo' => null,
            'sort_order' => 13,
            'is_active' => true,
        ]);

        // Kepala Seksi Data dan Informasi Penanaman Modal
        CmsOrganizationStructure::create([
            'position' => 'Kepala Seksi Data dan Informasi Penanaman Modal',
            'name' => 'Maya Anggraini, S.E',
            'nip' => '197802022000032001',
            'department' => 'Penanaman Modal',
            'photo' => null,
            'sort_order' => 14,
            'is_active' => true,
        ]);
    }
}
