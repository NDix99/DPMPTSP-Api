<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    protected $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
    }

    /**
     * Get current user's activity logs
     */
    public function myLogs(Request $request)
    {
        $limit = $request->get('limit', 50);
        $logs = $this->activityLogService->getUserLogs($request->user()->id, $limit);

        return response()->json([
            'data' => $logs
        ]);
    }

    /**
     * Get all activity logs (Admin only)
     */
    public function index(Request $request)
    {
        if (!$request->user()->isAdmin() && !$request->user()->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $query = \App\Models\ActivityLog::with('user:id,name,email,role');

        // Filter by type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        // Search by user name, email, or description
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Date range filter
        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Get total count before pagination
        $total = $query->count();

        // Pagination
        $perPage = $request->get('per_page', 50);
        $logs = $query->orderBy('created_at', 'desc')
            ->paginate($perPage);

        // Calculate stats
        $stats = [
            'total' => $total,
            'login' => \App\Models\ActivityLog::where('type', 'login')->count(),
            'logout' => \App\Models\ActivityLog::where('type', 'logout')->count(),
            'create' => \App\Models\ActivityLog::where('type', 'create')->count(),
            'update' => \App\Models\ActivityLog::where('type', 'update')->count(),
            'delete' => \App\Models\ActivityLog::where('type', 'delete')->count(),
        ];

        return response()->json([
            'data' => $logs->items(),
            'pagination' => [
                'current_page' => $logs->currentPage(),
                'per_page' => $logs->perPage(),
                'total' => $logs->total(),
                'last_page' => $logs->lastPage(),
            ],
            'stats' => $stats,
        ]);
    }

    /**
     * Get suspicious activities (Admin only)
     */
    public function suspicious(Request $request)
    {
        if (!$request->user()->isAdmin() && !$request->user()->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $limit = $request->get('limit', 100);
        $logs = $this->activityLogService->getSuspiciousActivities($limit);

        return response()->json([
            'data' => $logs
        ]);
    }

    /**
     * Get activity statistics (Admin only)
     */
    public function stats(Request $request)
    {
        if (!$request->user()->isAdmin() && !$request->user()->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $days = $request->get('days', 7);
        $stats = $this->activityLogService->getStats($days);

        return response()->json($stats);
    }
}
