<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PermitSubmissionResource;
use App\Models\PermitHistory;
use App\Models\PermitSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermitWorkflowController extends Controller
{
    /**
     * Submit a draft submission.
     */
    public function submit(Request $request, PermitSubmission $submission)
    {
        // Authorization
        if ($submission->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validation
        if (!$submission->canBeSubmitted()) {
            return response()->json([
                'message' => 'Pengajuan tidak dapat disubmit pada status ini'
            ], 422);
        }

        // Check if all required documents are uploaded
        if (!$submission->hasAllRequiredDocuments()) {
            return response()->json([
                'message' => 'Semua dokumen wajib harus diupload sebelum submit'
            ], 422);
        }

        DB::transaction(function () use ($submission, $request) {
            $submission->update([
                'status' => 'SUBMITTED',
                'submitted_at' => now(),
            ]);

            PermitHistory::log(
                $submission->id,
                $request->user()->id,
                'SUBMITTED',
                'DRAFT',
                'SUBMITTED',
                'Pengajuan disubmit untuk verifikasi'
            );
        });

        return new PermitSubmissionResource(
            $submission->load(['template', 'user', 'dinas', 'documents'])
        );
    }

    /**
     * Verify a submitted submission (Verifikator).
     */
    public function verify(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isVerifikator() && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($submission->dinas_id !== $user->dinas_id && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validation
        if (!$submission->canBeVerified()) {
            return response()->json([
                'message' => 'Pengajuan tidak dapat diverifikasi pada status ini'
            ], 422);
        }

        // Check if all documents are verified
        if (!$submission->allDocumentsVerified()) {
            return response()->json([
                'message' => 'Semua dokumen harus diverifikasi terlebih dahulu'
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
     * Request revision (Verifikator).
     */
    public function requestRevision(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isVerifikator() && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($submission->dinas_id !== $user->dinas_id && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Can request revision from SUBMITTED or VERIFIED status
        if (!in_array($submission->status, ['SUBMITTED', 'VERIFIED'])) {
            return response()->json([
                'message' => 'Revisi hanya dapat diminta pada status SUBMITTED atau VERIFIED'
            ], 422);
        }

        $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($submission, $request, $user) {
            $oldStatus = $submission->status;

            $submission->update([
                'status' => 'REVISION',
                'verification_notes' => $request->notes,
            ]);

            PermitHistory::log(
                $submission->id,
                $user->id,
                'REVISION_REQUESTED',
                $oldStatus,
                'REVISION',
                $request->notes
            );
        });

        return new PermitSubmissionResource(
            $submission->load(['template', 'user', 'dinas', 'documents'])
        );
    }

    /**
     * Approve a verified submission (Admin).
     */
    public function approve(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($submission->dinas_id !== $user->dinas_id && !$user->isSuperAdmin()) {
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
     * Reject a submission (Admin).
     */
    public function reject(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($submission->dinas_id !== $user->dinas_id && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Can reject from SUBMITTED or VERIFIED status
        if (!in_array($submission->status, ['SUBMITTED', 'VERIFIED'])) {
            return response()->json([
                'message' => 'Pengajuan hanya dapat ditolak pada status SUBMITTED atau VERIFIED'
            ], 422);
        }

        $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($submission, $request, $user) {
            $oldStatus = $submission->status;

            $submission->update([
                'status' => 'REJECTED',
                'approval_notes' => $request->notes,
            ]);

            PermitHistory::log(
                $submission->id,
                $user->id,
                'REJECTED',
                $oldStatus,
                'REJECTED',
                $request->notes
            );
        });

        return new PermitSubmissionResource(
            $submission->load(['template', 'user', 'dinas', 'documents'])
        );
    }

    /**
     * Cancel a submission (User).
     */
    public function cancel(Request $request, PermitSubmission $submission)
    {
        // Authorization
        if ($submission->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Can only cancel DRAFT, SUBMITTED, or REVISION
        if (!in_array($submission->status, ['DRAFT', 'SUBMITTED', 'REVISION'])) {
            return response()->json([
                'message' => 'Pengajuan tidak dapat dibatalkan pada status ini'
            ], 422);
        }

        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($submission, $request) {
            $oldStatus = $submission->status;

            $submission->update([
                'status' => 'CANCELLED',
            ]);

            PermitHistory::log(
                $submission->id,
                $request->user()->id,
                'CANCELLED',
                $oldStatus,
                'CANCELLED',
                $request->notes ?? 'Pengajuan dibatalkan oleh pemohon'
            );
        });

        return new PermitSubmissionResource(
            $submission->load(['template', 'user', 'dinas', 'documents'])
        );
    }
}
