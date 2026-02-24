<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\PermitSubmissionResource;
use App\Models\PermitSubmission;
use App\Models\PermitHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends Controller
{
    /**
     * Get verification dashboard data
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Base query
        $query = PermitSubmission::with(['template', 'user', 'dinas', 'documents'])
            ->where('status', 'SUBMITTED');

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
            $query->whereDate('submitted_at', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('submitted_at', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'submitted_at');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $submissions = $query->paginate($perPage);

        return PermitSubmissionResource::collection($submissions);
    }

    /**
     * Get verification statistics
     */
    public function statistics(Request $request)
    {
        $user = $request->user();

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
            'pending_verification' => (clone $query)->where('status', 'SUBMITTED')->count(),
            'verified_today' => (clone $query)
                ->where('status', 'VERIFIED')
                ->whereDate('verified_at', today())
                ->count(),
            'needs_revision' => (clone $query)->where('status', 'REVISION')->count(),
            'total_verified' => (clone $query)
                ->where('status', 'VERIFIED')
                ->whereNotNull('verified_at')
                ->count(),
        ];

        // Average verification time (in hours)
        $avgVerificationTime = (clone $query)
            ->whereNotNull('verified_at')
            ->whereNotNull('submitted_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, submitted_at, verified_at)) as avg_time')
            ->value('avg_time');

        $stats['avg_verification_time'] = round($avgVerificationTime ?? 0, 1);

        // Verification by dinas
        $verificationByDinas = PermitSubmission::where('status', 'SUBMITTED')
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

        $stats['by_dinas'] = $verificationByDinas;

        // Recent activities
        $recentActivities = PermitHistory::with(['submission.template', 'user'])
            ->whereIn('action', ['SUBMITTED', 'VERIFIED', 'REVISION_REQUESTED'])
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
     * Get submission detail for verification
     */
    public function show(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isVerifikator() && !$user->isAdmin()) {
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
     * Verify submission
     */
    public function verify(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isVerifikator() && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$user->isSuperAdmin() && $submission->dinas_id !== $user->dinas_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validation
        if (!$submission->canBeVerified()) {
            return response()->json([
                'message' => 'Pengajuan tidak dapat diverifikasi pada status ini'
            ], 422);
        }

        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($submission, $request, $user) {
            $submission->update([
                'status' => 'VERIFIED',
                'verified_by' => $user->id,
                'verified_at' => now(),
                'verification_notes' => $request->notes,
            ]);

            PermitHistory::log(
                $submission->id,
                $user->id,
                'VERIFIED',
                'SUBMITTED',
                'VERIFIED',
                $request->notes ?? 'Dokumen telah diverifikasi dan lengkap'
            );
        });

        return new PermitSubmissionResource(
            $submission->load(['template', 'user', 'dinas', 'verifier', 'documents'])
        );
    }

    /**
     * Request revision
     */
    public function requestRevision(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isVerifikator() && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$user->isSuperAdmin() && $submission->dinas_id !== $user->dinas_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Can request revision from SUBMITTED status
        if ($submission->status !== 'SUBMITTED') {
            return response()->json([
                'message' => 'Revisi hanya dapat diminta pada status SUBMITTED'
            ], 422);
        }

        $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($submission, $request, $user) {
            $submission->update([
                'status' => 'REVISION',
                'verification_notes' => $request->notes,
            ]);

            PermitHistory::log(
                $submission->id,
                $user->id,
                'REVISION_REQUESTED',
                'SUBMITTED',
                'REVISION',
                $request->notes
            );
        });

        return new PermitSubmissionResource(
            $submission->load(['template', 'user', 'dinas', 'documents'])
        );
    }

    /**
     * Bulk verify submissions
     */
    public function bulkVerify(Request $request)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isVerifikator() && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'submission_ids' => 'required|array',
            'submission_ids.*' => 'required|exists:permit_submissions,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $verified = [];
        $failed = [];

        DB::transaction(function () use ($request, $user, &$verified, &$failed) {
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

                // Check if can be verified
                if (!$submission->canBeVerified()) {
                    $failed[] = [
                        'id' => $submissionId,
                        'reason' => 'Status tidak valid'
                    ];
                    continue;
                }

                $submission->update([
                    'status' => 'VERIFIED',
                    'verified_by' => $user->id,
                    'verified_at' => now(),
                    'verification_notes' => $request->notes,
                ]);

                PermitHistory::log(
                    $submission->id,
                    $user->id,
                    'VERIFIED',
                    'SUBMITTED',
                    'VERIFIED',
                    $request->notes ?? 'Dokumen telah diverifikasi (bulk)'
                );

                $verified[] = $submissionId;
            }
        });

        return response()->json([
            'message' => 'Bulk verification completed',
            'verified' => $verified,
            'failed' => $failed,
            'total_verified' => count($verified),
            'total_failed' => count($failed),
        ]);
    }
}
