<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PermitSubmission;
use App\Models\PermitTemplate;
use App\Models\User;
use App\Models\Dinas;
use App\Models\PermitHistory;
use Carbon\Carbon;

class DinkesPencabutanSubmissionSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Seeding Dinkes Pencabutan Sample Submissions...');

        // Get template
        $template = PermitTemplate::where('code', 'DINKES-PENCABUTAN')->first();
        
        if (!$template) {
            $this->command->error('❌ Dinkes Pencabutan Template not found! Run DinkesPencabutanSeeder first.');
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

        $kesehatan = Dinas::where('code', 'KESEHATAN')->first();

        $submissions = [
            // 1. APPROVED - Lengkap dengan data verifikator dan admin
            [
                'submission_number' => 'PENCABUTAN-DINKES/' . date('Y') . '/03/0001',
                'form_data' => [
                    // Data Pemohon
                    'nama_pemohon' => 'dr. Budi Santoso, Sp.A',
                    'alamat_pemohon' => 'Jl. Merdeka No. 45, RT 002/RW 003, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                    'nomor_telepon' => '081234567890',
                    'email' => 'budi.santoso@example.com',
                    
                    // Data Izin
                    'nomor_sipa' => '503/SIPA/DINKES/2020',
                    'tempat_praktek' => 'Klinik Sehat Sentosa',
                    'alamat_tempat_praktek' => 'Jl. Pahlawan No. 123, Taman, Madiun',
                    'alasan_pencabutan' => 'Pindah domisili ke luar kota dan tidak melanjutkan praktek di Kabupaten Madiun',
                    'tanggal_pengajuan' => Carbon::now()->subDays(25)->format('Y-m-d'),
                    
                    // Checklist
                    'persyaratan_1' => 'ada',
                    'keterangan_1' => 'Lengkap',
                    'persyaratan_2' => 'ada',
                    'keterangan_2' => 'Lengkap',
                    'persyaratan_3' => 'ada',
                    'keterangan_3' => 'Lengkap',
                    'persyaratan_4' => 'ada',
                    'keterangan_4' => 'Sudah ada rekomendasi',
                    
                    // Data Verifikator
                    'nomor_rekomendasi_dinkes' => '441.7/9656/402.102/2025',
                    'tanggal_rekomendasi_dinkes' => Carbon::now()->subDays(23)->format('Y-m-d'),
                    'status_kelengkapan' => 'lengkap',
                    'catatan_verifikator' => 'Semua persyaratan lengkap dan sesuai',
                    
                    // Data Admin
                    'nomor_surat' => '441.7/0001/402.106/2025',
                    'tanggal_terbit' => Carbon::now()->subDays(20)->format('Y-m-d'),
                    'nama_kepala_dinas' => 'Drs. AHMAD WIJAYA, M.Si',
                    'nip_kepala_dinas' => 'NIP. 196512121990031004',
                ],
                'status' => 'APPROVED',
                'submitted_at' => Carbon::now()->subDays(25),
                'verified_at' => Carbon::now()->subDays(23),
                'approved_at' => Carbon::now()->subDays(20),
                'approval_notes' => 'Pencabutan izin disetujui',
            ],
            
            // 2. VERIFIED - Menunggu approval
            [
                'submission_number' => 'PENCABUTAN-DINKES/' . date('Y') . '/03/0002',
                'form_data' => [
                    'nama_pemohon' => 'drg. Siti Aminah',
                    'alamat_pemohon' => 'Jl. Sudirman No. 78, RT 001/RW 002, Kelurahan Kartoharjo, Kecamatan Kartoharjo, Kabupaten Madiun, Jawa Timur',
                    'nomor_telepon' => '082345678901',
                    'email' => 'siti.aminah@example.com',
                    
                    'nomor_sipa' => '504/SIPA/DINKES/2019',
                    'tempat_praktek' => 'Klinik Gigi Senyum Sehat',
                    'alamat_tempat_praktek' => 'Jl. Ahmad Yani No. 56, Kartoharjo, Madiun',
                    'alasan_pencabutan' => 'Menutup praktek karena pensiun',
                    'tanggal_pengajuan' => Carbon::now()->subDays(15)->format('Y-m-d'),
                    
                    'persyaratan_1' => 'ada',
                    'keterangan_1' => 'Lengkap',
                    'persyaratan_2' => 'ada',
                    'keterangan_2' => 'Lengkap',
                    'persyaratan_3' => 'ada',
                    'keterangan_3' => 'Lengkap',
                    'persyaratan_4' => 'ada',
                    'keterangan_4' => 'Sudah ada rekomendasi',
                    
                    'nomor_rekomendasi_dinkes' => '441.7/9657/402.102/2025',
                    'tanggal_rekomendasi_dinkes' => Carbon::now()->subDays(13)->format('Y-m-d'),
                    'status_kelengkapan' => 'lengkap',
                    'catatan_verifikator' => 'Berkas lengkap, siap untuk diproses',
                ],
                'status' => 'VERIFIED',
                'submitted_at' => Carbon::now()->subDays(15),
                'verified_at' => Carbon::now()->subDays(13),
            ],
            
            // 3. REVISION - Berkas tidak lengkap
            [
                'submission_number' => 'PENCABUTAN-DINKES/' . date('Y') . '/03/0003',
                'form_data' => [
                    'nama_pemohon' => 'Apt. Eko Prasetyo, S.Farm',
                    'alamat_pemohon' => 'Jl. Veteran No. 34, RT 003/RW 001, Kelurahan Wungu, Kecamatan Wungu, Kabupaten Madiun, Jawa Timur',
                    'nomor_telepon' => '083456789012',
                    'email' => 'eko.prasetyo@example.com',
                    
                    'nomor_sipa' => '505/SIPA/DINKES/2021',
                    'tempat_praktek' => 'Apotek Sehat Farma',
                    'alamat_tempat_praktek' => 'Jl. Basuki Rahmat No. 89, Wungu, Madiun',
                    'alasan_pencabutan' => 'Pindah ke apotek lain di kota berbeda',
                    'tanggal_pengajuan' => Carbon::now()->subDays(10)->format('Y-m-d'),
                    
                    'persyaratan_1' => 'ada',
                    'keterangan_1' => 'Lengkap',
                    'persyaratan_2' => 'tidak',
                    'keterangan_2' => 'Belum ada',
                    'persyaratan_3' => 'ada',
                    'keterangan_3' => 'Lengkap',
                    'persyaratan_4' => 'tidak',
                    'keterangan_4' => 'Belum ada',
                    
                    'status_kelengkapan' => 'tidak_lengkap',
                    'catatan_verifikator' => 'Mohon lengkapi Surat Pengunduran dari Fasyankes dan Rekomendasi dari Dinkes',
                ],
                'status' => 'REVISION',
                'submitted_at' => Carbon::now()->subDays(10),
                'verification_notes' => 'Mohon lengkapi Surat Pengunduran dari Fasyankes dan Rekomendasi dari Dinkes',
            ],
            
            // 4. SUBMITTED - Baru diajukan
            [
                'submission_number' => 'PENCABUTAN-DINKES/' . date('Y') . '/03/0004',
                'form_data' => [
                    'nama_pemohon' => 'dr. Dewi Lestari, Sp.OG',
                    'alamat_pemohon' => 'Jl. Mayjend Panjaitan No. 99, RT 004/RW 002, Kelurahan Manisrenggo, Kecamatan Manisrenggo, Kabupaten Madiun, Jawa Timur',
                    'nomor_telepon' => '084567890123',
                    'email' => 'dewi.lestari@example.com',
                    
                    'nomor_sipa' => '506/SIPA/DINKES/2022',
                    'tempat_praktek' => 'RS Bunda Sehat',
                    'alamat_tempat_praktek' => 'Jl. Raya Madiun No. 234, Manisrenggo, Madiun',
                    'alasan_pencabutan' => 'Melanjutkan studi spesialis di luar negeri',
                    'tanggal_pengajuan' => Carbon::now()->subDays(5)->format('Y-m-d'),
                    
                    'persyaratan_1' => 'ada',
                    'keterangan_1' => 'Lengkap',
                    'persyaratan_2' => 'ada',
                    'keterangan_2' => 'Lengkap',
                    'persyaratan_3' => 'ada',
                    'keterangan_3' => 'Lengkap',
                    'persyaratan_4' => 'tidak',
                    'keterangan_4' => 'Menunggu proses dari Dinkes',
                ],
                'status' => 'SUBMITTED',
                'submitted_at' => Carbon::now()->subDays(5),
            ],
            
            // 5. DRAFT - Belum diajukan
            [
                'submission_number' => 'PENCABUTAN-DINKES/' . date('Y') . '/03/0005',
                'form_data' => [
                    'nama_pemohon' => 'drg. Agus Setiawan, Sp.Ort',
                    'alamat_pemohon' => 'Jl. Kenanga No. 12, RT 002/RW 001, Kelurahan Taman, Kecamatan Taman, Kabupaten Madiun, Jawa Timur',
                    'nomor_telepon' => '085678901234',
                    'email' => 'agus.setiawan@example.com',
                    
                    'nomor_sipa' => '507/SIPA/DINKES/2023',
                    'tempat_praktek' => 'Klinik Gigi Ortodonti',
                    'alamat_tempat_praktek' => 'Jl. Merdeka No. 67, Taman, Madiun',
                    'alasan_pencabutan' => 'Membuka praktek baru di lokasi berbeda',
                    'tanggal_pengajuan' => Carbon::now()->format('Y-m-d'),
                    
                    'persyaratan_1' => 'ada',
                    'keterangan_1' => '',
                    'persyaratan_2' => 'tidak',
                    'keterangan_2' => '',
                    'persyaratan_3' => 'tidak',
                    'keterangan_3' => '',
                    'persyaratan_4' => 'tidak',
                    'keterangan_4' => '',
                ],
                'status' => 'DRAFT',
            ],
        ];

        foreach ($submissions as $data) {
            $submission = PermitSubmission::create([
                'submission_number' => $data['submission_number'],
                'user_id' => $user->id,
                'template_id' => $template->id,
                'dinas_id' => $kesehatan->id,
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

        $this->command->info('✅ Dinkes Pencabutan Sample Submissions seeded successfully!');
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
                'notes' => 'Permohonan pencabutan izin dibuat',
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
                'notes' => 'Permohonan pencabutan izin diajukan',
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
                'notes' => 'Permohonan terverifikasi oleh Dinkes',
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
                'notes' => $submission->approval_notes ?? 'Pencabutan izin disetujui',
                'created_at' => $submission->approved_at,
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
