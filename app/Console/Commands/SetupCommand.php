<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SetupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dpmptsp:setup {--fresh : Drop all tables and migrate fresh}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup DPMPTSP application with migrations and seeders (includes PKKPR templates)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting DPMPTSP Setup...');
        $this->newLine();

        // Check if .env exists
        if (!file_exists(base_path('.env'))) {
            $this->error('❌ .env file not found!');
            $this->info('💡 Run: cp .env.example .env');
            return 1;
        }

        // Check if APP_KEY is set
        if (empty(config('app.key'))) {
            $this->warn('⚠️  APP_KEY not set. Generating...');
            $this->call('key:generate');
            $this->newLine();
        }

        // Confirm if fresh migration
        if ($this->option('fresh')) {
            if (!$this->confirm('⚠️  This will DROP ALL TABLES and recreate them. Continue?', false)) {
                $this->info('Setup cancelled.');
                return 0;
            }
        }

        // Run migrations
        $this->info('📦 Running migrations...');
        if ($this->option('fresh')) {
            $this->call('migrate:fresh', ['--force' => true]);
        } else {
            $this->call('migrate', ['--force' => true]);
        }
        $this->newLine();

        // Run seeders
        $this->info('🌱 Seeding database...');
        $this->call('db:seed', ['--force' => true]);
        $this->newLine();

        // Create storage link
        $this->info('🔗 Creating storage link...');
        $this->call('storage:link');
        $this->newLine();

        // Success message
        $this->info('✅ Setup completed successfully!');
        $this->newLine();
        
        // Summary
        $this->info('📊 What was created:');
        $this->line('   ✓ Database tables migrated');
        $this->line('   ✓ 3 Dinas (DPMPTSP, PUPR, KESEHATAN)');
        $this->line('   ✓ Users (Superadmin, Admin, Verifikators, Demo)');
        $this->line('   ✓ 8 Permit Templates (including PKKPR Berusaha & Non-Berusaha)');
        $this->line('   ✓ Sample submissions for testing');
        $this->line('   ✓ CMS content (News, Hero, Services, etc.)');
        $this->line('   ✓ Activity logs (30 days)');
        $this->newLine();

        // Next steps
        $this->info('🎯 Next steps:');
        $this->line('   1. Start server: php artisan serve');
        $this->line('   2. API available at: http://localhost:8000');
        $this->line('   3. Login with: demo@example.com / password');
        $this->newLine();

        // Verify PKKPR
        $this->info('🔍 Verifying PKKPR templates...');
        $pkkprBerusaha = \App\Models\PermitTemplate::where('code', 'PKKPR-BERUSAHA')->first();
        $pkkprNonBerusaha = \App\Models\PermitTemplate::where('code', 'PKKPR-NONBERUSAHA')->first();
        
        if ($pkkprBerusaha && $pkkprNonBerusaha) {
            $this->info('   ✅ PKKPR Berusaha (ID: ' . $pkkprBerusaha->id . ')');
            $this->info('   ✅ PKKPR Non-Berusaha (ID: ' . $pkkprNonBerusaha->id . ')');
            
            $pkkprSubmissions = \App\Models\PermitSubmission::whereIn('template_id', [
                $pkkprBerusaha->id, 
                $pkkprNonBerusaha->id
            ])->count();
            
            $this->info('   ✅ PKKPR Sample Submissions: ' . $pkkprSubmissions);
        } else {
            $this->warn('   ⚠️  PKKPR templates not found. Run: php artisan db:seed --class=CompletePermitSeeder');
        }
        
        $this->newLine();
        $this->info('🎉 DPMPTSP is ready to use!');

        return 0;
    }
}

