<?php

namespace App\Http\Controllers\Api;

use App\Helpers\PermitHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePermitSubmissionRequest;
use App\Http\Requests\UpdatePermitSubmissionRequest;
use App\Http\Resources\PermitSubmissionResource;
use App\Models\PermitHistory;
use App\Models\PermitSubmission;
use App\Models\PermitTemplate;
use App\Services\PermitNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermitSubmissionController extends Controller
{
    protected $notificationService;

    public function __construct(PermitNotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $query = PermitSubmission::with(['template', 'user', 'dinas']);

        // Role-based filtering
        if ($user->isUser()) {
            // Regular users only see their own submissions
            $query->byUser($user->id);
        } elseif ($user->isVerifikator()) {
            // Verifikator: hanya permohonan dari dinas mereka
            if ($user->dinas_id) {
                $query->byDinas($user->dinas_id);
            }
        } elseif ($user->isAdmin()) {
            // Admin: hanya permohonan yang sudah diverifikasi (VERIFIED status)
            $query->whereIn('status', ['VERIFIED', 'COMPLETED', 'REJECTED']);
        }
        // SuperAdmin sees all submissions regardless of status

        // Filter by status
        if ($request->has('status')) {
            $query->status($request->status);
        }

        // Filter by template
        if ($request->has('template_id')) {
            $query->where('template_id', $request->template_id);
        }

        // Search by submission number
        if ($request->has('search')) {
            $query->where('submission_number', 'like', "%{$request->search}%");
        }

        // Load relationships if requested
        if ($request->boolean('with_documents')) {
            $query->with('documents');
        }

        if ($request->boolean('with_histories')) {
            $query->with('histories.user');
        }

        $submissions = $query->recent()->paginate($request->per_page ?? 15);

        return PermitSubmissionResource::collection($submissions);
    }

    /**
     * Get current user's submissions
     */
    public function mySubmissions(Request $request)
    {
        $user = $request->user();
        $query = PermitSubmission::with(['template.dinas', 'dinas'])
            ->byUser($user->id);

        // Filter by status
        if ($request->has('status')) {
            $query->status($request->status);
        }

        // Search by submission number
        if ($request->has('search')) {
            $query->where('submission_number', 'like', "%{$request->search}%");
        }

        // Load relationships if requested
        if ($request->boolean('with_documents')) {
            $query->with('documents');
        }

        if ($request->boolean('with_histories')) {
            $query->with('histories.user');
        }

        $submissions = $query->recent()->paginate($request->per_page ?? 15);

        return PermitSubmissionResource::collection($submissions);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePermitSubmissionRequest $request)
    {
        $template = PermitTemplate::findOrFail($request->template_id);

        $submission = DB::transaction(function () use ($request, $template) {
            $submission = PermitSubmission::create([
                'submission_number' => PermitHelper::generateSubmissionNumber($template->code),
                'template_id' => $template->id,
                'user_id' => $request->user()->id,
                'dinas_id' => $template->dinas_id,
                'form_data' => $request->form_data,
                'notes' => $request->notes,
                'status' => 'DRAFT',
            ]);

            // Log history
            PermitHistory::log(
                $submission->id,
                $request->user()->id,
                'CREATED',
                null,
                'DRAFT',
                'Pengajuan dibuat'
            );

            return $submission;
        });

        return new PermitSubmissionResource(
            $submission->load(['template', 'user', 'dinas'])
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, PermitSubmission $permitSubmission)
    {
        $user = $request->user();

        // Authorization check
        if ($user->isUser() && $permitSubmission->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (($user->isVerifikator() || $user->isAdmin()) && $permitSubmission->dinas_id !== $user->dinas_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return new PermitSubmissionResource(
            $permitSubmission->load([
                'template',
                'user',
                'dinas',
                'verifier',
                'approver',
                'documents',
                'histories.user'
            ])
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePermitSubmissionRequest $request, PermitSubmission $permitSubmission)
    {
        $oldData = $permitSubmission->form_data;

        $permitSubmission->update($request->validated());

        // Log if form_data changed
        if ($request->has('form_data') && $oldData !== $request->form_data) {
            PermitHistory::log(
                $permitSubmission->id,
                $request->user()->id,
                'REVISED',
                $permitSubmission->status,
                $permitSubmission->status,
                'Data pengajuan diperbarui'
            );
        }

        return new PermitSubmissionResource(
            $permitSubmission->load(['template', 'user', 'dinas'])
        );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, PermitSubmission $permitSubmission)
    {
        $user = $request->user();

        // Only owner can delete, and only if DRAFT
        if ($permitSubmission->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($permitSubmission->status !== 'DRAFT') {
            return response()->json([
                'message' => 'Hanya pengajuan dengan status DRAFT yang dapat dihapus'
            ], 422);
        }

        $permitSubmission->delete();

        return response()->json([
            'message' => 'Pengajuan berhasil dihapus'
        ]);
    }

    /**
     * Submit a permit submission
     */
    public function submit(Request $request, PermitSubmission $permitSubmission)
    {
        $user = $request->user();

        // Authorization check
        if ($permitSubmission->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validate status
        if (!$permitSubmission->canBeSubmitted()) {
            return response()->json([
                'message' => 'Pengajuan tidak dapat disubmit. Status saat ini: ' . $permitSubmission->status
            ], 422);
        }

        // Validate documents
        if (!$permitSubmission->hasAllRequiredDocuments()) {
            return response()->json([
                'message' => 'Dokumen belum lengkap. Mohon upload semua dokumen yang diperlukan.'
            ], 422);
        }

        DB::transaction(function () use ($permitSubmission, $user) {
            // Update submission
            $permitSubmission->update([
                'status' => 'SUBMITTED',
                'submitted_at' => now(),
            ]);

            // Log history
            PermitHistory::log(
                $permitSubmission->id,
                $user->id,
                'SUBMITTED',
                'DRAFT',
                'SUBMITTED',
                'Pengajuan disubmit oleh pemohon'
            );

            // 🔔 Send notifications
            $this->notificationService->notifyNewSubmission($permitSubmission);
        });

        return new PermitSubmissionResource(
            $permitSubmission->fresh()->load(['template', 'dinas', 'documents'])
        );
    }

    /**
     * Verify a permit submission (Verificator only)
     */
    public function verify(Request $request, PermitSubmission $permitSubmission)
    {
        $request->validate([
            'action' => 'required|in:verified,revision,rejected',
            'notes' => 'required|string|max:1000',
        ]);

        $user = $request->user();

        // Authorization check
        if (!$user->isVerifikator() || $user->dinas_id !== $permitSubmission->dinas_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validate status
        if (!$permitSubmission->canBeVerified()) {
            return response()->json([
                'message' => 'Pengajuan tidak dapat diverifikasi. Status saat ini: ' . $permitSubmission->status
            ], 422);
        }

        $action = $request->action;
        $statusMap = [
            'verified' => 'VERIFIED',
            'revision' => 'REVISION',
            'rejected' => 'REJECTED',
        ];

        DB::transaction(function () use ($permitSubmission, $user, $action, $statusMap, $request) {
            $oldStatus = $permitSubmission->status;
            $newStatus = $statusMap[$action];

            // Update submission
            $permitSubmission->update([
                'status' => $newStatus,
                'verified_by' => $user->id,
                'verified_at' => now(),
                'verification_notes' => $request->notes,
            ]);

            // Log history
            PermitHistory::log(
                $permitSubmission->id,
                $user->id,
                strtoupper($action),
                $oldStatus,
                $newStatus,
                $request->notes
            );

            // 🔔 Send notifications
            $this->notificationService->notifyVerificationCompleted($permitSubmission, $action);
        });

        return new PermitSubmissionResource(
            $permitSubmission->fresh()->load(['template', 'dinas', 'verifier', 'documents'])
        );
    }

    /**
     * Approve or reject a permit submission (Admin only)
     */
    public function approve(Request $request, PermitSubmission $permitSubmission)
    {
        $request->validate([
            'action' => 'required|in:approved,rejected',
            'notes' => 'nullable|string|max:1000',
            'expired_at' => 'nullable|date|after:today',
        ]);

        $user = $request->user();

        // Authorization check
        if (!$user->isAdmin()) {
            return response()->json(['message' => 'Unauthorized. Admin only.'], 403);
        }

        // Validate status
        if (!$permitSubmission->canBeApproved()) {
            return response()->json([
                'message' => 'Pengajuan tidak dapat disetujui. Status saat ini: ' . $permitSubmission->status
            ], 422);
        }

        $action = $request->action;

        DB::transaction(function () use ($permitSubmission, $user, $action, $request) {
            $oldStatus = $permitSubmission->status;
            $newStatus = $action === 'approved' ? 'COMPLETED' : 'REJECTED';

            // Update submission
            $updateData = [
                'status' => $newStatus,
                'approved_by' => $user->id,
                'approved_at' => now(),
                'approval_notes' => $request->notes,
            ];

            if ($action === 'approved') {
                $updateData['completed_at'] = now();
                $updateData['expired_at'] = $request->expired_at ?? now()->addYear();
            }

            $permitSubmission->update($updateData);

            // Log history
            PermitHistory::log(
                $permitSubmission->id,
                $user->id,
                strtoupper($action),
                $oldStatus,
                $newStatus,
                $request->notes ?? ($action === 'approved' ? 'Pengajuan disetujui' : 'Pengajuan ditolak')
            );

            // 🔔 Send notifications
            $this->notificationService->notifyApprovalCompleted($permitSubmission, $action);
        });

        return new PermitSubmissionResource(
            $permitSubmission->fresh()->load(['template', 'dinas', 'verifier', 'approver', 'documents'])
        );
    }

    /**
     * Resubmit after revision
     */
    public function resubmit(Request $request, PermitSubmission $permitSubmission)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $user = $request->user();

        // Authorization check
        if ($permitSubmission->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Validate status
        if ($permitSubmission->status !== 'REVISION') {
            return response()->json([
                'message' => 'Pengajuan tidak dalam status revisi'
            ], 422);
        }

        // Validate documents
        if (!$permitSubmission->hasAllRequiredDocuments()) {
            return response()->json([
                'message' => 'Dokumen belum lengkap. Mohon upload semua dokumen yang diperlukan.'
            ], 422);
        }

        DB::transaction(function () use ($permitSubmission, $user, $request) {
            // Update submission
            $permitSubmission->update([
                'status' => 'SUBMITTED',
                'submitted_at' => now(),
                'notes' => $request->notes,
            ]);

            // Log history
            PermitHistory::log(
                $permitSubmission->id,
                $user->id,
                'RESUBMITTED',
                'REVISION',
                'SUBMITTED',
                'Dokumen revisi telah diupload dan disubmit kembali'
            );

            // 🔔 Send notifications
            $this->notificationService->notifyRevisionUploaded($permitSubmission);
        });

        return new PermitSubmissionResource(
            $permitSubmission->fresh()->load(['template', 'dinas', 'documents'])
        );
    }

    /**
     * Get user notifications
     */
    public function getNotifications(Request $request)
    {
        $user = $request->user();

        $notifications = $user->notifications()
            ->when($request->unread_only, function ($query) {
                return $query->whereNull('read_at');
            })
            ->when($request->type, function ($query, $type) {
                return $query->where('type', 'like', "%{$type}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15);

        $stats = $this->notificationService->getNotificationStats($user);

        return response()->json([
            'notifications' => $notifications,
            'stats' => $stats,
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markNotificationAsRead(Request $request, $notificationId)
    {
        $user = $request->user();

        $success = $this->notificationService->markAsRead($user, $notificationId);

        if (!$success) {
            return response()->json(['message' => 'Notification not found'], 404);
        }

        return response()->json(['message' => 'Notification marked as read']);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllNotificationsAsRead(Request $request)
    {
        $user = $request->user();

        $this->notificationService->markAllAsRead($user);

        return response()->json(['message' => 'All notifications marked as read']);
    }

    /**
     * User submit (for dynamic forms)
     */
    public function userSubmit(Request $request)
    {
        $request->validate([
            'formId' => 'required|exists:permit_templates,id',
            'submissionData' => 'required|array',
            'status' => 'required|in:DRAFT,SUBMITTED',
        ]);

        $template = PermitTemplate::findOrFail($request->formId);

        if (!$template->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Form tidak aktif'
            ], 422);
        }

        $submission = DB::transaction(function () use ($request, $template) {
            $status = $request->status;
            
            $submission = PermitSubmission::create([
                'submission_number' => PermitHelper::generateSubmissionNumber($template->code),
                'template_id' => $template->id,
                'user_id' => $request->user()->id,
                'dinas_id' => $template->dinas_id,
                'form_data' => $request->submissionData,
                'notes' => $request->notes ?? null,
                'status' => $status,
                'submitted_at' => $status === 'SUBMITTED' ? now() : null,
            ]);

            // Log history
            PermitHistory::log(
                $submission->id,
                $request->user()->id,
                $status === 'SUBMITTED' ? 'SUBMITTED' : 'CREATED',
                null,
                $status,
                $status === 'SUBMITTED' ? 'Pengajuan disubmit' : 'Pengajuan dibuat sebagai draft'
            );

            // Send notifications if submitted
            if ($status === 'SUBMITTED') {
                $this->notificationService->notifyNewSubmission($submission);
            }

            return $submission;
        });

        return response()->json([
            'success' => true,
            'message' => $request->status === 'SUBMITTED' ? 'Permohonan berhasil diajukan' : 'Draft berhasil disimpan',
            'data' => [
                'id' => $submission->id,
                'submission_number' => $submission->submission_number,
                'status' => $submission->status,
                'created_at' => $submission->created_at,
            ],
        ]);
    }

    /**
     * User update submission (for dynamic forms)
     */
    public function userUpdate(Request $request, PermitSubmission $permitSubmission)
    {
        $user = $request->user();

        // Authorization check
        if ($permitSubmission->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Can only update DRAFT or REVISION status
        if (!in_array($permitSubmission->status, ['DRAFT', 'REVISION'])) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya dapat mengupdate permohonan dengan status DRAFT atau REVISION'
            ], 422);
        }

        $request->validate([
            'submissionData' => 'sometimes|array',
            'status' => 'sometimes|in:DRAFT,SUBMITTED',
        ]);

        $oldStatus = $permitSubmission->status;
        $newStatus = $request->status ?? $oldStatus;

        DB::transaction(function () use ($permitSubmission, $request, $oldStatus, $newStatus, $user) {
            $updateData = [];

            if ($request->has('submissionData')) {
                $updateData['form_data'] = $request->submissionData;
            }

            if ($request->has('status')) {
                $updateData['status'] = $newStatus;
                if ($newStatus === 'SUBMITTED') {
                    $updateData['submitted_at'] = now();
                }
            }

            $permitSubmission->update($updateData);

            // Log history
            if ($oldStatus !== $newStatus) {
                PermitHistory::log(
                    $permitSubmission->id,
                    $user->id,
                    $newStatus === 'SUBMITTED' ? 'SUBMITTED' : 'UPDATED',
                    $oldStatus,
                    $newStatus,
                    $newStatus === 'SUBMITTED' ? 'Pengajuan disubmit' : 'Data pengajuan diperbarui'
                );

                // Send notifications if submitted
                if ($newStatus === 'SUBMITTED') {
                    if ($oldStatus === 'REVISION') {
                        $this->notificationService->notifyRevisionUploaded($permitSubmission);
                    } else {
                        $this->notificationService->notifyNewSubmission($permitSubmission);
                    }
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => $newStatus === 'SUBMITTED' ? 'Permohonan berhasil diajukan' : 'Permohonan berhasil diperbarui',
            'data' => [
                'id' => $permitSubmission->id,
                'submission_number' => $permitSubmission->submission_number,
                'status' => $permitSubmission->status,
                'updated_at' => $permitSubmission->updated_at,
            ],
        ]);
    }

    /**
     * Generate PDF for submission
     */
    public function generatePdf(Request $request, PermitSubmission $permitSubmission)
    {
        $user = $request->user();

        // Authorization check
        if ($user->isUser() && $permitSubmission->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Load relationships
        $permitSubmission->load(['template', 'user', 'dinas']);

        // Check if submission is not draft
        if ($permitSubmission->status === 'DRAFT') {
            return response()->json([
                'success' => false,
                'message' => 'PDF tidak dapat diunduh untuk permohonan dengan status DRAFT'
            ], 422);
        }

        try {
            // Prepare data for template
            $formData = is_string($permitSubmission->form_data) 
                ? json_decode($permitSubmission->form_data, true) 
                : $permitSubmission->form_data;

            // Convert array values to string for template
            $formData = $this->prepareDataForPdf($formData);

            // Generate nomor_surat if not exists
            if (empty($formData['nomor_surat'])) {
                $formData['nomor_surat'] = $permitSubmission->submission_number;
            }

            // Add tanggal_terbit if not exists
            if (empty($formData['tanggal_terbit'])) {
                $formData['tanggal_terbit'] = $permitSubmission->approved_at 
                    ? $permitSubmission->approved_at->format('d F Y') 
                    : now()->format('d F Y');
            }

            // Use blade_template_name from template model
            $viewName = $permitSubmission->template->blade_template_name;

            // Generate PDF using dompdf
            $pdf = \PDF::loadView($viewName, [
                'data' => $formData,
                'submission' => $permitSubmission,
                'template' => $permitSubmission->template,
                'user' => $permitSubmission->user,
                'dinas' => $permitSubmission->dinas,
            ]);

            // Set paper size and orientation
            $pdf->setPaper('A4', 'portrait');

            // Generate filename (replace / with -)
            $filename = str_replace('/', '-', $permitSubmission->submission_number) . '.pdf';

            // Return PDF as download
            return $pdf->download($filename);

        } catch (\Exception $e) {
            \Log::error('PDF Generation Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Prepare data for PDF by converting arrays to strings
     */
    private function prepareDataForPdf($data)
    {
        if (!is_array($data)) {
            return $data;
        }

        $prepared = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                // Handle koordinat_batas array
                if ($key === 'koordinat_batas') {
                    $prepared[$key] = json_encode($value);
                }
                // Handle address_madiun type - already flattened, skip
                else if (isset($value['detail']) || isset($value['kelurahan'])) {
                    // This is already flattened address data, keep as is
                    continue;
                }
                // Handle other arrays - convert to comma separated string
                else {
                    $prepared[$key] = implode(', ', array_filter($value, function($v) {
                        return !is_array($v);
                    }));
                }
            } else {
                $prepared[$key] = $value;
            }
        }

        return $prepared;
    }
}
