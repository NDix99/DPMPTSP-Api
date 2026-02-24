<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use App\Notifications\SuspiciousLoginDetected;
use App\Notifications\NewDeviceLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Jenssegers\Agent\Agent;

class ActivityLogService
{
    /**
     * Log user activity
     */
    public function log(
        ?int $userId,
        string $type,
        string $description,
        Request $request,
        bool $isSuspicious = false,
        array $metadata = []
    ): ActivityLog {
        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());

        $log = ActivityLog::create([
            'user_id' => $userId,
            'type' => $type,
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'device_type' => $this->getDeviceType($agent),
            'browser' => $agent->browser(),
            'platform' => $agent->platform(),
            'location' => $this->getLocation($request->ip()),
            'is_suspicious' => $isSuspicious,
            'metadata' => $metadata,
        ]);

        return $log;
    }

    /**
     * Log successful login with security checks
     */
    public function logLogin(User $user, Request $request): void
    {
        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();

        // Check if new device/IP
        $isNewDevice = $this->isNewDevice($user->id, $ipAddress, $userAgent);
        
        // Check for suspicious activity
        $isSuspicious = $this->checkSuspiciousLogin($user->id, $ipAddress);

        // Log the activity
        $log = $this->log(
            $user->id,
            'login',
            'User logged in successfully',
            $request,
            $isSuspicious,
            [
                'new_device' => $isNewDevice,
                'login_method' => 'email_password',
            ]
        );

        // Send notifications based on conditions
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            // Always notify admin/superadmin
            $user->notify(new NewDeviceLogin($log));
        } elseif ($isNewDevice) {
            // Notify user if new device
            $user->notify(new NewDeviceLogin($log));
        }

        if ($isSuspicious) {
            // Notify user of suspicious activity
            $user->notify(new SuspiciousLoginDetected($log));
        }

        // Clear failed login attempts
        $this->clearFailedAttempts($ipAddress);
    }

    /**
     * Log failed login attempt
     */
    public function logFailedLogin(?string $email, Request $request): void
    {
        $ipAddress = $request->ip();
        
        // Increment failed attempts
        $attempts = $this->incrementFailedAttempts($ipAddress);
        
        // Check if should be marked as suspicious (5+ attempts)
        $isSuspicious = $attempts >= 5;

        $user = $email ? User::where('email', $email)->first() : null;

        $this->log(
            $user?->id,
            'login_failed',
            'Failed login attempt' . ($email ? " for email: {$email}" : ''),
            $request,
            $isSuspicious,
            [
                'email' => $email,
                'attempts' => $attempts,
            ]
        );

        // Notify user if 5+ failed attempts
        if ($isSuspicious && $user) {
            $user->notify(new SuspiciousLoginDetected(
                ActivityLog::where('user_id', $user->id)
                    ->where('type', 'login_failed')
                    ->latest()
                    ->first()
            ));
        }
    }

    /**
     * Log logout
     */
    public function logLogout(User $user, Request $request): void
    {
        $this->log(
            $user->id,
            'logout',
            'User logged out',
            $request
        );
    }

    /**
     * Log password change
     */
    public function logPasswordChange(User $user, Request $request): void
    {
        $this->log(
            $user->id,
            'password_changed',
            'User changed password',
            $request,
            false,
            ['changed_at' => now()]
        );
    }

    /**
     * Check if device is new for user
     */
    protected function isNewDevice(int $userId, string $ipAddress, string $userAgent): bool
    {
        $exists = ActivityLog::where('user_id', $userId)
            ->where('type', 'login')
            ->where(function ($query) use ($ipAddress, $userAgent) {
                $query->where('ip_address', $ipAddress)
                    ->orWhere('user_agent', $userAgent);
            })
            ->exists();

        return !$exists;
    }

    /**
     * Check for suspicious login patterns
     */
    protected function checkSuspiciousLogin(int $userId, string $ipAddress): bool
    {
        // Check 1: Multiple IPs in short time (5 different IPs in 1 hour)
        $recentIPs = ActivityLog::where('user_id', $userId)
            ->where('type', 'login')
            ->where('created_at', '>=', now()->subHour())
            ->distinct('ip_address')
            ->count('ip_address');

        if ($recentIPs >= 5) {
            return true;
        }

        // Check 2: Login from blacklisted country/IP (implement if needed)
        // if ($this->isBlacklistedIP($ipAddress)) {
        //     return true;
        // }

        return false;
    }

    /**
     * Increment failed login attempts
     */
    protected function incrementFailedAttempts(string $ipAddress): int
    {
        $key = "failed_login_attempts:{$ipAddress}";
        $attempts = Cache::get($key, 0) + 1;
        Cache::put($key, $attempts, now()->addMinutes(15));
        return $attempts;
    }

    /**
     * Clear failed login attempts
     */
    protected function clearFailedAttempts(string $ipAddress): void
    {
        Cache::forget("failed_login_attempts:{$ipAddress}");
    }

    /**
     * Get device type
     */
    protected function getDeviceType(Agent $agent): string
    {
        if ($agent->isDesktop()) return 'desktop';
        if ($agent->isTablet()) return 'tablet';
        if ($agent->isMobile()) return 'mobile';
        return 'unknown';
    }

    /**
     * Get location from IP (simplified - use GeoIP service in production)
     */
    protected function getLocation(string $ipAddress): ?string
    {
        // For localhost/private IPs
        if (in_array($ipAddress, ['127.0.0.1', '::1']) || str_starts_with($ipAddress, '192.168.')) {
            return 'Local';
        }

        // TODO: Integrate with GeoIP service (MaxMind, IP2Location, etc)
        // For now, return null
        return null;
    }

    /**
     * Get activity logs for user
     */
    public function getUserLogs(int $userId, int $limit = 50)
    {
        return ActivityLog::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get suspicious activities
     */
    public function getSuspiciousActivities(int $limit = 100)
    {
        return ActivityLog::with('user')
            ->suspicious()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get activity statistics
     */
    public function getStats(int $days = 7): array
    {
        $startDate = now()->subDays($days);

        return [
            'total_logins' => ActivityLog::ofType('login')
                ->where('created_at', '>=', $startDate)
                ->count(),
            'failed_logins' => ActivityLog::ofType('login_failed')
                ->where('created_at', '>=', $startDate)
                ->count(),
            'suspicious_activities' => ActivityLog::suspicious()
                ->where('created_at', '>=', $startDate)
                ->count(),
            'unique_users' => ActivityLog::where('created_at', '>=', $startDate)
                ->distinct('user_id')
                ->count('user_id'),
        ];
    }
}
