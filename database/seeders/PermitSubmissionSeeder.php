<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PermitSubmission;
use App\Models\User;
use App\Models\PermitTemplate;
use App\Models\Dinas;

class PermitSubmissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan ada user dan template
        $users = User::where('role', 'USER')->get();
        
        if ($users->isEmpty()) {
            $this->command->warn('Tidak ada user dengan role USER. Membuat user dummy...');
            $users = collect([
                User::create([
                    'name' => 'PT Maju Jaya',
                    'email' => 'majujaya@example.com',
                    'password' => bcrypt('password'),
                    'role' => 'USER',
                    'email_verified_at' => now(),
                ]),
                User::create([
                    'name' => 'CV Sejahtera Abadi',
                    'email' => 'sejahtera@example.com',
                    'password' => bcrypt('password'),
                    'role' => 'USER',
                    'email_verified_at' => now(),
                ]),
                User::create([
                    'name' => 'UD Berkah Jaya',
                    'email' => 'berkah@example.com',
                    'password' => bcrypt('password'),
                    'role' => 'USER',
                    'email_verified_at' => now(),
                ]),
            ]);
        }

        // Cek apakah ada dinas
        $dpmptsp = Dinas::where('code', 'DPMPTSP')->first();
        $pupr = Dinas::where('code', 'PUPR')->first();
        
        if (!$dpmptsp) {
            $this->command->warn('Tidak ada dinas DPMPTSP. Membuat dinas dummy...');
            $dpmptsp = Dinas::create([
                'name' => 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu',
                'code' => 'DPMPTSP',
                'description' => 'DPMPTSP Kabupaten Madiun',
            ]);
        }
        
        if (!$pupr) {
            $this->command->warn('Tidak ada dinas PUPR. Membuat dinas dummy...');
            $pupr = Dinas::create([
                'name' => 'Dinas Pekerjaan Umum dan Penataan Ruang',
                'code' => 'PUPR',
                'description' => 'Dinas PUPR Kabupaten Madiun',
            ]);
        }

        // Cek apakah ada template
        $templates = PermitTemplate::whereIn('code', ['SIUP', 'TDP', 'IMB', 'HO', 'SITU', 'SIUJK'])->get();
        
        if ($templates->isEmpty()) {
            $this->command->warn('Tidak ada template. Jalankan OtherPermitsSeeder terlebih dahulu.');
            return;
        }

        // Cek apakah sudah ada submissions dari OtherPermitsSubmissionSeeder
        $existingCount = PermitSubmission::whereIn('template_id', $templates->pluck('id'))->count();
        
        if ($existingCount > 0) {
            $this->command->info('✅ Submissions already exist from OtherPermitsSubmissionSeeder. Skipping generic seeder.');
            return;
        }

        // Data sample untuk berbagai jenis izin
        $submissions = [];
        
        // SIUP Submissions
        $siupTemplate = $templates->where('code', 'SIUP')->first();
        if ($siupTemplate) {
            $submissions[] = [
                'template' => $siupTemplate,
                'dinas' => $dpmptsp,
                'user' => $users->random(),
                'submission_number' => 'SIUP/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_perusahaan' => 'PT Maju Jaya Elektronik',
                    'bentuk_usaha' => 'PT',
                    'alamat_perusahaan' => 'Jl. Raya Madiun No. 123, Taman, Madiun',
                    'bidang_usaha' => 'Perdagangan Elektronik',
                    'modal_usaha' => 500000000,
                ],
                'status' => 'APPROVED',
                'days_ago' => 20,
            ];
            
            $submissions[] = [
                'template' => $siupTemplate,
                'dinas' => $dpmptsp,
                'user' => $users->random(),
                'submission_number' => 'SIUP/' . date('Y') . '/03/0002',
                'form_data' => [
                    'nama_perusahaan' => 'CV Sejahtera Perdagangan',
                    'bentuk_usaha' => 'CV',
                    'alamat_perusahaan' => 'Jl. Pahlawan No. 45, Kartoharjo, Madiun',
                    'bidang_usaha' => 'Perdagangan Umum',
                    'modal_usaha' => 250000000,
                ],
                'status' => 'SUBMITTED',
                'days_ago' => 5,
            ];
        }
        
        // TDP Submissions
        $tdpTemplate = $templates->where('code', 'TDP')->first();
        if ($tdpTemplate) {
            $submissions[] = [
                'template' => $tdpTemplate,
                'dinas' => $dpmptsp,
                'user' => $users->random(),
                'submission_number' => 'TDP/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_perusahaan' => 'PT Berkah Konstruksi',
                    'npwp' => '12.345.678.9-012.000',
                    'alamat_perusahaan' => 'Jl. Sudirman No. 88, Wungu, Madiun',
                ],
                'status' => 'VERIFIED',
                'days_ago' => 10,
            ];
        }
        
        // IMB Submissions
        $imbTemplate = $templates->where('code', 'IMB')->first();
        if ($imbTemplate) {
            $submissions[] = [
                'template' => $imbTemplate,
                'dinas' => $pupr,
                'user' => $users->random(),
                'submission_number' => 'IMB/' . date('Y') . '/03/0001',
                'form_data' => [
                    'jenis_bangunan' => 'Ruko',
                    'luas_tanah' => 200,
                    'luas_bangunan' => 150,
                    'alamat_bangunan' => 'Jl. Ahmad Yani No. 56, Taman, Madiun',
                ],
                'status' => 'APPROVED',
                'days_ago' => 30,
            ];
            
            $submissions[] = [
                'template' => $imbTemplate,
                'dinas' => $pupr,
                'user' => $users->random(),
                'submission_number' => 'IMB/' . date('Y') . '/03/0002',
                'form_data' => [
                    'jenis_bangunan' => 'Rumah Tinggal',
                    'luas_tanah' => 150,
                    'luas_bangunan' => 100,
                    'alamat_bangunan' => 'Jl. Merdeka No. 34, Kartoharjo, Madiun',
                ],
                'status' => 'REVISION',
                'days_ago' => 8,
            ];
        }
        
        // HO Submissions
        $hoTemplate = $templates->where('code', 'HO')->first();
        if ($hoTemplate) {
            $submissions[] = [
                'template' => $hoTemplate,
                'dinas' => $dpmptsp,
                'user' => $users->random(),
                'submission_number' => 'HO/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_usaha' => 'Bengkel Las Jaya',
                    'jenis_kegiatan' => 'Industri',
                    'alamat_usaha' => 'Jl. Industri No. 12, Manisrenggo, Madiun',
                ],
                'status' => 'SUBMITTED',
                'days_ago' => 3,
            ];
        }
        
        // SITU Submissions
        $situTemplate = $templates->where('code', 'SITU')->first();
        if ($situTemplate) {
            $submissions[] = [
                'template' => $situTemplate,
                'dinas' => $dpmptsp,
                'user' => $users->random(),
                'submission_number' => 'SITU/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_tempat_usaha' => 'Toko Bangunan Sejahtera',
                    'alamat_usaha' => 'Jl. Veteran No. 78, Taman, Madiun',
                    'luas_tempat' => 100,
                ],
                'status' => 'APPROVED',
                'days_ago' => 15,
            ];
        }
        
        // SIUJK Submissions
        $siujkTemplate = $templates->where('code', 'SIUJK')->first();
        if ($siujkTemplate) {
            $submissions[] = [
                'template' => $siujkTemplate,
                'dinas' => $pupr,
                'user' => $users->random(),
                'submission_number' => 'SIUJK/' . date('Y') . '/03/0001',
                'form_data' => [
                    'nama_perusahaan' => 'PT Konstruksi Mandiri',
                    'klasifikasi' => 'Menengah',
                    'alamat_perusahaan' => 'Jl. Basuki Rahmat No. 99, Wungu, Madiun',
                ],
                'status' => 'REJECTED',
                'days_ago' => 12,
            ];
        }

        // Buat submissions
        foreach ($submissions as $data) {
            $submittedAt = now()->subDays($data['days_ago']);
            
            PermitSubmission::create([
                'submission_number' => $data['submission_number'],
                'user_id' => $data['user']->id,
                'template_id' => $data['template']->id,
                'dinas_id' => $data['dinas']->id,
                'form_data' => json_encode($data['form_data']),
                'status' => $data['status'],
                'submitted_at' => $submittedAt,
                'verified_at' => in_array($data['status'], ['VERIFIED', 'APPROVED']) ? $submittedAt->copy()->addDays(2) : null,
                'approved_at' => $data['status'] === 'APPROVED' ? $submittedAt->copy()->addDays(5) : null,
                'verification_notes' => $data['status'] === 'REVISION' ? 'Mohon lengkapi dokumen pendukung' : null,
                'approval_notes' => $data['status'] === 'REJECTED' ? 'Dokumen tidak memenuhi persyaratan' : ($data['status'] === 'APPROVED' ? 'Permohonan disetujui' : null),
                'notes' => 'Permohonan ' . $data['template']->name,
            ]);
        }

        $this->command->info('Berhasil membuat ' . count($submissions) . ' permit submissions');
    }
}
