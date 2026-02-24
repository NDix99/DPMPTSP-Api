<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics
     */
    public function stats(Request $request)
    {
        $user = $request->user();
        
        // Basic stats
        $stats = [
            'total_users' => User::count(),
            'verified_users' => User::whereNotNull('email_verified_at')->count(),
            'unverified_users' => User::whereNull('email_verified_at')->count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'regular_users' => User::where('role', 'user')->count(),
        ];

        // Recent users (last 7 days)
        $stats['recent_users'] = User::where('created_at', '>=', now()->subDays(7))->count();

        // Users created per day (last 7 days)
        $stats['users_per_day'] = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();

        // Verification rate
        $stats['verification_rate'] = $stats['total_users'] > 0 
            ? round(($stats['verified_users'] / $stats['total_users']) * 100, 2)
            : 0;

        return response()->json($stats);
    }
}
