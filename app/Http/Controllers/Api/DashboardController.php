<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PermitSubmission;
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
        
        // Base query for permit submissions
        $query = PermitSubmission::query();
        
        // Filter by dinas for VERIFIKATOR
        if ($user->role === 'VERIFIKATOR' && $user->dinas_id) {
            $query->where('dinas_id', $user->dinas_id);
        }
        
        // Get status counts
        $totalSubmissions = (clone $query)->count();
        $draftCount = (clone $query)->where('status', 'DRAFT')->count();
        $submittedCount = (clone $query)->where('status', 'SUBMITTED')->count();
        $verifiedCount = (clone $query)->where('status', 'VERIFIED')->count();
        $approvedCount = (clone $query)->where('status', 'APPROVED')->count();
        $rejectedCount = (clone $query)->where('status', 'REJECTED')->count();
        $revisionCount = (clone $query)->where('status', 'REVISION')->count();
        
        // Get submissions from last 7 days
        $last7Days = (clone $query)
            ->where('created_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();
        
        // Fill missing dates with 0
        $submissionsPerDay = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $found = $last7Days->firstWhere('date', $date);
            $submissionsPerDay[] = [
                'date' => $date,
                'count' => $found ? $found->count : 0,
            ];
        }
        
        // Get recent submissions (last 5)
        $recentSubmissions = (clone $query)
            ->with(['user:id,name', 'template:id,name', 'dinas:id,name'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($submission) {
                return [
                    'id' => $submission->id,
                    'submission_number' => $submission->submission_number,
                    'applicant' => $submission->user->name ?? 'N/A',
                    'template' => $submission->template->name ?? 'N/A',
                    'dinas' => $submission->dinas->name ?? 'N/A',
                    'status' => $submission->status,
                    'created_at' => $submission->created_at->format('Y-m-d H:i:s'),
                ];
            });

        // Get pending actions count (for verifikator and admin)
        $pendingVerification = 0;
        $pendingApproval = 0;
        
        if ($user->role === 'VERIFIKATOR') {
            $pendingVerification = (clone $query)
                ->where('status', 'SUBMITTED')
                ->count();
        } elseif (in_array($user->role, ['ADMIN', 'SUPERADMIN'])) {
            $pendingVerification = PermitSubmission::where('status', 'SUBMITTED')->count();
            $pendingApproval = PermitSubmission::where('status', 'VERIFIED')->count();
        }
        
        // Get average processing time (in days)
        $avgProcessingTime = (clone $query)
            ->whereNotNull('completed_at')
            ->whereNotNull('submitted_at')
            ->selectRaw('AVG(DATEDIFF(completed_at, submitted_at)) as avg_days')
            ->value('avg_days');
        
        // Get completion rate
        $completedCount = (clone $query)
            ->whereIn('status', ['APPROVED', 'REJECTED'])
            ->count();
        $completionRate = $totalSubmissions > 0 
            ? round(($completedCount / $totalSubmissions) * 100, 1) 
            : 0;
        
        // Get approval rate (from completed submissions)
        $approvalRate = $completedCount > 0 
            ? round(($approvedCount / $completedCount) * 100, 1) 
            : 0;
        
        return response()->json([
            'total_submissions' => $totalSubmissions,
            'draft_count' => $draftCount,
            'submitted_count' => $submittedCount,
            'verified_count' => $verifiedCount,
            'approved_count' => $approvedCount,
            'rejected_count' => $rejectedCount,
            'revision_count' => $revisionCount,
            'pending_verification' => $pendingVerification,
            'pending_approval' => $pendingApproval,
            'avg_processing_time' => round($avgProcessingTime ?? 0, 1),
            'completion_rate' => $completionRate,
            'approval_rate' => $approvalRate,
            'submissions_per_day' => $submissionsPerDay,
            'recent_submissions' => $recentSubmissions,
        ]);
    }

    /**
     * Get detailed statistics for analytics page
     */
    public function detailedStats(Request $request)
    {
        $user = $request->user();
        
        // Base query
        $query = PermitSubmission::query();
        
        // Filter by dinas for VERIFIKATOR
        if ($user->role === 'VERIFIKATOR' && $user->dinas_id) {
            $query->where('dinas_id', $user->dinas_id);
        }
        
        // Get submissions by status for last 30 days
        $last30Days = (clone $query)
            ->where('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, status, COUNT(*) as count')
            ->groupBy('date', 'status')
            ->orderBy('date', 'asc')
            ->get();
        
        // Format data for chart
        $statusTrend = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayData = [
                'date' => $date,
                'DRAFT' => 0,
                'SUBMITTED' => 0,
                'VERIFIED' => 0,
                'APPROVED' => 0,
                'REJECTED' => 0,
                'REVISION' => 0,
            ];
            
            $daySubmissions = $last30Days->where('date', $date);
            foreach ($daySubmissions as $submission) {
                $dayData[$submission->status] = $submission->count;
            }
            
            $statusTrend[] = $dayData;
        }
        
        // Get submissions by dinas
        $byDinas = PermitSubmission::query()
            ->when($user->role === 'VERIFIKATOR' && $user->dinas_id, function ($q) use ($user) {
                $q->where('dinas_id', $user->dinas_id);
            })
            ->selectRaw('dinas_id, COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN status = "APPROVED" THEN 1 ELSE 0 END) as approved')
            ->selectRaw('SUM(CASE WHEN status = "REJECTED" THEN 1 ELSE 0 END) as rejected')
            ->selectRaw('SUM(CASE WHEN status = "SUBMITTED" THEN 1 ELSE 0 END) as pending')
            ->groupBy('dinas_id')
            ->with('dinas:id,name')
            ->get()
            ->map(function ($item) {
                return [
                    'dinas' => $item->dinas->name ?? 'N/A',
                    'total' => $item->total,
                    'approved' => $item->approved,
                    'rejected' => $item->rejected,
                    'pending' => $item->pending,
                    'approval_rate' => $item->total > 0 
                        ? round(($item->approved / $item->total) * 100, 1) 
                        : 0,
                ];
            });
        
        // Get submissions by template
        $byTemplate = (clone $query)
            ->selectRaw('template_id, COUNT(*) as count')
            ->groupBy('template_id')
            ->with('template:id,name')
            ->orderBy('count', 'desc')
            ->take(10)
            ->get()
            ->map(function ($item) {
                return [
                    'template' => $item->template->name ?? 'N/A',
                    'count' => $item->count,
                ];
            });
        
        // Get monthly comparison (current vs previous month)
        $currentMonth = (clone $query)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        $previousMonth = (clone $query)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->subMonth()->year)
            ->count();
        
        $monthlyGrowth = $previousMonth > 0 
            ? round((($currentMonth - $previousMonth) / $previousMonth) * 100, 1) 
            : 0;
        
        // Get processing time by status
        $processingTimes = [
            'verification' => (clone $query)
                ->whereNotNull('verified_at')
                ->whereNotNull('submitted_at')
                ->selectRaw('AVG(DATEDIFF(verified_at, submitted_at)) as avg_days')
                ->value('avg_days'),
            'approval' => (clone $query)
                ->whereNotNull('approved_at')
                ->whereNotNull('verified_at')
                ->selectRaw('AVG(DATEDIFF(approved_at, verified_at)) as avg_days')
                ->value('avg_days'),
            'total' => (clone $query)
                ->whereNotNull('completed_at')
                ->whereNotNull('submitted_at')
                ->selectRaw('AVG(DATEDIFF(completed_at, submitted_at)) as avg_days')
                ->value('avg_days'),
        ];
        
        // Get top applicants
        $topApplicants = (clone $query)
            ->selectRaw('user_id, COUNT(*) as count')
            ->groupBy('user_id')
            ->with('user:id,name')
            ->orderBy('count', 'desc')
            ->take(10)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->user->name ?? 'N/A',
                    'count' => $item->count,
                ];
            });
        
        return response()->json([
            'status_trend' => $statusTrend,
            'by_dinas' => $byDinas,
            'by_template' => $byTemplate,
            'monthly_comparison' => [
                'current_month' => $currentMonth,
                'previous_month' => $previousMonth,
                'growth_percentage' => $monthlyGrowth,
            ],
            'processing_times' => [
                'verification' => round($processingTimes['verification'] ?? 0, 1),
                'approval' => round($processingTimes['approval'] ?? 0, 1),
                'total' => round($processingTimes['total'] ?? 0, 1),
            ],
            'top_applicants' => $topApplicants,
        ]);
    }
}
