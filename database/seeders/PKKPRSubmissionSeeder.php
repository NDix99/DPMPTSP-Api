<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermitSubmission;
use App\Models\PermitTemplate;
use App\Models\User;
use App\Models\Dinas;
use App\Models\PermitHistory;
use Carbon\Carbon;

class PKKPRSubmissionSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Seeding PKKPR Sample Submissions...');

        // Get templates
        $pkkprBerusaha = PermitTemplate::where('code', 'PKKPR-BERUSAHA')->first();
        $pkkprNonBerusaha = PermitTemplate::where('code', 'PKKPR-NONBERUSAHA')->first();

        if (!$pkkprBerusaha || !$pkkprNonBerusaha) {
            $this->command->error('❌ PKKPR Templates not found! Run PKKPRBerusahaSeeder and PKKPRNonBerusahaSeeder first.');
            return;
        }

        // Get demo user
        $user = User::where('email', 'demo.user@example.com')->first();
        if (!$user) {
            $this->command->warn('⚠️  Demo user not found, creating...');
            $user = User::create([
                'name' => 'Demo User',
                'email' => 'demo.user@example.com',
                'password' => bcrypt('password123'),
                'role' => 'USER',
                'email_verified_at' => now(),
                'phone' => '081234567890',
                'address' => 'Jl. Contoh No. 123, Madiun',
            ]);
        }

        $dinas = Dinas::where('code', 'PUPR')->first();

        // Sample data for PKKPR Berusaha - MATCHING FORM SCHEMA (FLAT STRUCTURE)
        $berusahaData = [
            // Data Pelaku Usaha (Section 1)
            'nama_pelaku_usaha' => 'Budi Santoso',
            'nomor_npwp' => '12.345.678.9-012.000',
            'nomor_telepon' => '081234567890',
            'email' => 'demo.user@example.com',
            
            // Alamat Usaha (Kantor) - Flat Structure
            'alamat_usaha' => 'Jl. Sudirman No. 56',
            'alamat_usaha_detail' => 'Jl. Sudirman No. 56',
            'alamat_usaha_rt' => '004',
            'alamat_usaha_rw' => '002',
            'alamat_usaha_kelurahan' => 'Wungu',
            'alamat_usaha_kecamatan' => 'Wungu',
            'alamat_usaha_kabupaten' => 'Madiun',
            'alamat_usaha_provinsi' => 'Jawa Timur',
            'alamat_usaha_lengkap' => 'Jl. Sudirman No. 56, RT 004/RW 002, Kelurahan Wungu, Kecamatan Wungu, Kabupaten Madiun, Jawa Timur',
            
            // Data Usaha (Section 2)
            'status_penanaman_modal' => 'NON_FASILITAS',
            'kode_klasifikasi' => '47111',
            'judul_kbli' => 'Perdagangan Eceran Berbagai Macam Barang',
            'skala_usaha' => 'MIKRO',
            
            // Lokasi Usaha - Flat Structure
            'alamat' => 'Jl. Pahlawan No. 123',
            'alamat_detail' => 'Jl. Pahlawan No. 123',
            'alamat_rt' => '003',
            'alamat_rw' => '001',
            'alamat_kelurahan' => 'Taman',
            'alamat_kecamatan' => 'Taman',
            'alamat_kabupaten' => 'Madiun',
            'alamat_provinsi' => 'Jawa Timur',
            'alamat_lengkap' => 'Jl. Pahlawan No. 123, RT 003/RW 001, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
            
            // Legacy fields
            'kelurahan' => 'Taman',
            'kecamatan' => 'Taman',
            'kabupaten' => 'Madiun',
            'provinsi' => 'Jawa Timur',
            
            'koordinat_geografis' => '-7.6298, 111.5239',
            'koordinat_batas' => json_encode([
                ['lat' => -7.6298, 'lng' => 111.5239],
                ['lat' => -7.6299, 'lng' => 111.5240],
                ['lat' => -7.6300, 'lng' => 111.5241],
                ['lat' => -7.6301, 'lng' => 111.5240],
            ]),
            'luas_tanah' => 200,
            'rencana_teknis' => 'Bangunan 1 lantai untuk toko elektronik dengan luas 150 m²',
        ];

        // Sample data for PKKPR Non-Berusaha - MATCHING FORM SCHEMA (FLAT STRUCTURE)
        $nonBerusahaData = [
            // Data Pemohon (Section 1)
            'nama_pemohon' => 'Siti Aminah',
            'nomor_ktp' => '3519012345678902',
            'nomor_telepon' => '082345678901',
            'email' => 'demo.user@example.com',
            
            // Alamat Pemohon - Flat Structure
            'alamat_pemohon' => 'Jl. Merdeka No. 78',
            'alamat_pemohon_detail' => 'Jl. Merdeka No. 78',
            'alamat_pemohon_rt' => '002',
            'alamat_pemohon_rw' => '003',
            'alamat_pemohon_kelurahan' => 'Kartoharjo',
            'alamat_pemohon_kecamatan' => 'Kartoharjo',
            'alamat_pemohon_kabupaten' => 'Madiun',
            'alamat_pemohon_provinsi' => 'Jawa Timur',
            'alamat_pemohon_lengkap' => 'Jl. Merdeka No. 78, RT 002/RW 003, Kelurahan Kartoharjo, Kecamatan Kartoharjo, Kabupaten Madiun, Jawa Timur',
            
            // Data Bangunan (Section 2)
            'jenis_bangunan' => 'Rumah Tinggal',
            'fungsi_bangunan' => 'Hunian',
            'jenis_kegiatan' => 'Pembangunan Rumah Tinggal',
            'luas_tanah' => 150,
            'luas_bangunan' => 100,
            'jumlah_lantai' => 2,
            
            // Lokasi Kegiatan - Flat Structure
            'alamat' => 'Jl. Kenanga No. 45',
            'alamat_detail' => 'Jl. Kenanga No. 45',
            'alamat_rt' => '001',
            'alamat_rw' => '002',
            'alamat_kelurahan' => 'Manisrenggo',
            'alamat_kecamatan' => 'Manisrenggo',
            'alamat_kabupaten' => 'Madiun',
            'alamat_provinsi' => 'Jawa Timur',
            'alamat_lengkap' => 'Jl. Kenanga No. 45, RT 001/RW 002, Kelurahan Manisrenggo, Kecamatan Manisrenggo, Kabupaten Madiun, Jawa Timur',
            
            // Legacy fields
            'kelurahan' => 'Manisrenggo',
            'kecamatan' => 'Manisrenggo',
            'kabupaten' => 'Madiun',
            'provinsi' => 'Jawa Timur',
            
            'koordinat_geografis' => '-7.6350, 111.5280',
            'rencana_teknis' => 'Rumah tinggal 2 lantai dengan luas bangunan 100 m²',
        ];

        $submissions = [
            // 1. PKKPR Berusaha - APPROVED
            [
                'template' => $pkkprBerusaha,
                'submission_number' => 'PKKPR-BERUSAHA/' . date('Y') . '/03/0001',
                'form_data' => $berusahaData,
                'status' => 'APPROVED',
                'submitted_at' => Carbon::now()->subDays(20),
                'verified_at' => Carbon::now()->subDays(18),
                'approved_at' => Carbon::now()->subDays(15),
                'verification_notes' => null,
                'approval_notes' => 'Permohonan disetujui. Silakan ambil surat di kantor.',
            ],
            
            // 2. PKKPR Berusaha - REJECTED
            [
                'template' => $pkkprBerusaha,
                'submission_number' => 'PKKPR-BERUSAHA/' . date('Y') . '/03/0002',
                'form_data' => array_merge($berusahaData, [
                    'nama_pelaku_usaha' => 'Ahmad Wijaya',
                    'nomor_npwp' => '12.345.678.9-012.001',
                    'email' => 'ahmad.wijaya@example.com',
                    'kode_klasifikasi' => '56101',
                    'judul_kbli' => 'Restoran',
                    'alamat_usaha_detail' => 'Jl. Ahmad Yani No. 88',
                    'alamat_usaha_lengkap' => 'Jl. Ahmad Yani No. 88, RT 002/RW 001, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                    'alamat_detail' => 'Jl. Raya Taman No. 45',
                    'alamat_lengkap' => 'Jl. Raya Taman No. 45, RT 005/RW 002, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                ]),
                'status' => 'REJECTED',
                'submitted_at' => Carbon::now()->subDays(15),
                'verified_at' => Carbon::now()->subDays(13),
                'approved_at' => null,
                'verification_notes' => 'Lokasi tidak sesuai dengan peruntukan lahan',
                'approval_notes' => 'Ditolak karena lokasi usaha berada di zona perumahan',
            ],
            
            // 3. PKKPR Berusaha - REVISION
            [
                'template' => $pkkprBerusaha,
                'submission_number' => 'PKKPR-BERUSAHA/' . date('Y') . '/03/0003',
                'form_data' => array_merge($berusahaData, [
                    'nama_pelaku_usaha' => 'Eko Prasetyo',
                    'nomor_npwp' => '12.345.678.9-012.002',
                    'email' => 'eko.prasetyo@example.com',
                    'kode_klasifikasi' => '45201',
                    'judul_kbli' => 'Bengkel Kendaraan Bermotor',
                    'alamat_usaha_detail' => 'Jl. Veteran No. 12',
                    'alamat_usaha_kelurahan' => 'Manisrenggo',
                    'alamat_usaha_kecamatan' => 'Manisrenggo',
                    'alamat_usaha_lengkap' => 'Jl. Veteran No. 12, RT 003/RW 001, Kelurahan Manisrenggo, Kecamatan Manisrenggo, Kabupaten Madiun, Jawa Timur',
                    'alamat_detail' => 'Jl. Veteran No. 12',
                    'alamat_kelurahan' => 'Manisrenggo',
                    'alamat_kecamatan' => 'Manisrenggo',
                    'alamat_lengkap' => 'Jl. Veteran No. 12, RT 003/RW 001, Kelurahan Manisrenggo, Kecamatan Manisrenggo, Kabupaten Madiun, Jawa Timur',
                ]),
                'status' => 'REVISION',
                'submitted_at' => Carbon::now()->subDays(10),
                'verified_at' => null,
                'approved_at' => null,
                'verification_notes' => 'Mohon lengkapi dokumen IMB dan surat pernyataan tidak keberatan dari tetangga',
                'approval_notes' => null,
            ],
            
            // 4. PKKPR Berusaha - VERIFIED
            [
                'template' => $pkkprBerusaha,
                'submission_number' => 'PKKPR-BERUSAHA/' . date('Y') . '/03/0004',
                'form_data' => array_merge($berusahaData, [
                    'nama_pelaku_usaha' => 'Dewi Lestari',
                    'nomor_npwp' => '12.345.678.9-012.003',
                    'email' => 'dewi.lestari@example.com',
                    'kode_klasifikasi' => '47521',
                    'judul_kbli' => 'Perdagangan Eceran Bahan Bangunan',
                    'alamat_usaha_detail' => 'Jl. Mayjend Panjaitan No. 99',
                    'alamat_usaha_kelurahan' => 'Kartoharjo',
                    'alamat_usaha_kecamatan' => 'Kartoharjo',
                    'alamat_usaha_lengkap' => 'Jl. Mayjend Panjaitan No. 99, RT 001/RW 003, Kelurahan Kartoharjo, Kecamatan Kartoharjo, Kabupaten Madiun, Jawa Timur',
                ]),
                'status' => 'VERIFIED',
                'submitted_at' => Carbon::now()->subDays(7),
                'verified_at' => Carbon::now()->subDays(5),
                'approved_at' => null,
                'verification_notes' => null,
                'approval_notes' => null,
            ],
            
            // 5. PKKPR Berusaha - SUBMITTED
            [
                'template' => $pkkprBerusaha,
                'submission_number' => 'PKKPR-BERUSAHA/' . date('Y') . '/03/0005',
                'form_data' => array_merge($berusahaData, [
                    'nama_pelaku_usaha' => 'Rina Susanti',
                    'nomor_npwp' => '12.345.678.9-012.004',
                    'email' => 'rina.susanti@example.com',
                    'kode_klasifikasi' => '96121',
                    'judul_kbli' => 'Salon Kecantikan',
                ]),
                'status' => 'SUBMITTED',
                'submitted_at' => Carbon::now()->subDays(3),
                'verified_at' => null,
                'approved_at' => null,
                'verification_notes' => null,
                'approval_notes' => null,
            ],
            
            // 6. PKKPR Berusaha - DRAFT
            [
                'template' => $pkkprBerusaha,
                'submission_number' => 'PKKPR-BERUSAHA/' . date('Y') . '/03/0006',
                'form_data' => array_merge($berusahaData, [
                    'nama_pelaku_usaha' => 'Hendra Gunawan',
                    'nomor_npwp' => '12.345.678.9-012.005',
                    'email' => 'hendra.gunawan@example.com',
                    'kode_klasifikasi' => '56301',
                    'judul_kbli' => 'Kafe',
                ]),
                'status' => 'DRAFT',
                'submitted_at' => null,
                'verified_at' => null,
                'approved_at' => null,
                'verification_notes' => null,
                'approval_notes' => null,
            ],
            
            // 7. PKKPR Non-Berusaha - APPROVED
            [
                'template' => $pkkprNonBerusaha,
                'submission_number' => 'PKKPR-NONBERUSAHA/' . date('Y') . '/03/0001',
                'form_data' => $nonBerusahaData,
                'status' => 'APPROVED',
                'submitted_at' => Carbon::now()->subDays(25),
                'verified_at' => Carbon::now()->subDays(23),
                'approved_at' => Carbon::now()->subDays(20),
                'verification_notes' => null,
                'approval_notes' => 'Permohonan disetujui.',
            ],
            
            // 8. PKKPR Non-Berusaha - REVISION
            [
                'template' => $pkkprNonBerusaha,
                'submission_number' => 'PKKPR-NONBERUSAHA/' . date('Y') . '/03/0002',
                'form_data' => array_merge($nonBerusahaData, [
                    'nama_pemohon' => 'Bambang Suryanto',
                    'nomor_ktp' => '3519012345678903',
                    'email' => 'bambang.suryanto@example.com',
                    'jenis_bangunan' => 'Ruko',
                    'fungsi_bangunan' => 'Hunian dan Usaha',
                    'jenis_kegiatan' => 'Pembangunan Ruko',
                    'alamat_pemohon_detail' => 'Jl. Basuki Rahmat No. 34',
                    'alamat_pemohon_lengkap' => 'Jl. Basuki Rahmat No. 34, RT 001/RW 002, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                ]),
                'status' => 'REVISION',
                'submitted_at' => Carbon::now()->subDays(12),
                'verified_at' => null,
                'approved_at' => null,
                'verification_notes' => 'Mohon upload foto bangunan dari berbagai sisi',
                'approval_notes' => null,
            ],
            
            // 9. PKKPR Non-Berusaha - SUBMITTED
            [
                'template' => $pkkprNonBerusaha,
                'submission_number' => 'PKKPR-NONBERUSAHA/' . date('Y') . '/03/0003',
                'form_data' => array_merge($nonBerusahaData, [
                    'nama_pemohon' => 'Lina Marlina',
                    'nomor_ktp' => '3519012345678904',
                    'email' => 'lina.marlina@example.com',
                    'jumlah_lantai' => 2,
                ]),
                'status' => 'SUBMITTED',
                'submitted_at' => Carbon::now()->subDays(5),
                'verified_at' => null,
                'approved_at' => null,
                'verification_notes' => null,
                'approval_notes' => null,
            ],
            
            // 10. PKKPR Non-Berusaha - DRAFT
            [
                'template' => $pkkprNonBerusaha,
                'submission_number' => 'PKKPR-NONBERUSAHA/' . date('Y') . '/03/0004',
                'form_data' => array_merge($nonBerusahaData, [
                    'nama_pemohon' => 'Agus Setiawan',
                    'nomor_ktp' => '3519012345678905',
                    'email' => 'agus.setiawan@example.com',
                    'jenis_bangunan' => 'Rumah Tinggal',
                    'jenis_kegiatan' => 'Pembangunan Rumah Tinggal',
                    'jumlah_lantai' => 1,
                    'luas_bangunan' => 80,
                ]),
                'status' => 'DRAFT',
                'submitted_at' => null,
                'verified_at' => null,
                'approved_at' => null,
                'verification_notes' => null,
                'approval_notes' => null,
            ],
        ];

        foreach ($submissions as $data) {
            $submission = PermitSubmission::create([
                'submission_number' => $data['submission_number'],
                'user_id' => $user->id,
                'template_id' => $data['template']->id,
                'dinas_id' => $dinas->id,
                'form_data' => json_encode($data['form_data']),
                'status' => $data['status'],
                'submitted_at' => $data['submitted_at'],
                'verified_at' => $data['verified_at'],
                'approved_at' => $data['approved_at'],
                'verification_notes' => $data['verification_notes'],
                'approval_notes' => $data['approval_notes'],
            ]);

            // Create history entries
            $this->createHistory($submission);

            $this->command->info("✅ Created: {$data['submission_number']} - {$data['status']}");
        }

        $this->command->info('✅ PKKPR Sample Submissions seeded successfully!');
        $this->command->info('📊 Total: ' . count($submissions) . ' submissions created');
    }

    private function createHistory($submission)
    {
        $histories = [];
        $previousStatus = null;

        // DRAFT history
        if ($submission->status !== 'DRAFT') {
            $histories[] = [
                'action' => 'CREATE',
                'status_from' => null,
                'status_to' => 'DRAFT',
                'notes' => 'Permohonan dibuat',
                'created_at' => $submission->created_at,
            ];
            $previousStatus = 'DRAFT';
        }

        // SUBMITTED history
        if ($submission->submitted_at) {
            $histories[] = [
                'action' => 'SUBMIT',
                'status_from' => $previousStatus,
                'status_to' => 'SUBMITTED',
                'notes' => 'Permohonan diajukan',
                'created_at' => $submission->submitted_at,
            ];
            $previousStatus = 'SUBMITTED';
        }

        // VERIFIED history
        if ($submission->verified_at) {
            $histories[] = [
                'action' => 'VERIFY',
                'status_from' => $previousStatus,
                'status_to' => 'VERIFIED',
                'notes' => 'Permohonan terverifikasi',
                'created_at' => $submission->verified_at,
            ];
            $previousStatus = 'VERIFIED';
        }

        // REVISION history
        if ($submission->status === 'REVISION') {
            $histories[] = [
                'action' => 'REQUEST_REVISION',
                'status_from' => $previousStatus,
                'status_to' => 'REVISION',
                'notes' => $submission->verification_notes,
                'created_at' => $submission->updated_at,
            ];
        }

        // APPROVED history
        if ($submission->approved_at) {
            $histories[] = [
                'action' => 'APPROVE',
                'status_from' => $previousStatus,
                'status_to' => 'APPROVED',
                'notes' => $submission->approval_notes,
                'created_at' => $submission->approved_at,
            ];
        }

        // REJECTED history
        if ($submission->status === 'REJECTED') {
            $histories[] = [
                'action' => 'REJECT',
                'status_from' => $previousStatus,
                'status_to' => 'REJECTED',
                'notes' => $submission->approval_notes,
                'created_at' => $submission->updated_at,
            ];
        }

        foreach ($histories as $history) {
            PermitHistory::create([
                'submission_id' => $submission->id,
                'action' => $history['action'],
                'status_from' => $history['status_from'],
                'status_to' => $history['status_to'],
                'notes' => $history['notes'],
                'user_id' => $submission->user_id,
                'created_at' => $history['created_at'],
            ]);
        }
    }
}
