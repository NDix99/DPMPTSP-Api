<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserStatisticsController extends Controller
{
    /**
     * Get user statistics for dashboard
     */
    public function index()
    {
        // Total users
        $totalUsers = User::count();
        
        // Active users (verified email)
        $activeUsers = User::whereNotNull('email_verified_at')->count();
        
        // Inactive users (not verified)
        $inactiveUsers = User::whereNull('email_verified_at')->count();
        
        // Count by role
        $adminCount = User::where('role', 'ADMIN')->count();
        $superAdminCount = User::where('role', 'SUPERADMIN')->count();
        $verifikatorCount = User::where('role', 'VERIFIKATOR')->count();
        $userCount = User::where('role', 'USER')->count();
        
        // New users this month
        $newUsersThisMonth = User::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        // New users last month
        $newUsersLastMonth = User::whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->count();
        
        // Calculate growth rate
        $growthRate = $newUsersLastMonth > 0 
            ? (($newUsersThisMonth - $newUsersLastMonth) / $newUsersLastMonth) * 100 
            : 0;
        
        return response()->json([
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'inactiveUsers' => $inactiveUsers,
            'adminCount' => $adminCount + $superAdminCount,
            'verifikatorCount' => $verifikatorCount,
            'userCount' => $userCount,
            'newUsersThisMonth' => $newUsersThisMonth,
            'growthRate' => round($growthRate, 1),
        ]);
    }

    /**
     * Get user growth data for the last 6 months
     */
    public function growth()
    {
        $data = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->locale('id')->format('M');
            $endOfMonth = $date->copy()->endOfMonth();
            
            // Count total users created up to end of this month
            $totalUsers = User::where('created_at', '<=', $endOfMonth)->count();
            
            // Count active users (verified) up to end of this month
            $activeUsers = User::where('created_at', '<=', $endOfMonth)
                ->whereNotNull('email_verified_at')
                ->count();
            
            $data[] = [
                'name' => $monthName,
                'users' => $totalUsers,
                'active' => $activeUsers,
            ];
        }
        
        return response()->json($data);
    }

    /**
     * Get weekly activity data
     */
    public function weeklyActivity()
    {
        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $data = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayIndex = $date->dayOfWeek === 0 ? 6 : $date->dayOfWeek - 1; // Adjust for Monday start
            
            // Count logins (from activity_logs if available)
            $logins = ActivityLog::whereDate('created_at', $date)
                ->where('type', 'login')
                ->count();
            
            // Count registrations
            $registrations = User::whereDate('created_at', $date)->count();
            
            $data[] = [
                'name' => $days[$dayIndex],
                'logins' => $logins,
                'registrations' => $registrations,
            ];
        }
        
        return response()->json($data);
    }

    /**
     * Get quick stats
     */
    public function quickStats()
    {
        // Average logins per day (last 7 days)
        $avgLoginsPerDay = ActivityLog::where('type', 'login')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count() / 7;
        
        // Online users (logged in within last 15 minutes)
        $onlineUsers = ActivityLog::where('type', 'login')
            ->where('created_at', '>=', Carbon::now()->subMinutes(15))
            ->distinct('user_id')
            ->count('user_id');
        
        // Users with 2FA enabled (if you have this field)
        // For now, we'll return a placeholder
        $twoFactorEnabled = 0;
        $totalUsers = User::count();
        $twoFactorPercentage = $totalUsers > 0 ? ($twoFactorEnabled / $totalUsers) * 100 : 0;
        
        return response()->json([
            'avgLoginsPerDay' => round($avgLoginsPerDay),
            'onlineUsers' => $onlineUsers,
            'twoFactorPercentage' => round($twoFactorPercentage),
        ]);
    }

    /**
     * Get monthly growth by role
     */
    public function monthlyGrowthByRole()
    {
        $data = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthName = $date->locale('id')->format('M');
            $endOfMonth = $date->copy()->endOfMonth();
            
            // Count users by role up to end of this month
            $userCount = User::where('role', 'USER')
                ->where('created_at', '<=', $endOfMonth)
                ->count();
            
            $verifikatorCount = User::where('role', 'VERIFIKATOR')
                ->where('created_at', '<=', $endOfMonth)
                ->count();
            
            $adminCount = User::whereIn('role', ['ADMIN', 'SUPERADMIN'])
                ->where('created_at', '<=', $endOfMonth)
                ->count();
            
            $data[] = [
                'month' => $monthName,
                'user' => $userCount,
                'verifikator' => $verifikatorCount,
                'admin' => $adminCount,
            ];
        }
        
        return response()->json($data);
    }

    /**
     * Get monthly summary
     */
    public function monthlySummary()
    {
        $currentMonth = Carbon::now();
        $lastMonth = Carbon::now()->subMonth();
        
        // Current month counts
        $currentUserCount = User::where('role', 'USER')
            ->whereMonth('created_at', $currentMonth->month)
            ->whereYear('created_at', $currentMonth->year)
            ->count();
        
        $currentVerifikatorCount = User::where('role', 'VERIFIKATOR')
            ->whereMonth('created_at', $currentMonth->month)
            ->whereYear('created_at', $currentMonth->year)
            ->count();
        
        $currentAdminCount = User::whereIn('role', ['ADMIN', 'SUPERADMIN'])
            ->whereMonth('created_at', $currentMonth->month)
            ->whereYear('created_at', $currentMonth->year)
            ->count();
        
        // Last month counts
        $lastMonthTotal = User::whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->count();
        
        $currentMonthTotal = $currentUserCount + $currentVerifikatorCount + $currentAdminCount;
        
        // Calculate growth percentage
        $growthPercentage = $lastMonthTotal > 0 
            ? (($currentMonthTotal - $lastMonthTotal) / $lastMonthTotal) * 100 
            : 0;
        
        return response()->json([
            'totalGrowth' => $currentMonthTotal,
            'growthPercentage' => round($growthPercentage, 1),
            'userGrowth' => $currentUserCount,
            'verifikatorGrowth' => $currentVerifikatorCount,
            'adminGrowth' => $currentAdminCount,
        ]);
    }

    /**
     * Get detailed weekly activity
     */
    public function detailedWeeklyActivity()
    {
        $days = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $data = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayIndex = $date->dayOfWeek === 0 ? 6 : $date->dayOfWeek - 1;
            
            // Count logins
            $logins = ActivityLog::whereDate('created_at', $date)
                ->where('type', 'login')
                ->count();
            
            // Count registrations
            $registrations = User::whereDate('created_at', $date)->count();
            
            // Count active users (users who logged in on this day)
            $activeUsers = ActivityLog::whereDate('created_at', $date)
                ->where('type', 'login')
                ->distinct('user_id')
                ->count('user_id');
            
            $data[] = [
                'day' => $days[$dayIndex],
                'logins' => $logins,
                'registrations' => $registrations,
                'activeUsers' => $activeUsers,
            ];
        }
        
        return response()->json($data);
    }

    /**
     * Get hourly activity distribution
     */
    public function hourlyActivity()
    {
        $data = [];
        $hours = ['00:00', '03:00', '06:00', '09:00', '12:00', '15:00', '18:00', '21:00'];
        
        foreach ($hours as $hour) {
            $hourValue = (int) substr($hour, 0, 2);
            $startHour = $hourValue;
            $endHour = $hourValue + 3;
            
            // Count activities in this time range for the last 7 days
            // Using strftime for SQLite compatibility
            $activity = ActivityLog::where('created_at', '>=', Carbon::now()->subDays(7))
                ->whereRaw("CAST(strftime('%H', created_at) AS INTEGER) >= ? AND CAST(strftime('%H', created_at) AS INTEGER) < ?", [$startHour, $endHour])
                ->count();
            
            $data[] = [
                'hour' => $hour,
                'activity' => $activity,
            ];
        }
        
        return response()->json($data);
    }

    /**
     * Get performance metrics
     */
    public function performanceMetrics()
    {
        $totalUsers = User::count();
        $activeUsers = User::whereNotNull('email_verified_at')->count();
        
        // Login rate (users who logged in last 7 days / total users)
        $recentLogins = ActivityLog::where('type', 'login')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->distinct('user_id')
            ->count('user_id');
        $loginRate = $totalUsers > 0 ? ($recentLogins / $totalUsers) * 100 : 0;
        
        // Active users percentage
        $activeUsersPercentage = $totalUsers > 0 ? ($activeUsers / $totalUsers) * 100 : 0;
        
        // Engagement (average logins per active user in last 7 days)
        $totalLogins = ActivityLog::where('type', 'login')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();
        $engagement = $recentLogins > 0 ? ($totalLogins / $recentLogins) * 10 : 0; // Scaled to 100
        $engagement = min($engagement, 100); // Cap at 100
        
        // Retention (users who logged in both this week and last week)
        $thisWeekUsers = ActivityLog::where('type', 'login')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->distinct('user_id')
            ->pluck('user_id');
        
        $lastWeekUsers = ActivityLog::where('type', 'login')
            ->where('created_at', '>=', Carbon::now()->subDays(14))
            ->where('created_at', '<', Carbon::now()->subDays(7))
            ->distinct('user_id')
            ->pluck('user_id');
        
        $retainedUsers = $thisWeekUsers->intersect($lastWeekUsers)->count();
        $retention = $lastWeekUsers->count() > 0 ? ($retainedUsers / $lastWeekUsers->count()) * 100 : 0;
        
        // Satisfaction (placeholder - could be based on feedback or activity patterns)
        $satisfaction = 95; // Placeholder
        
        return response()->json([
            [
                'subject' => 'Login Rate',
                'A' => round($loginRate),
                'fullMark' => 100,
            ],
            [
                'subject' => 'Active Users',
                'A' => round($activeUsersPercentage),
                'fullMark' => 100,
            ],
            [
                'subject' => 'Engagement',
                'A' => round($engagement),
                'fullMark' => 100,
            ],
            [
                'subject' => 'Retention',
                'A' => round($retention),
                'fullMark' => 100,
            ],
            [
                'subject' => 'Satisfaction',
                'A' => $satisfaction,
                'fullMark' => 100,
            ],
        ]);
    }
}
