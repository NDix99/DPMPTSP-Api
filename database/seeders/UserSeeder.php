<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Dinas;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('👥 Creating users...');

        // Get Dinas
        $dpmsptspDinas = Dinas::where('code', 'DPMPTSP')->first();
        $puprDinas = Dinas::where('code', 'PUPR')->first();
        $kesehatanDinas = Dinas::where('code', 'KESEHATAN')->first();
        $pendidikanDinas = Dinas::where('code', 'PENDIDIKAN')->first();
        $pertanianDinas = Dinas::where('code', 'PERTANIAN')->first();

        // 1. Create Superadmin
        $superadmin = User::updateOrCreate(
            ['email' => 'superadmin@dpmptsp.go.id'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password123'),
                'role' => 'SUPERADMIN',
                'email_verified_at' => now(),
                'dinas_id' => null,
            ]
        );
        $this->command->info('✅ Created Superadmin: ' . $superadmin->email);

        // 2. Create Admin (DPMPTSP)
        $admin = User::updateOrCreate(
            ['email' => 'admin@dpmptsp.go.id'],
            [
                'name' => 'Admin DPMPTSP',
                'password' => Hash::make('password123'),
                'role' => 'ADMIN',
                'email_verified_at' => now(),
                'dinas_id' => $dpmsptspDinas?->id,
            ]
        );
        $this->command->info('✅ Created Admin: ' . $admin->email);

        // 3. Create Verifikators for each Dinas
        $verifikators = [
            [
                'email' => 'verifikator.pupr@dpmptsp.go.id',
                'name' => 'Verifikator PUPR',
                'dinas_id' => $puprDinas?->id,
            ],
            [
                'email' => 'verifikator.kesehatan@dpmptsp.go.id',
                'name' => 'Verifikator Kesehatan',
                'dinas_id' => $kesehatanDinas?->id,
            ],
            [
                'email' => 'verifikator.pendidikan@dpmptsp.go.id',
                'name' => 'Verifikator Pendidikan',
                'dinas_id' => $pendidikanDinas?->id,
            ],
            [
                'email' => 'verifikator.pertanian@dpmptsp.go.id',
                'name' => 'Verifikator Pertanian',
                'dinas_id' => $pertanianDinas?->id,
            ],
        ];

        foreach ($verifikators as $verifikatorData) {
            $verifikator = User::updateOrCreate(
                ['email' => $verifikatorData['email']],
                [
                    'name' => $verifikatorData['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'VERIFIKATOR',
                    'email_verified_at' => now(),
                    'dinas_id' => $verifikatorData['dinas_id'],
                ]
            );
            $this->command->info('✅ Created Verifikator: ' . $verifikator->email);
        }

        // 4. Create Demo Users
        $demoUsers = [
            [
                'email' => 'demo.user@example.com',
                'name' => 'Demo User',
                'phone' => '081234567890',
                'address' => 'Jl. Contoh No. 123, Madiun',
            ],
            [
                'email' => 'john.doe@example.com',
                'name' => 'John Doe',
                'phone' => '081234567891',
                'address' => 'Jl. Merdeka No. 45, Madiun',
            ],
            [
                'email' => 'jane.smith@example.com',
                'name' => 'Jane Smith',
                'phone' => '081234567892',
                'address' => 'Jl. Sudirman No. 78, Madiun',
            ],
        ];

        foreach ($demoUsers as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'USER',
                    'email_verified_at' => now(),
                    'phone' => $userData['phone'],
                    'address' => $userData['address'],
                    'dinas_id' => null,
                ]
            );
            $this->command->info('✅ Created User: ' . $user->email);
        }

        $this->command->info('');
        $this->command->info('🔑 Default credentials:');
        $this->command->info('Superadmin: superadmin@dpmptsp.go.id / password123');
        $this->command->info('Admin: admin@dpmptsp.go.id / password123');
        $this->command->info('Verifikator PUPR: verifikator.pupr@dpmptsp.go.id / password123');
        $this->command->info('Verifikator Kesehatan: verifikator.kesehatan@dpmptsp.go.id / password123');
        $this->command->info('Demo User: demo.user@example.com / password123');
    }
}
