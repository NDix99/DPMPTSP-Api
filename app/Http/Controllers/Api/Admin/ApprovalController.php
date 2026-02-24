<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PermitSubmissionResource;
use App\Models\PermitSubmission;
use App\Models\PermitHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    /**
     * Get approval dashboard data
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Only admin can approve
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Base query
        $query = PermitSubmission::with(['template', 'user', 'dinas', 'documents', 'verifier'])
            ->where('status', 'VERIFIED');

        // Filter by dinas for non-superadmin
        if (!$user->isSuperAdmin() && $user->dinas_id) {
            $query->where('dinas_id', $user->dinas_id);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('submission_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('template', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by dinas
        if ($request->has('dinas_id') && $request->dinas_id) {
            $query->where('dinas_id', $request->dinas_id);
        }

        // Filter by template
        if ($request->has('template_id') && $request->template_id) {
            $query->where('template_id', $request->template_id);
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('verified_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('verified_at', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'verified_at');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $submissions = $query->paginate($perPage);

        return PermitSubmissionResource::collection($submissions);
    }

    /**
     * Get approval statistics
     */
    public function statistics(Request $request)
    {
        $user = $request->user();

        // Only admin can approve
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Base query
        $query = PermitSubmission::query();

        // Filter by dinas for non-superadmin
        if (!$user->isSuperAdmin() && $user->dinas_id) {
            $query->where('dinas_id', $user->dinas_id);
        }

        // Date range filter
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $stats = [
            'pending_approval' => (clone $query)->where('status', 'VERIFIED')->count(),
            'approved_today' => (clone $query)
                ->where('status', 'APPROVED')
                ->whereDate('approved_at', today())
                ->count(),
            'rejected' => (clone $query)->where('status', 'REJECTED')->count(),
            'total_approved' => (clone $query)
                ->where('status', 'APPROVED')
                ->whereNotNull('approved_at')
                ->count(),
        ];

        // Average approval time (in hours)
        $avgApprovalTime = (clone $query)
            ->whereNotNull('approved_at')
            ->whereNotNull('verified_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, verified_at, approved_at)) as avg_time')
            ->value('avg_time');

        $stats['avg_approval_time'] = round($avgApprovalTime ?? 0, 1);

        // Approval by dinas
        $approvalByDinas = PermitSubmission::where('status', 'VERIFIED')
            ->when(!$user->isSuperAdmin() && $user->dinas_id, function ($q) use ($user) {
                $q->where('dinas_id', $user->dinas_id);
            })
            ->select('dinas_id', DB::raw('count(*) as total'))
            ->groupBy('dinas_id')
            ->get()
            ->map(function ($item) {
                $dinas = \App\Models\Dinas::find($item->dinas_id);
                return [
                    'dinas_id' => $item->dinas_id,
                    'dinas_name' => $dinas->name ?? 'Unknown',
                    'total' => $item->total,
                ];
            });

        $stats['by_dinas'] = $approvalByDinas;

        // Approval rate by month (last 6 months)
        $approvalRate = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $total = (clone $query)
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->whereIn('status', ['APPROVED', 'REJECTED'])
                ->count();
            
            $approved = (clone $query)
                ->whereYear('approved_at', $month->year)
                ->whereMonth('approved_at', $month->month)
                ->where('status', 'APPROVED')
                ->count();
            
            $approvalRate[] = [
                'month' => $month->format('M Y'),
                'total' => $total,
                'approved' => $approved,
                'rate' => $total > 0 ? round(($approved / $total) * 100, 1) : 0,
            ];
        }

        $stats['approval_rate'] = $approvalRate;

        // Recent activities
        $recentActivities = PermitHistory::with(['submission.template', 'user'])
            ->whereIn('action', ['VERIFIED', 'APPROVED', 'REJECTED'])
            ->when(!$user->isSuperAdmin() && $user->dinas_id, function ($q) use ($user) {
                $q->whereHas('submission', function ($q) use ($user) {
                    $q->where('dinas_id', $user->dinas_id);
                });
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($history) {
                return [
                    'id' => $history->id,
                    'submission_number' => $history->submission->submission_number ?? '-',
                    'template_name' => $history->submission->template->name ?? '-',
                    'action' => $history->action,
                    'user_name' => $history->user->name ?? '-',
                    'notes' => $history->notes,
                    'created_at' => $history->created_at,
                ];
            });

        $stats['recent_activities'] = $recentActivities;

        return response()->json($stats);
    }

    /**
     * Get submission detail for approval
     */
    public function show(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$user->isSuperAdmin() && $submission->dinas_id !== $user->dinas_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $submission->load([
            'template',
            'user',
            'dinas',
            'documents',
            'histories.user',
            'verifier',
            'approver'
        ]);

        return new PermitSubmissionResource($submission);
    }

    /**
     * Approve submission
     */
    public function approve(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$user->isSuperAdmin() && $submission->dinas_id !== $user->dinas_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validation
        if (!$submission->canBeApproved()) {
            return response()->json([
                'message' => 'Pengajuan tidak dapat disetujui pada status ini'
            ], 422);
        }

        $request->validate([
            'notes' => 'nullable|string|max:500',
            'expired_at' => 'nullable|date|after:today',
        ]);

        DB::transaction(function () use ($submission, $request, $user) {
            $submission->update([
                'status' => 'APPROVED',
                'approved_by' => $user->id,
                'approved_at' => now(),
                'approval_notes' => $request->notes,
                'expired_at' => $request->expired_at,
            ]);

            PermitHistory::log(
                $submission->id,
                $user->id,
                'APPROVED',
                'VERIFIED',
                'APPROVED',
                $request->notes ?? 'Pengajuan telah disetujui'
            );
        });

        return new PermitSubmissionResource(
            $submission->load(['template', 'user', 'dinas', 'verifier', 'approver', 'documents'])
        );
    }

    /**
     * Reject submission
     */
    public function reject(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$user->isSuperAdmin() && $submission->dinas_id !== $user->dinas_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Can reject from VERIFIED status
        if ($submission->status !== 'VERIFIED') {
            return response()->json([
                'message' => 'Pengajuan hanya dapat ditolak pada status VERIFIED'
            ], 422);
        }

        $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($submission, $request, $user) {
            $submission->update([
                'status' => 'REJECTED',
                'approved_by' => $user->id,
                'approved_at' => now(),
                'approval_notes' => $request->notes,
            ]);

            PermitHistory::log(
                $submission->id,
                $user->id,
                'REJECTED',
                'VERIFIED',
                'REJECTED',
                $request->notes
            );
        });

        return new PermitSubmissionResource(
            $submission->load(['template', 'user', 'dinas', 'documents'])
        );
    }

    /**
     * Bulk approve submissions
     */
    public function bulkApprove(Request $request)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'submission_ids' => 'required|array',
            'submission_ids.*' => 'required|exists:permit_submissions,id',
            'notes' => 'nullable|string|max:500',
            'expired_at' => 'nullable|date|after:today',
        ]);

        $approved = [];
        $failed = [];

        DB::transaction(function () use ($request, $user, &$approved, &$failed) {
            foreach ($request->submission_ids as $submissionId) {
                $submission = PermitSubmission::find($submissionId);

                // Check authorization
                if (!$user->isSuperAdmin() && $submission->dinas_id !== $user->dinas_id) {
                    $failed[] = [
                        'id' => $submissionId,
                        'reason' => 'Unauthorized'
                    ];
                    continue;
                }

                // Check if can be approved
                if (!$submission->canBeApproved()) {
                    $failed[] = [
                        'id' => $submissionId,
                        'reason' => 'Status tidak valid'
                    ];
                    continue;
                }

                $submission->update([
                    'status' => 'APPROVED',
                    'approved_by' => $user->id,
                    'approved_at' => now(),
                    'approval_notes' => $request->notes,
                    'expired_at' => $request->expired_at,
                ]);

                PermitHistory::log(
                    $submission->id,
                    $user->id,
                    'APPROVED',
                    'VERIFIED',
                    'APPROVED',
                    $request->notes ?? 'Pengajuan telah disetujui (bulk)'
                );

                $approved[] = $submissionId;
            }
        });

        return response()->json([
            'message' => 'Bulk approval completed',
            'approved' => $approved,
            'failed' => $failed,
            'total_approved' => count($approved),
            'total_failed' => count($failed),
        ]);
    }
}
