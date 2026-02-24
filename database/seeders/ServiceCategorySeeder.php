<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CmsServiceCategory;
use App\Models\CmsServiceDetail;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🏢 Seeding Service Categories...');

        // Clear existing data (handle both MySQL and SQLite)
        $driver = \DB::getDriverName();
        
        if ($driver === 'mysql') {
            \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            CmsServiceDetail::truncate();
            CmsServiceCategory::truncate();
            \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        } else {
            // For SQLite, delete instead of truncate
            CmsServiceDetail::query()->delete();
            CmsServiceCategory::query()->delete();
        }

        // Service Categories
        $izinUsaha = CmsServiceCategory::create([
            'name' => 'Izin Usaha',
            'slug' => 'izin-usaha',
            'description' => 'SIUP, TDP, dan izin usaha lainnya',
            'icon' => 'FileText',
            'is_active' => true,
            'sort_order' => 1
        ]);
        $this->command->info("✅ Created category: Izin Usaha");

        $imb = CmsServiceCategory::create([
            'name' => 'Izin Mendirikan Bangunan',
            'slug' => 'imb',
            'description' => 'IMB untuk pembangunan',
            'icon' => 'Building2',
            'is_active' => true,
            'sort_order' => 2
        ]);
        $this->command->info("✅ Created category: Izin Mendirikan Bangunan");

        $izinGangguan = CmsServiceCategory::create([
            'name' => 'Izin Gangguan (HO)',
            'slug' => 'izin-gangguan',
            'description' => 'Izin tempat usaha',
            'icon' => 'ClipboardList',
            'is_active' => true,
            'sort_order' => 3
        ]);
        $this->command->info("✅ Created category: Izin Gangguan (HO)");

        // Service Details
        $this->command->info('📋 Service details now pulled from permit_templates table');
        $this->command->info('✅ All data seeded successfully!');
    }
}
