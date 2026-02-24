# Contoh Implementasi Notifikasi di Controller

## Setup Service di Controller

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PermitSubmission;
use App\Services\PermitNotificationService;
use Illuminate\Http\Request;

class PermitSubmissionController extends Controller
{
    protected $notificationService;

    public function __construct(PermitNotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    // ... methods below
}
```

---

## 1. Submit Pengajuan

```php
/**
 * Submit a permit submission
 */
public function submit(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);

    // Validate ownership
    if ($submission->user_id !== auth()->id()) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    // Validate status
    if (!$submission->canBeSubmitted()) {
        return response()->json([
            'message' => 'Pengajuan tidak dapat disubmit'
        ], 400);
    }

    // Validate documents
    if (!$submission->hasAllRequiredDocuments()) {
        return response()->json([
            'message' => 'Dokumen belum lengkap'
        ], 400);
    }

    // Update submission
    $submission->update([
        'status' => 'SUBMITTED',
        'submitted_at' => now(),
    ]);

    // Create history
    $submission->histories()->create([
        'action' => 'SUBMITTED',
        'user_id' => auth()->id(),
        'notes' => 'Pengajuan disubmit oleh pemohon',
    ]);

    // 🔔 Send notifications
    $this->notificationService->notifyNewSubmission($submission);

    return response()->json([
        'message' => 'Pengajuan berhasil disubmit',
        'data' => $submission->load(['template', 'dinas', 'documents'])
    ]);
}
```

---

## 2. Verifikasi Pengajuan

```php
/**
 * Verify a permit submission (Verificator only)
 */
public function verify(Request $request, $id)
{
    $request->validate([
        'action' => 'required|in:verified,revision,rejected',
        'notes' => 'required|string|max:1000',
    ]);

    $submission = PermitSubmission::findOrFail($id);

    // Validate role and dinas
    if (!auth()->user()->isVerifikator() || auth()->user()->dinas_id !== $submission->dinas_id) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    // Validate status
    if (!$submission->canBeVerified()) {
        return response()->json([
            'message' => 'Pengajuan tidak dapat diverifikasi'
        ], 400);
    }

    $action = $request->action;
    $statusMap = [
        'verified' => 'VERIFIED',
        'revision' => 'REVISION',
        'rejected' => 'REJECTED',
    ];

    // Update submission
    $submission->update([
        'status' => $statusMap[$action],
        'verified_by' => auth()->id(),
        'verified_at' => now(),
        'verification_notes' => $request->notes,
    ]);

    // Create history
    $submission->histories()->create([
        'action' => strtoupper($action),
        'user_id' => auth()->id(),
        'notes' => $request->notes,
    ]);

    // 🔔 Send notifications
    $this->notificationService->notifyVerificationCompleted($submission, $action);

    return response()->json([
        'message' => 'Verifikasi berhasil',
        'data' => $submission->load(['template', 'dinas', 'verifier', 'documents'])
    ]);
}
```

---

## 3. Approval Pengajuan (Admin)

```php
/**
 * Approve or reject a permit submission (Admin only)
 */
public function approve(Request $request, $id)
{
    $request->validate([
        'action' => 'required|in:approved,rejected',
        'notes' => 'nullable|string|max:1000',
        'expired_at' => 'nullable|date|after:today', // Untuk approved
    ]);

    $submission = PermitSubmission::findOrFail($id);

    // Validate role
    if (!auth()->user()->isAdmin()) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    // Validate status
    if (!$submission->canBeApproved()) {
        return response()->json([
            'message' => 'Pengajuan tidak dapat disetujui'
        ], 400);
    }

    $action = $request->action;

    // Update submission
    $updateData = [
        'status' => $action === 'approved' ? 'COMPLETED' : 'REJECTED',
        'approved_by' => auth()->id(),
        'approved_at' => now(),
        'approval_notes' => $request->notes,
    ];

    if ($action === 'approved') {
        $updateData['completed_at'] = now();
        $updateData['expired_at'] = $request->expired_at ?? now()->addYear();
        
        // Generate PDF if needed
        // $updateData['pdf_path'] = $this->generatePermitPDF($submission);
    }

    $submission->update($updateData);

    // Create history
    $submission->histories()->create([
        'action' => strtoupper($action),
        'user_id' => auth()->id(),
        'notes' => $request->notes ?? ($action === 'approved' ? 'Pengajuan disetujui' : 'Pengajuan ditolak'),
    ]);

    // 🔔 Send notifications
    $this->notificationService->notifyApprovalCompleted($submission, $action);

    return response()->json([
        'message' => $action === 'approved' ? 'Pengajuan berhasil disetujui' : 'Pengajuan ditolak',
        'data' => $submission->load(['template', 'dinas', 'verifier', 'approver', 'documents'])
    ]);
}
```

---

## 4. Upload Revisi

```php
/**
 * Resubmit after revision
 */
public function resubmit(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);

    // Validate ownership
    if ($submission->user_id !== auth()->id()) {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    // Validate status
    if ($submission->status !== 'REVISION') {
        return response()->json([
            'message' => 'Pengajuan tidak dalam status revisi'
        ], 400);
    }

    // Validate documents
    if (!$submission->hasAllRequiredDocuments()) {
        return response()->json([
            'message' => 'Dokumen belum lengkap'
        ], 400);
    }

    // Update submission
    $submission->update([
        'status' => 'SUBMITTED',
        'submitted_at' => now(),
        'notes' => $request->notes,
    ]);

    // Create history
    $submission->histories()->create([
        'action' => 'RESUBMITTED',
        'user_id' => auth()->id(),
        'notes' => 'Dokumen revisi telah diupload dan disubmit kembali',
    ]);

    // 🔔 Send notifications
    $this->notificationService->notifyRevisionUploaded($submission);

    return response()->json([
        'message' => 'Revisi berhasil disubmit',
        'data' => $submission->load(['template', 'dinas', 'documents'])
    ]);
}
```

---

## 5. Get User Notifications

```php
/**
 * Get user notifications
 */
public function getNotifications(Request $request)
{
    $user = auth()->user();
    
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
public function markAsRead(Request $request, $notificationId)
{
    $user = auth()->user();
    
    $success = $this->notificationService->markAsRead($user, $notificationId);

    if (!$success) {
        return response()->json(['message' => 'Notification not found'], 404);
    }

    return response()->json(['message' => 'Notification marked as read']);
}

/**
 * Mark all notifications as read
 */
public function markAllAsRead(Request $request)
{
    $user = auth()->user();
    
    $this->notificationService->markAllAsRead($user);

    return response()->json(['message' => 'All notifications marked as read']);
}
```

---

## 6. Routes

Tambahkan di `routes/api.php`:

```php
use App\Http\Controllers\Api\PermitSubmissionController;

Route::middleware(['auth:sanctum'])->group(function () {
    
    // Permit Submissions
    Route::prefix('submissions')->group(function () {
        Route::post('{id}/submit', [PermitSubmissionController::class, 'submit']);
        Route::post('{id}/resubmit', [PermitSubmissionController::class, 'resubmit']);
        
        // Verificator only
        Route::post('{id}/verify', [PermitSubmissionController::class, 'verify'])
            ->middleware('role:VERIFIKATOR');
        
        // Admin only
        Route::post('{id}/approve', [PermitSubmissionController::class, 'approve'])
            ->middleware('role:ADMIN,SUPERADMIN');
    });

    // Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [PermitSubmissionController::class, 'getNotifications']);
        Route::post('{id}/read', [PermitSubmissionController::class, 'markAsRead']);
        Route::post('read-all', [PermitSubmissionController::class, 'markAllAsRead']);
    });
});
```

---

## 7. Middleware Role (Opsional)

Buat middleware untuk role checking:

```php
// app/Http/Middleware/CheckRole.php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        if (!in_array($request->user()->role, $roles)) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}
```

Daftarkan di `bootstrap/app.php`:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\CheckRole::class,
    ]);
})
```

---

## 8. Schedule Reminder

Daftarkan command di `app/Console/Kernel.php` atau `routes/console.php`:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('permits:send-reminders')->dailyAt('09:00');
```

Atau di `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    // Send reminders every day at 9 AM
    $schedule->command('permits:send-reminders')->dailyAt('09:00');
    
    // Or multiple times a day
    // $schedule->command('permits:send-reminders')->twiceDaily(9, 15);
}
```

---

## 9. Testing Manual

Jalankan command manual untuk testing:

```bash
php artisan permits:send-reminders
```

---

## 10. Queue Configuration (Opsional)

Untuk performa lebih baik, gunakan queue untuk notifikasi:

Di `.env`:
```env
QUEUE_CONNECTION=database
```

Jalankan migration:
```bash
php artisan queue:table
php artisan migrate
```

Jalankan queue worker:
```bash
php artisan queue:work
```

Atau untuk development:
```bash
php artisan queue:listen
```

---

**Tips:**
- Semua notifikasi sudah implement `ShouldQueue` untuk async processing
- Database notifications otomatis tersimpan untuk ditampilkan di UI
- Email template responsive dan modern
- Gunakan service class untuk konsistensi
