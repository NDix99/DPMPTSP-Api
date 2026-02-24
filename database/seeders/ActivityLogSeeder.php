<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;

class ActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please run UserSeeder first.');
            return;
        }

        $this->command->info('Seeding activity logs...');

        // Generate activity logs for the last 30 days
        for ($i = 30; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            
            // Determine number of activities based on day of week
            $isWeekend = $date->isWeekend();
            $minActivities = $isWeekend ? 5 : 15;
            $maxActivities = $isWeekend ? 20 : 50;
            $activitiesCount = rand($minActivities, $maxActivities);
            
            for ($j = 0; $j < $activitiesCount; $j++) {
                $user = $users->random();
                
                // Random hour with higher probability during work hours (9-17)
                $hour = rand(0, 23);
                if (rand(1, 100) > 30) { // 70% chance of work hours
                    $hour = rand(9, 17);
                }
                
                $minute = rand(0, 59);
                $activityTime = $date->copy()->setTime($hour, $minute);
                
                // Skip future times
                if ($activityTime->isFuture()) {
                    continue;
                }
                
                ActivityLog::create([
                    'user_id' => $user->id,
                    'type' => 'login',
                    'description' => 'User logged in',
                    'ip_address' => $this->generateRandomIP(),
                    'user_agent' => $this->getRandomUserAgent(),
                    'device_type' => $this->getRandomDeviceType(),
                    'browser' => $this->getRandomBrowser(),
                    'platform' => $this->getRandomPlatform(),
                    'location' => $this->getRandomLocation(),
                    'is_suspicious' => rand(1, 100) > 95, // 5% suspicious
                    'metadata' => json_encode([
                        'session_id' => uniqid(),
                        'login_method' => 'email',
                    ]),
                    'created_at' => $activityTime,
                    'updated_at' => $activityTime,
                ]);
            }
        }

        $this->command->info('Activity logs seeded successfully!');
    }

    private function generateRandomIP(): string
    {
        return rand(1, 255) . '.' . rand(0, 255) . '.' . rand(0, 255) . '.' . rand(1, 255);
    }

    private function getRandomUserAgent(): string
    {
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15',
            'Mozilla/5.0 (iPad; CPU OS 14_6 like Mac OS X) AppleWebKit/605.1.15',
        ];
        
        return $userAgents[array_rand($userAgents)];
    }

    private function getRandomDeviceType(): string
    {
        $devices = ['desktop', 'mobile', 'tablet'];
        $weights = [60, 30, 10]; // Desktop 60%, Mobile 30%, Tablet 10%
        
        $rand = rand(1, 100);
        $cumulative = 0;
        
        foreach ($weights as $index => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) {
                return $devices[$index];
            }
        }
        
        return 'desktop';
    }

    private function getRandomBrowser(): string
    {
        $browsers = ['Chrome', 'Firefox', 'Safari', 'Edge', 'Opera'];
        return $browsers[array_rand($browsers)];
    }

    private function getRandomPlatform(): string
    {
        $platforms = ['Windows', 'macOS', 'Linux', 'iOS', 'Android'];
        return $platforms[array_rand($platforms)];
    }

    private function getRandomLocation(): string
    {
        $locations = [
            'Jakarta, Indonesia',
            'Bandung, Indonesia',
            'Surabaya, Indonesia',
            'Medan, Indonesia',
            'Semarang, Indonesia',
            'Makassar, Indonesia',
            'Palembang, Indonesia',
            'Tangerang, Indonesia',
            'Depok, Indonesia',
            'Bekasi, Indonesia',
        ];
        
        return $locations[array_rand($locations)];
    }
}
