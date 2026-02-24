<?php

namespace App\Http\Controllers\Api;

use App\Helpers\PermitHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\UploadPermitDocumentRequest;
use App\Http\Resources\PermitDocumentResource;
use App\Models\PermitDocument;
use App\Models\PermitHistory;
use App\Models\PermitSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PermitDocumentController extends Controller
{
    /**
     * Display a listing of documents for a submission.
     */
    public function index(Request $request, $submissionId)
    {
        $submission = PermitSubmission::findOrFail($submissionId);
        
        // Authorization check
        $user = $request->user();
        if ($user->isUser() && $submission->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $documents = $submission->documents()->with('verifier')->get();

        return PermitDocumentResource::collection($documents);
    }

    /**
     * Upload a document.
     */
    public function store(UploadPermitDocumentRequest $request)
    {
        $submission = PermitSubmission::findOrFail($request->submission_id);

        // Authorization check
        if ($submission->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if submission is editable
        if (!$submission->isEditable() && $submission->status !== 'SUBMITTED') {
            return response()->json([
                'message' => 'Dokumen tidak dapat diupload pada status ini'
            ], 422);
        }

        // Validate file
        $file = $request->file('file');
        $validation = PermitHelper::validateFileUpload($file);
        
        if (!$validation['valid']) {
            return response()->json(['message' => $validation['message']], 422);
        }

        $document = DB::transaction(function () use ($request, $submission, $file) {
            // Store file
            $path = $file->store('permits/documents', 'public');

            // Create document record
            $document = PermitDocument::create([
                'submission_id' => $submission->id,
                'document_type' => $request->document_type,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'status' => 'PENDING',
            ]);

            // Log history
            PermitHistory::log(
                $submission->id,
                $request->user()->id,
                'DOCUMENT_UPLOADED',
                $submission->status,
                $submission->status,
                "Dokumen {$request->document_type} diupload"
            );

            return $document;
        });

        return new PermitDocumentResource($document);
    }

    /**
     * Display the specified document.
     */
    public function show(Request $request, PermitDocument $permitDocument)
    {
        $submission = $permitDocument->submission;
        
        // Authorization check
        $user = $request->user();
        if ($user->isUser() && $submission->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return new PermitDocumentResource($permitDocument->load('verifier'));
    }

    /**
     * Verify a document (Verifikator only).
     */
    public function verify(Request $request, PermitDocument $permitDocument)
    {
        $user = $request->user();

        // Only verifikator or admin can verify
        if (!$user->isVerifikator() && !$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:VERIFIED,REJECTED',
            'notes' => 'nullable|string|max:500',
        ]);

        $submission = $permitDocument->submission;

        // Check dinas
        if ($submission->dinas_id !== $user->dinas_id && !$user->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        DB::transaction(function () use ($request, $permitDocument, $submission, $user) {
            $permitDocument->update([
                'status' => $request->status,
                'verified_by' => $user->id,
                'verified_at' => now(),
                'verification_notes' => $request->notes,
            ]);

            // Log history
            $action = $request->status === 'VERIFIED' ? 'DOCUMENT_VERIFIED' : 'DOCUMENT_REJECTED';
            PermitHistory::log(
                $submission->id,
                $user->id,
                $action,
                $submission->status,
                $submission->status,
                "Dokumen {$permitDocument->document_type} " . 
                ($request->status === 'VERIFIED' ? 'diverifikasi' : 'ditolak') .
                ($request->notes ? ": {$request->notes}" : '')
            );
        });

        return new PermitDocumentResource($permitDocument->load('verifier'));
    }

    /**
     * Delete a document.
     */
    public function destroy(Request $request, PermitDocument $permitDocument)
    {
        $submission = $permitDocument->submission;

        // Authorization check
        if ($submission->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if submission is editable
        if (!$submission->isEditable()) {
            return response()->json([
                'message' => 'Dokumen tidak dapat dihapus pada status ini'
            ], 422);
        }

        DB::transaction(function () use ($permitDocument, $submission, $request) {
            // Delete file from storage
            if (Storage::disk('public')->exists($permitDocument->file_path)) {
                Storage::disk('public')->delete($permitDocument->file_path);
            }

            // Log history
            PermitHistory::log(
                $submission->id,
                $request->user()->id,
                'DOCUMENT_DELETED',
                $submission->status,
                $submission->status,
                "Dokumen {$permitDocument->document_type} dihapus"
            );

            $permitDocument->delete();
        });

        return response()->json([
            'message' => 'Dokumen berhasil dihapus'
        ]);
    }

    /**
     * Simple file upload for form builder (returns base64 or URL)
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        
        // Validate file
        $validation = PermitHelper::validateFileUpload($file);
        
        if (!$validation['valid']) {
            return response()->json([
                'success' => false,
                'error' => $validation['message']
            ], 422);
        }

        try {
            // Store file
            $path = $file->store('permits/temp', 'public');
            $url = Storage::disk('public')->url($path);

            return response()->json([
                'success' => true,
                'data' => [
                    'fileName' => $file->getClientOriginalName(),
                    'fileUrl' => $url,
                    'filePath' => $path,
                    'fileType' => $file->getMimeType(),
                    'fileSize' => $file->getSize(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal mengupload file: ' . $e->getMessage()
            ], 500);
        }
    }
}
