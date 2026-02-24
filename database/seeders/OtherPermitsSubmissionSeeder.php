<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermitSubmission;
use App\Models\PermitTemplate;
use App\Models\User;
use App\Models\Dinas;
use App\Models\PermitHistory;
use Carbon\Carbon;

class OtherPermitsSubmissionSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Seeding Other Permits Sample Submissions...');

        // Get templates
        $siup = PermitTemplate::where('code', 'SIUP')->first();
        $tdp = PermitTemplate::where('code', 'TDP')->first();
        $imb = PermitTemplate::where('code', 'IMB')->first();
        $ho = PermitTemplate::where('code', 'HO')->first();
        $situ = PermitTemplate::where('code', 'SITU')->first();
        $siujk = PermitTemplate::where('code', 'SIUJK')->first();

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

        $dpmptsp = Dinas::where('code', 'DPMPTSP')->first();
        $pupr = Dinas::where('code', 'PUPR')->first();
        $kesehatan = Dinas::where('code', 'KESEHATAN')->first();

        $submissions = [];

        // SIUP Submissions
        if ($siup && $dpmptsp) {
            $submissions[] = [
                'template' => $siup,
                'dinas' => $dpmptsp,
                'submission_number' => 'SIUP/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_perusahaan' => 'PT Maju Jaya Elektronik',
                    'bentuk_usaha' => 'PT',
                    'alamat_perusahaan' => 'Jl. Raya Madiun No. 123, RT 001/RW 002, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                    'bidang_usaha' => 'Perdagangan Elektronik dan Komputer',
                    'modal_usaha' => 500000000,
                ],
                'status' => 'APPROVED',
                'submitted_at' => Carbon::now()->subDays(25),
                'verified_at' => Carbon::now()->subDays(23),
                'approved_at' => Carbon::now()->subDays(20),
            ];

            $submissions[] = [
                'template' => $siup,
                'dinas' => $dpmptsp,
                'submission_number' => 'SIUP/' . date('Y') . '/03/0002',
                'form_data' => [
                    'nama_perusahaan' => 'CV Sejahtera Perdagangan',
                    'bentuk_usaha' => 'CV',
                    'alamat_perusahaan' => 'Jl. Pahlawan No. 45, RT 003/RW 001, Kelurahan Kartoharjo, Kecamatan Kartoharjo, Kabupaten Madiun, Jawa Timur',
                    'bidang_usaha' => 'Perdagangan Umum',
                    'modal_usaha' => 250000000,
                ],
                'status' => 'SUBMITTED',
                'submitted_at' => Carbon::now()->subDays(5),
            ];

            $submissions[] = [
                'template' => $siup,
                'dinas' => $dpmptsp,
                'submission_number' => 'SIUP/' . date('Y') . '/03/0003',
                'form_data' => [
                    'nama_perusahaan' => 'Firma Berkah Jaya',
                    'bentuk_usaha' => 'Firma',
                    'alamat_perusahaan' => 'Jl. Sudirman No. 67, RT 002/RW 003, Kelurahan Wungu, Kecamatan Wungu, Kabupaten Madiun, Jawa Timur',
                    'bidang_usaha' => 'Perdagangan Bahan Bangunan',
                    'modal_usaha' => 300000000,
                ],
                'status' => 'REVISION',
                'submitted_at' => Carbon::now()->subDays(10),
                'verification_notes' => 'Mohon lengkapi dokumen NPWP perusahaan',
            ];
        }

        // TDP Submissions
        if ($tdp && $dpmptsp) {
            $submissions[] = [
                'template' => $tdp,
                'dinas' => $dpmptsp,
                'submission_number' => 'TDP/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_perusahaan' => 'PT Berkah Konstruksi Indonesia',
                    'npwp' => '12.345.678.9-012.000',
                    'alamat_perusahaan' => 'Jl. Veteran No. 88, RT 004/RW 002, Kelurahan Manisrenggo, Kecamatan Manisrenggo, Kabupaten Madiun, Jawa Timur',
                ],
                'status' => 'VERIFIED',
                'submitted_at' => Carbon::now()->subDays(12),
                'verified_at' => Carbon::now()->subDays(10),
            ];

            $submissions[] = [
                'template' => $tdp,
                'dinas' => $dpmptsp,
                'submission_number' => 'TDP/' . date('Y') . '/03/0002',
                'form_data' => [
                    'nama_perusahaan' => 'CV Mitra Usaha Mandiri',
                    'npwp' => '12.345.678.9-012.001',
                    'alamat_perusahaan' => 'Jl. Ahmad Yani No. 34, RT 001/RW 001, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                ],
                'status' => 'APPROVED',
                'submitted_at' => Carbon::now()->subDays(18),
                'verified_at' => Carbon::now()->subDays(16),
                'approved_at' => Carbon::now()->subDays(14),
            ];
        }

        // IMB Submissions
        if ($imb && $pupr) {
            $submissions[] = [
                'template' => $imb,
                'dinas' => $pupr,
                'submission_number' => 'IMB/' . date('Y') . '/03/0001',
                'form_data' => [
                    'jenis_bangunan' => 'Ruko',
                    'luas_tanah' => 200,
                    'luas_bangunan' => 150,
                    'alamat_bangunan' => 'Jl. Basuki Rahmat No. 56, RT 002/RW 001, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                ],
                'status' => 'APPROVED',
                'submitted_at' => Carbon::now()->subDays(30),
                'verified_at' => Carbon::now()->subDays(28),
                'approved_at' => Carbon::now()->subDays(25),
            ];

            $submissions[] = [
                'template' => $imb,
                'dinas' => $pupr,
                'submission_number' => 'IMB/' . date('Y') . '/03/0002',
                'form_data' => [
                    'jenis_bangunan' => 'Rumah Tinggal',
                    'luas_tanah' => 150,
                    'luas_bangunan' => 100,
                    'alamat_bangunan' => 'Jl. Merdeka No. 34, RT 003/RW 002, Kelurahan Kartoharjo, Kecamatan Kartoharjo, Kabupaten Madiun, Jawa Timur',
                ],
                'status' => 'REVISION',
                'submitted_at' => Carbon::now()->subDays(8),
                'verification_notes' => 'Mohon upload gambar rencana bangunan yang lebih jelas',
            ];

            $submissions[] = [
                'template' => $imb,
                'dinas' => $pupr,
                'submission_number' => 'IMB/' . date('Y') . '/03/0003',
                'form_data' => [
                    'jenis_bangunan' => 'Gedung',
                    'luas_tanah' => 500,
                    'luas_bangunan' => 400,
                    'alamat_bangunan' => 'Jl. Pahlawan No. 99, RT 001/RW 003, Kelurahan Wungu, Kecamatan Wungu, Kabupaten Madiun, Jawa Timur',
                ],
                'status' => 'SUBMITTED',
                'submitted_at' => Carbon::now()->subDays(4),
            ];
        }

        // HO Submissions
        if ($ho && $kesehatan) {
            $submissions[] = [
                'template' => $ho,
                'dinas' => $kesehatan,
                'submission_number' => 'HO/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_usaha' => 'Bengkel Las Jaya Abadi',
                    'jenis_kegiatan' => 'Industri',
                    'alamat_usaha' => 'Jl. Industri No. 12, RT 004/RW 001, Kelurahan Manisrenggo, Kecamatan Manisrenggo, Kabupaten Madiun, Jawa Timur',
                ],
                'status' => 'SUBMITTED',
                'submitted_at' => Carbon::now()->subDays(3),
            ];

            $submissions[] = [
                'template' => $ho,
                'dinas' => $kesehatan,
                'submission_number' => 'HO/' . date('Y') . '/03/0002',
                'form_data' => [
                    'nama_usaha' => 'Pabrik Tahu Berkah',
                    'jenis_kegiatan' => 'Industri',
                    'alamat_usaha' => 'Jl. Raya Taman No. 78, RT 002/RW 002, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                ],
                'status' => 'APPROVED',
                'submitted_at' => Carbon::now()->subDays(22),
                'verified_at' => Carbon::now()->subDays(20),
                'approved_at' => Carbon::now()->subDays(18),
            ];
        }

        // SITU Submissions
        if ($situ && $dpmptsp) {
            $submissions[] = [
                'template' => $situ,
                'dinas' => $dpmptsp,
                'submission_number' => 'SITU/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_tempat_usaha' => 'Toko Bangunan Sejahtera',
                    'alamat_usaha' => 'Jl. Veteran No. 78, RT 003/RW 001, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                    'luas_tempat' => 100,
                ],
                'status' => 'APPROVED',
                'submitted_at' => Carbon::now()->subDays(15),
                'verified_at' => Carbon::now()->subDays(13),
                'approved_at' => Carbon::now()->subDays(11),
            ];

            $submissions[] = [
                'template' => $situ,
                'dinas' => $dpmptsp,
                'submission_number' => 'SITU/' . date('Y') . '/03/0002',
                'form_data' => [
                    'nama_tempat_usaha' => 'Warung Makan Sederhana',
                    'alamat_usaha' => 'Jl. Kenanga No. 23, RT 001/RW 002, Kelurahan Kartoharjo, Kecamatan Kartoharjo, Kabupaten Madiun, Jawa Timur',
                    'luas_tempat' => 50,
                ],
                'status' => 'VERIFIED',
                'submitted_at' => Carbon::now()->subDays(7),
                'verified_at' => Carbon::now()->subDays(5),
            ];
        }

        // SIUJK Submissions
        if ($siujk && $pupr) {
            $submissions[] = [
                'template' => $siujk,
                'dinas' => $pupr,
                'submission_number' => 'SIUJK/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_perusahaan' => 'PT Konstruksi Mandiri Sejahtera',
                    'klasifikasi' => 'Menengah',
                    'alamat_perusahaan' => 'Jl. Mayjend Panjaitan No. 99, RT 004/RW 003, Kelurahan Wungu, Kecamatan Wungu, Kabupaten Madiun, Jawa Timur',
                ],
                'status' => 'REJECTED',
                'submitted_at' => Carbon::now()->subDays(12),
                'verified_at' => Carbon::now()->subDays(10),
                'approval_notes' => 'Sertifikat keahlian tidak valid',
            ];

            $submissions[] = [
                'template' => $siujk,
                'dinas' => $pupr,
                'submission_number' => 'SIUJK/' . date('Y') . '/03/0002',
                'form_data' => [
                    'nama_perusahaan' => 'CV Bangun Karya',
                    'klasifikasi' => 'Kecil',
                    'alamat_perusahaan' => 'Jl. Sudirman No. 45, RT 002/RW 001, Kelurahan Manisrenggo, Kecamatan Manisrenggo, Kabupaten Madiun, Jawa Timur',
                ],
                'status' => 'SUBMITTED',
                'submitted_at' => Carbon::now()->subDays(6),
            ];
        }

        foreach ($submissions as $data) {
            $submission = PermitSubmission::create([
                'submission_number' => $data['submission_number'],
                'user_id' => $user->id,
                'template_id' => $data['template']->id,
                'dinas_id' => $data['dinas']->id,
                'form_data' => json_encode($data['form_data']),
                'status' => $data['status'],
                'submitted_at' => $data['submitted_at'] ?? null,
                'verified_at' => $data['verified_at'] ?? null,
                'approved_at' => $data['approved_at'] ?? null,
                'verification_notes' => $data['verification_notes'] ?? null,
                'approval_notes' => $data['approval_notes'] ?? null,
            ]);

            // Create history entries
            $this->createHistory($submission);

            $this->command->info("✅ Created: {$data['submission_number']} - {$data['status']}");
        }

        $this->command->info('✅ Other Permits Sample Submissions seeded successfully!');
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
                'notes' => $submission->approval_notes ?? 'Permohonan disetujui',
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
