<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PermitHistory;
use App\Models\PermitSubmission;
use App\Services\PermitPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermitPdfController extends Controller
{
    protected $pdfService;

    public function __construct(PermitPdfService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    /**
     * Generate PDF for approved submission.
     */
    public function generate(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization check
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($submission->dinas_id !== $user->dinas_id && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Generate PDF
        $result = DB::transaction(function () use ($submission, $user) {
            $result = $this->pdfService->generatePdf($submission);

            if ($result['success']) {
                // Log history
                PermitHistory::log(
                    $submission->id,
                    $user->id,
                    'PDF_GENERATED',
                    'APPROVED',
                    'COMPLETED',
                    'PDF surat izin berhasil digenerate'
                );
            }

            return $result;
        });

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message']
            ], 422);
        }

        return response()->json([
            'message' => $result['message'],
            'pdf_url' => url('storage/' . $result['path']),
            'pdf_path' => $result['path']
        ]);
    }

    /**
     * Download PDF.
     */
    public function download(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization check
        // Owner, Admin from same dinas, or SuperAdmin can download
        if ($user->isUser() && $submission->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (($user->isVerifikator() || $user->isAdmin()) && $submission->dinas_id !== $user->dinas_id && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if PDF exists
        if (!$submission->pdf_path) {
            return response()->json([
                'message' => 'PDF belum digenerate'
            ], 404);
        }

        $result = $this->pdfService->downloadPdf($submission);

        if (is_array($result) && !$result['success']) {
            return response()->json([
                'message' => $result['message']
            ], 404);
        }

        return $result;
    }

    /**
     * Preview PDF in browser.
     */
    public function preview(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization check
        if ($user->isUser() && $submission->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (($user->isVerifikator() || $user->isAdmin()) && $submission->dinas_id !== $user->dinas_id && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $result = $this->pdfService->previewPdf($submission);

        if (is_array($result) && !$result['success']) {
            return response()->json([
                'message' => $result['message']
            ], 422);
        }

        return $result;
    }

    /**
     * Regenerate PDF (Admin only).
     */
    public function regenerate(Request $request, PermitSubmission $submission)
    {
        $user = $request->user();

        // Authorization check
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($submission->dinas_id !== $user->dinas_id && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $result = DB::transaction(function () use ($submission, $user) {
            $result = $this->pdfService->regeneratePdf($submission);

            if ($result['success']) {
                // Log history
                PermitHistory::log(
                    $submission->id,
                    $user->id,
                    'PDF_REGENERATED',
                    $submission->status,
                    $submission->status,
                    'PDF surat izin di-regenerate'
                );
            }

            return $result;
        });

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message']
            ], 422);
        }

        return response()->json([
            'message' => $result['message'],
            'pdf_url' => url('storage/' . $result['path']),
            'pdf_path' => $result['path']
        ]);
    }
}
