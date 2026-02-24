<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seed...');
        $this->command->newLine();

        // 1. Seed Dinas (Required first)
        $this->command->info('📍 Step 1: Seeding Dinas...');
        $this->call(DinasSeeder::class);
        $this->command->newLine();

        // 2. Seed Users
        $this->command->info('👥 Step 2: Seeding Users...');
        $this->call(UserSeeder::class);
        $this->command->newLine();

        // 2.5. Seed Activity Logs
        $this->command->info('📊 Step 2.5: Seeding Activity Logs...');
        $this->call(ActivityLogSeeder::class);
        $this->command->newLine();

        // 3. Seed News & Categories
        $this->command->info('📰 Step 3: Seeding News & Categories...');
        $this->call(NewsSeeder::class);
        $this->command->newLine();

        // 4. Seed CMS Data
        $this->command->info('🎨 Step 4: Seeding CMS Data...');
        $this->call(CmsSeederSimple::class);
        $this->command->newLine();

        // 5. Seed Service Categories (for landing page)
        $this->command->info('📋 Step 5: Seeding Service Categories...');
        $this->call(ServiceCategorySeeder::class);
        $this->command->newLine();

        // 6. Seed Permit Templates
        $this->command->info('📝 Step 6: Seeding Permit Templates...');
        $this->call(CompletePermitSeeder::class);
        $this->command->newLine();

        $this->command->info('🎉 Database seeding completed successfully!');
        $this->command->newLine();
        $this->command->info('📋 Summary:');
        $this->command->info('   ✓ Dinas: 3 dinas created (DPMPTSP, PUPR, KESEHATAN)');
        $this->command->info('   ✓ Users: Superadmin, Admin, Verifikators, Demo Users');
        $this->command->info('   ✓ Activity Logs: 30 days of login activities');
        $this->command->info('   ✓ News: 12 news items with categories');
        $this->command->info('   ✓ CMS: Hero, Features, Services, Stats, Testimonials, etc.');
        $this->command->info('   ✓ Service Categories: 3 categories (Izin Usaha, IMB, Izin Gangguan)');
        $this->command->info('   ✓ Permit Templates: 9 templates (PKKPR, SIUP, TDP, IMB, HO, SITU, SIUJK, Dinkes Pencabutan)');
        $this->command->info('   ✓ Sample Submissions: 30+ submissions with various statuses');
        $this->command->newLine();
        $this->command->info('🚀 Ready to use!');
        $this->command->newLine();
        $this->command->info('📝 Next steps:');
        $this->command->info('   1. Start Laravel: php artisan serve');
        $this->command->info('   2. Start Next.js: cd ../dpmptsp-nextjs && npm run dev');
        $this->command->info('   3. Login at: http://localhost:3000/login');
        $this->command->newLine();
    }
}
