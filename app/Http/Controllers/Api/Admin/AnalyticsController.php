<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermitSubmission;
use App\Models\User;
use App\Models\Dinas;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Get comprehensive analytics data
     */
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            // Only admin can access analytics
            if (!$user->isAdmin()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $dateFrom = $request->get('date_from', now()->subMonths(6)->startOfMonth());
            $dateTo = $request->get('date_to', now()->endOfMonth());

            // Base query with dinas filter
            $submissionQuery = PermitSubmission::query();
            if (!$user->isSuperAdmin() && $user->dinas_id) {
                $submissionQuery->where('dinas_id', $user->dinas_id);
            }

            $data = [
                'overview' => $this->getOverview($submissionQuery, $user),
                'submission_trends' => $this->getSubmissionTrends($submissionQuery, $dateFrom, $dateTo),
                'status_distribution' => $this->getStatusDistribution($submissionQuery),
                'processing_time' => $this->getProcessingTime($submissionQuery),
                'dinas_performance' => $this->getDinasPerformance($user),
                'user_statistics' => $this->getUserStatistics($user),
                'top_templates' => $this->getTopTemplates($submissionQuery),
                'monthly_comparison' => $this->getMonthlyComparison($submissionQuery),
            ];

            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('Analytics error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'message' => 'Failed to fetch analytics data',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get overview statistics
     */
    private function getOverview($query, $user)
    {
        $baseQuery = clone $query;

        $overview = [
            'total_submissions' => (clone $baseQuery)->count(),
            'pending_verification' => (clone $baseQuery)->where('status', 'SUBMITTED')->count(),
            'pending_approval' => (clone $baseQuery)->where('status', 'VERIFIED')->count(),
            'approved' => (clone $baseQuery)->where('status', 'APPROVED')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'REJECTED')->count(),
            'revision' => (clone $baseQuery)->where('status', 'REVISION')->count(),
        ];

        // Calculate growth percentages (compared to last month)
        $lastMonth = now()->subMonth();
        $lastMonthQuery = clone $baseQuery;
        $lastMonthQuery->whereYear('created_at', $lastMonth->year)
            ->whereMonth('created_at', $lastMonth->month);

        $thisMonth = now();
        $thisMonthQuery = clone $baseQuery;
        $thisMonthQuery->whereYear('created_at', $thisMonth->year)
            ->whereMonth('created_at', $thisMonth->month);

        $lastMonthCount = $lastMonthQuery->count();
        $thisMonthCount = $thisMonthQuery->count();

        $overview['growth_percentage'] = $lastMonthCount > 0 
            ? round((($thisMonthCount - $lastMonthCount) / $lastMonthCount) * 100, 1)
            : 0;

        // Total users
        if ($user->isSuperAdmin()) {
            $overview['total_users'] = User::count();
        } else {
            $overview['total_users'] = User::where('dinas_id', $user->dinas_id)->count();
        }

        return $overview;
    }

    /**
     * Get submission trends over time
     */
    private function getSubmissionTrends($query, $dateFrom, $dateTo)
    {
        $trends = (clone $query)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'total' => $item->total,
                ];
            });

        return $trends;
    }

    /**
     * Get status distribution
     */
    private function getStatusDistribution($query)
    {
        $distribution = (clone $query)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get()
            ->map(function ($item) {
                return [
                    'status' => $item->status,
                    'total' => $item->total,
                    'percentage' => 0, // Will be calculated after
                ];
            });

        $total = $distribution->sum('total');
        
        return $distribution->map(function ($item) use ($total) {
            $item['percentage'] = $total > 0 ? round(($item['total'] / $total) * 100, 1) : 0;
            return $item;
        });
    }

    /**
     * Get average processing time by stage
     */
    private function getProcessingTime($query)
    {
        $avgVerificationTime = (clone $query)
            ->whereNotNull('verified_at')
            ->whereNotNull('submitted_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, submitted_at, verified_at)) as avg_time')
            ->value('avg_time');

        $avgApprovalTime = (clone $query)
            ->whereNotNull('approved_at')
            ->whereNotNull('verified_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, verified_at, approved_at)) as avg_time')
            ->value('avg_time');

        $avgTotalTime = (clone $query)
            ->whereNotNull('approved_at')
            ->whereNotNull('submitted_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, submitted_at, approved_at)) as avg_time')
            ->value('avg_time');

        return [
            'verification' => round($avgVerificationTime ?? 0, 1),
            'approval' => round($avgApprovalTime ?? 0, 1),
            'total' => round($avgTotalTime ?? 0, 1),
        ];
    }

    /**
     * Get dinas performance
     */
    private function getDinasPerformance($user)
    {
        $query = PermitSubmission::query();
        
        // Filter by dinas_id and exclude NULL values
        $query->whereNotNull('dinas_id');
        
        if (!$user->isSuperAdmin() && $user->dinas_id) {
            $query->where('dinas_id', $user->dinas_id);
        }

        $performance = $query
            ->select('dinas_id', 
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "APPROVED" THEN 1 ELSE 0 END) as approved'),
                DB::raw('SUM(CASE WHEN status = "REJECTED" THEN 1 ELSE 0 END) as rejected'),
                DB::raw('AVG(CASE WHEN approved_at IS NOT NULL AND submitted_at IS NOT NULL 
                    THEN TIMESTAMPDIFF(HOUR, submitted_at, approved_at) END) as avg_processing_time')
            )
            ->groupBy('dinas_id')
            ->get()
            ->map(function ($item) {
                $dinas = Dinas::find($item->dinas_id);
                
                // Skip if dinas not found
                if (!$dinas) {
                    return null;
                }
                
                return [
                    'dinas_id' => $item->dinas_id,
                    'dinas_name' => $dinas->name,
                    'total' => $item->total,
                    'approved' => $item->approved,
                    'rejected' => $item->rejected,
                    'approval_rate' => $item->total > 0 ? round(($item->approved / $item->total) * 100, 1) : 0,
                    'avg_processing_time' => round($item->avg_processing_time ?? 0, 1),
                ];
            })
            ->filter() // Remove null values
            ->values(); // Re-index array

        return $performance;
    }

    /**
     * Get user statistics
     */
    private function getUserStatistics($user)
    {
        $userQuery = User::query();
        
        if (!$user->isSuperAdmin() && $user->dinas_id) {
            $userQuery->where('dinas_id', $user->dinas_id);
        }

        // Get active users this month from activity logs
        $activeUserIds = ActivityLog::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->distinct('user_id')
            ->pluck('user_id');

        $stats = [
            'total' => (clone $userQuery)->count(),
            'by_role' => (clone $userQuery)
                ->select('role', DB::raw('COUNT(*) as total'))
                ->groupBy('role')
                ->get()
                ->map(function ($item) {
                    return [
                        'role' => $item->role,
                        'total' => $item->total,
                    ];
                }),
            'verified' => (clone $userQuery)->whereNotNull('email_verified_at')->count(),
            'unverified' => (clone $userQuery)->whereNull('email_verified_at')->count(),
            'active_this_month' => (clone $userQuery)->whereIn('id', $activeUserIds)->count(),
        ];

        return $stats;
    }

    /**
     * Get top templates by submission count
     */
    private function getTopTemplates($query)
    {
        $topTemplates = (clone $query)
            ->whereNotNull('template_id')
            ->select('template_id', DB::raw('COUNT(*) as total'))
            ->groupBy('template_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                $template = \App\Models\PermitTemplate::find($item->template_id);
                
                // Skip if template not found
                if (!$template) {
                    return null;
                }
                
                return [
                    'template_id' => $item->template_id,
                    'template_name' => $template->name,
                    'total' => $item->total,
                ];
            })
            ->filter() // Remove null values
            ->values(); // Re-index array

        return $topTemplates;
    }

    /**
     * Get monthly comparison (current vs previous month)
     */
    private function getMonthlyComparison($query)
    {
        $currentMonth = now();
        $previousMonth = now()->subMonth();

        $currentData = (clone $query)
            ->whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "APPROVED" THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = "REJECTED" THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = "SUBMITTED" THEN 1 ELSE 0 END) as pending
            ')
            ->first();

        $previousData = (clone $query)
            ->whereYear('created_at', $previousMonth->year)
            ->whereMonth('created_at', $previousMonth->month)
            ->selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN status = "APPROVED" THEN 1 ELSE 0 END) as approved,
                SUM(CASE WHEN status = "REJECTED" THEN 1 ELSE 0 END) as rejected,
                SUM(CASE WHEN status = "SUBMITTED" THEN 1 ELSE 0 END) as pending
            ')
            ->first();

        return [
            'current_month' => [
                'month' => $currentMonth->format('F Y'),
                'total' => $currentData->total ?? 0,
                'approved' => $currentData->approved ?? 0,
                'rejected' => $currentData->rejected ?? 0,
                'pending' => $currentData->pending ?? 0,
            ],
            'previous_month' => [
                'month' => $previousMonth->format('F Y'),
                'total' => $previousData->total ?? 0,
                'approved' => $previousData->approved ?? 0,
                'rejected' => $previousData->rejected ?? 0,
                'pending' => $previousData->pending ?? 0,
            ],
        ];
    }

    /**
     * Get activity logs statistics
     */
    public function activityStats(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user->isAdmin()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $days = $request->get('days', 7);
            $dateFrom = now()->subDays($days);

            $stats = [
                'total_activities' => ActivityLog::where('created_at', '>=', $dateFrom)->count(),
                'by_action' => ActivityLog::where('created_at', '>=', $dateFrom)
                    ->select('type as action', DB::raw('COUNT(*) as total'))
                    ->groupBy('type')
                    ->orderByDesc('total')
                    ->limit(10)
                    ->get(),
                'by_user' => ActivityLog::where('created_at', '>=', $dateFrom)
                    ->select('user_id', DB::raw('COUNT(*) as total'))
                    ->groupBy('user_id')
                    ->orderByDesc('total')
                    ->limit(10)
                    ->get()
                    ->map(function ($item) {
                        $user = User::find($item->user_id);
                        return [
                            'user_id' => $item->user_id,
                            'user_name' => $user->name ?? 'Unknown',
                            'total' => $item->total,
                        ];
                    }),
                'daily_activities' => ActivityLog::where('created_at', '>=', $dateFrom)
                    ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get(),
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            \Log::error('Activity stats error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'message' => 'Failed to fetch activity stats',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Export analytics data
     */
    public function export(Request $request)
    {
        $user = $request->user();

        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Get all analytics data
        $data = $this->index($request)->getData();

        // Return as downloadable JSON
        return response()->json($data)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', 'attachment; filename="analytics-' . now()->format('Y-m-d') . '.json"');
    }
}
