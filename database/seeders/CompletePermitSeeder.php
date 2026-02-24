<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CompletePermitSeeder extends Seeder
{
    /**
     * Seed all permit-related data
     * Run this seeder to populate all permit templates and related data
     * 
     * Usage: php artisan db:seed --class=CompletePermitSeeder
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting Complete Permit Data Seeding...');
        $this->command->newLine();

        // 1. Seed PKKPR Templates (Priority)
        $this->command->info('📋 Step 1: Seeding PKKPR Templates...');
        $this->call(PKKPRBerusahaSeeder::class);
        $this->call(PKKPRNonBerusahaSeeder::class);
        
        // 2. Seed Other Permit Templates
        $this->command->info('📋 Step 2: Seeding Other Permit Templates...');
        $this->call(OtherPermitsSeeder::class);
        
        // 3. Seed Dinkes Pencabutan Template
        $this->command->info('📋 Step 3: Seeding Dinkes Pencabutan Template...');
        $this->call(DinkesPencabutanSeeder::class);
        
        // 4. Seed PKKPR Sample Submissions
        $this->command->info('📋 Step 4: Seeding PKKPR Sample Submissions...');
        $this->call(PKKPRSubmissionSeeder::class);
        
        // 5. Seed Other Permits Sample Submissions
        $this->command->info('📋 Step 5: Seeding Other Permits Sample Submissions...');
        $this->call(OtherPermitsSubmissionSeeder::class);
        
        // 6. Seed Dinkes Pencabutan Sample Submissions
        $this->command->info('📋 Step 6: Seeding Dinkes Pencabutan Sample Submissions...');
        $this->call(DinkesPencabutanSubmissionSeeder::class);
        
        // 7. Seed Generic Permit Submissions (Optional)
        $this->command->info('📋 Step 7: Seeding Generic Permit Submissions...');
        $this->call(PermitSubmissionSeeder::class);

        $this->command->newLine();
        $this->command->info('✅ Complete Permit Data Seeding Finished!');
        $this->command->info('📊 Summary:');
        $this->command->info('   - PKKPR Berusaha: Created/Updated (ID: 1)');
        $this->command->info('   - PKKPR Non-Berusaha: Created/Updated (ID: 2)');
        $this->command->info('   - SIUP: Created/Updated (ID: 3)');
        $this->command->info('   - TDP: Created/Updated (ID: 4)');
        $this->command->info('   - IMB: Created/Updated (ID: 5)');
        $this->command->info('   - HO: Created/Updated (ID: 6)');
        $this->command->info('   - SITU: Created/Updated (ID: 7)');
        $this->command->info('   - SIUJK: Created/Updated (ID: 8)');
        $this->command->info('   - Dinkes Pencabutan: Created/Updated (ID: 9)');
        $this->command->info('   - Sample Submissions: Created for all templates');
        $this->command->newLine();
        $this->command->info('🎉 All permit templates and sample data are ready!');
    }
}
