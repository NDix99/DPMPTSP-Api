<?php

namespace Database\Seeders;

use App\Models\Dinas;
use App\Models\PermitTemplate;
use Illuminate\Database\Seeder;

class PermitTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create PUPR Dinas
        $pupr = Dinas::firstOrCreate(
            ['code' => '402.115'],
            [
                'name' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'description' => 'Perizinan PKKPR dan pembangunan',
            ]
        );

        // PKKPR Berusaha Form
        PermitTemplate::updateOrCreate(
            ['code' => 'PKKPR-BERUSAHA'],
            [
                'name' => 'PKKPR Berusaha (UMK)',
                'description' => 'Persetujuan Kesesuaian Kegiatan Pemanfaatan Ruang untuk Kegiatan Berusaha UMK',
                'dinas_id' => $pupr->id,
                'category' => 'PKKPR',
                'is_active' => true,
                'estimated_days' => 14,
                'required_documents' => json_encode([
                    'KTP',
                    'NPWP',
                    'Surat Pernyataan',
                    'Peta Lokasi',
                    'Dokumen Pendukung Lainnya'
                ]),
                'form_fields' => json_encode([
                    'title' => 'Form PKKPR Berusaha (UMK)',
                    'sections' => [
                        [
                            'id' => 'section-1',
                            'title' => 'Data Pelaku Usaha',
                            'description' => 'Informasi identitas pelaku usaha',
                            'order' => 1,
                            'visibleToRoles' => ['USER'],
                            'fields' => [
                                [
                                    'id' => 'field-1',
                                    'name' => 'nama_pelaku_usaha',
                                    'label' => 'Nama Pelaku Usaha',
                                    'type' => 'text',
                                    'placeholder' => 'Masukkan nama pelaku usaha',
                                    'required' => true,
                                    'columnSpan' => 2,
                                    'visibleToRoles' => ['USER'],
                                ],
                                [
                                    'id' => 'field-2',
                                    'name' => 'nomor_npwp',
                                    'label' => 'NPWP',
                                    'type' => 'text',
                                    'placeholder' => 'XX.XXX.XXX.X-XXX.XXX',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                ],
                                [
                                    'id' => 'field-3',
                                    'name' => 'alamat_usaha',
                                    'label' => 'Alamat Kantor',
                                    'type' => 'address_madiun',
                                    'placeholder' => 'Pilih kecamatan dan kelurahan',
                                    'required' => true,
                                    'columnSpan' => 2,
                                    'visibleToRoles' => ['USER'],
                                    'helpText' => 'Pilih lokasi kantor di wilayah Kabupaten Madiun',
                                    'addressMadiunConfig' => [
                                        'showRtRw' => true,
                                        'includeKabupaten' => true,
                                    ],
                                ],
                                [
                                    'id' => 'field-4',
                                    'name' => 'nomor_telepon',
                                    'label' => 'No. Telepon',
                                    'type' => 'phone',
                                    'placeholder' => '08xxxxxxxxxx',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                ],
                                [
                                    'id' => 'field-5',
                                    'name' => 'email',
                                    'label' => 'E-mail',
                                    'type' => 'email',
                                    'placeholder' => 'email@example.com',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                ],
                            ],
                        ],
                        [
                            'id' => 'section-2',
                            'title' => 'Data Usaha',
                            'description' => 'Informasi detail usaha',
                            'order' => 2,
                            'visibleToRoles' => ['USER'],
                            'fields' => [
                                [
                                    'id' => 'field-6',
                                    'name' => 'status_penanaman_modal',
                                    'label' => 'Status Penanaman Modal',
                                    'type' => 'select',
                                    'placeholder' => 'Pilih status penanaman modal',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                    'options' => ['PMDN', 'PMA', 'NON_FASILITAS'],
                                ],
                                [
                                    'id' => 'field-7',
                                    'name' => 'kode_klasifikasi',
                                    'label' => 'Kode KBLI',
                                    'type' => 'text',
                                    'placeholder' => 'Contoh: 85142',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                ],
                                [
                                    'id' => 'field-8',
                                    'name' => 'judul_kbli',
                                    'label' => 'Judul KBLI',
                                    'type' => 'text',
                                    'placeholder' => 'Masukkan judul KBLI',
                                    'required' => true,
                                    'columnSpan' => 2,
                                    'visibleToRoles' => ['USER'],
                                ],
                                [
                                    'id' => 'field-9',
                                    'name' => 'skala_usaha',
                                    'label' => 'Skala Usaha',
                                    'type' => 'select',
                                    'placeholder' => 'Pilih skala usaha',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                    'options' => ['Mikro', 'Kecil', 'Menengah'],
                                ],
                            ],
                        ],
                        [
                            'id' => 'section-3',
                            'title' => 'Lokasi Usaha',
                            'description' => 'Informasi lokasi kegiatan usaha',
                            'order' => 3,
                            'visibleToRoles' => ['USER'],
                            'fields' => [
                                [
                                    'id' => 'field-10',
                                    'name' => 'alamat',
                                    'label' => 'Alamat Lokasi Usaha',
                                    'type' => 'address_madiun',
                                    'placeholder' => 'Pilih kecamatan dan kelurahan',
                                    'required' => true,
                                    'columnSpan' => 2,
                                    'visibleToRoles' => ['USER'],
                                    'helpText' => 'Pilih lokasi usaha di wilayah Kabupaten Madiun',
                                    'addressMadiunConfig' => [
                                        'showRtRw' => true,
                                        'includeKabupaten' => true,
                                    ],
                                ],
                                [
                                    'id' => 'field-11',
                                    'name' => 'koordinat_geografis',
                                    'label' => 'Koordinat Geografis',
                                    'type' => 'text',
                                    'placeholder' => 'Contoh: -7.123456, 111.123456',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                    'helpText' => 'Format: Latitude, Longitude',
                                ],
                                [
                                    'id' => 'field-12',
                                    'name' => 'luas_tanah',
                                    'label' => 'Luas Tanah (m²)',
                                    'type' => 'number',
                                    'placeholder' => 'Masukkan luas tanah',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                ],
                                [
                                    'id' => 'field-13',
                                    'name' => 'rencana_teknis',
                                    'label' => 'Rencana Teknis Bangunan',
                                    'type' => 'textarea',
                                    'placeholder' => 'Jelaskan rencana teknis bangunan',
                                    'required' => true,
                                    'columnSpan' => 2,
                                    'visibleToRoles' => ['USER'],
                                ],
                            ],
                        ],
                        [
                            'id' => 'section-4',
                            'title' => 'Dokumen Pendukung',
                            'description' => 'Upload dokumen yang diperlukan',
                            'order' => 4,
                            'visibleToRoles' => ['USER'],
                            'fields' => [
                                [
                                    'id' => 'field-14',
                                    'name' => 'dokumen_ktp',
                                    'label' => 'KTP',
                                    'type' => 'image',
                                    'placeholder' => 'Upload KTP',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                    'fileConfig' => [
                                        'maxSize' => 5,
                                        'acceptedTypes' => ['jpg', 'jpeg', 'png'],
                                    ],
                                ],
                                [
                                    'id' => 'field-15',
                                    'name' => 'dokumen_npwp',
                                    'label' => 'NPWP',
                                    'type' => 'image',
                                    'placeholder' => 'Upload NPWP',
                                    'required' => true,
                                    'columnSpan' => 1,
                                    'visibleToRoles' => ['USER'],
                                    'fileConfig' => [
                                        'maxSize' => 5,
                                        'acceptedTypes' => ['jpg', 'jpeg', 'png', 'pdf'],
                                    ],
                                ],
                                [
                                    'id' => 'field-16',
                                    'name' => 'dokumen_pendukung',
                                    'label' => 'Dokumen Pendukung Lainnya',
                                    'type' => 'file',
                                    'placeholder' => 'Upload dokumen pendukung',
                                    'required' => false,
                                    'columnSpan' => 2,
                                    'visibleToRoles' => ['USER'],
                                    'fileConfig' => [
                                        'maxSize' => 10,
                                        'acceptedTypes' => ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'],
                                        'multiple' => true,
                                    ],
                                ],
                            ],
                        ],
                    ],
                ]),
            ]
        );

        $this->command->info('✅ PKKPR Berusaha template created successfully!');
    }
}
