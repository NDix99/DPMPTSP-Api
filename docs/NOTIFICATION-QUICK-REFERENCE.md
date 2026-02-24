# 📧 Quick Reference - Notifikasi Email

## 🚀 Copy-Paste Ready Code

### 1. Submit Pengajuan
```php
use App\Services\PermitNotificationService;

public function submit(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    
    $submission->update([
        'status' => 'SUBMITTED',
        'submitted_at' => now(),
    ]);
    
    // 🔔 NOTIFIKASI
    app(PermitNotificationService::class)->notifyNewSubmission($submission);
    
    return response()->json(['message' => 'Berhasil']);
}
```

### 2. Verifikasi (Verified)
```php
public function verify(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    
    $submission->update([
        'status' => 'VERIFIED',
        'verified_by' => auth()->id(),
        'verified_at' => now(),
        'verification_notes' => $request->notes,
    ]);
    
    // 🔔 NOTIFIKASI
    app(PermitNotificationService::class)
        ->notifyVerificationCompleted($submission, 'verified');
    
    return response()->json(['message' => 'Berhasil']);
}
```

### 3. Verifikasi (Revision)
```php
public function verify(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    
    $submission->update([
        'status' => 'REVISION',
        'verified_by' => auth()->id(),
        'verified_at' => now(),
        'verification_notes' => $request->notes,
    ]);
    
    // 🔔 NOTIFIKASI
    app(PermitNotificationService::class)
        ->notifyVerificationCompleted($submission, 'revision');
    
    return response()->json(['message' => 'Berhasil']);
}
```

### 4. Verifikasi (Rejected)
```php
public function verify(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    
    $submission->update([
        'status' => 'REJECTED',
        'verified_by' => auth()->id(),
        'verified_at' => now(),
        'verification_notes' => $request->notes,
    ]);
    
    // 🔔 NOTIFIKASI
    app(PermitNotificationService::class)
        ->notifyVerificationCompleted($submission, 'rejected');
    
    return response()->json(['message' => 'Berhasil']);
}
```

### 5. Approval (Approved)
```php
public function approve(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    
    $submission->update([
        'status' => 'COMPLETED',
        'approved_by' => auth()->id(),
        'approved_at' => now(),
        'approval_notes' => $request->notes,
        'completed_at' => now(),
        'expired_at' => now()->addYear(),
    ]);
    
    // 🔔 NOTIFIKASI
    app(PermitNotificationService::class)
        ->notifyApprovalCompleted($submission, 'approved');
    
    return response()->json(['message' => 'Berhasil']);
}
```

### 6. Approval (Rejected)
```php
public function approve(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    
    $submission->update([
        'status' => 'REJECTED',
        'approved_by' => auth()->id(),
        'approved_at' => now(),
        'approval_notes' => $request->notes,
    ]);
    
    // 🔔 NOTIFIKASI
    app(PermitNotificationService::class)
        ->notifyApprovalCompleted($submission, 'rejected');
    
    return response()->json(['message' => 'Berhasil']);
}
```

### 7. Upload Revisi
```php
public function resubmit(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    
    $submission->update([
        'status' => 'SUBMITTED',
        'submitted_at' => now(),
    ]);
    
    // 🔔 NOTIFIKASI
    app(PermitNotificationService::class)
        ->notifyRevisionUploaded($submission);
    
    return response()->json(['message' => 'Berhasil']);
}
```

---

## 📋 Daftar Notifikasi

| Notifikasi | Trigger | Penerima | Action |
|------------|---------|----------|--------|
| PermitSubmissionReceived | Submit | Pemohon | `notifyNewSubmission()` |
| NewPermitSubmissionToVerificator | Submit | Verifikator | `notifyNewSubmission()` |
| NewPermitSubmissionToAdmin | Submit | Admin | `notifyNewSubmission()` |
| PermitVerificationCompleted | Verifikasi | Pemohon | `notifyVerificationCompleted($submission, 'verified/revision/rejected')` |
| PermitVerifiedToAdmin | Verified | Admin | `notifyVerificationCompleted($submission, 'verified')` |
| PermitApprovalCompleted | Approval | Pemohon | `notifyApprovalCompleted($submission, 'approved/rejected')` |
| PermitRevisionUploaded | Upload Revisi | Verifikator | `notifyRevisionUploaded()` |
| PermitSubmissionReminder | Cron | Verifikator/Admin | `sendReminders()` |

---

## ⚙️ Setup Cron Job

### Option 1: routes/console.php
```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('permits:send-reminders')->dailyAt('09:00');
```

### Option 2: app/Console/Kernel.php
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('permits:send-reminders')->dailyAt('09:00');
}
```

### Server Cron
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## 📧 Email Config (.env)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@dpmptsp.go.id
MAIL_FROM_NAME="DPMPTSP"

FRONTEND_URL=http://localhost:3000
```

---

## 🔔 Notification API Endpoints

```php
// routes/api.php
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('notifications', function () {
        return auth()->user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    });
    
    Route::post('notifications/{id}/read', function ($id) {
        auth()->user()->notifications()->find($id)?->markAsRead();
        return response()->json(['message' => 'Marked as read']);
    });
    
    Route::post('notifications/read-all', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['message' => 'All marked as read']);
    });
});
```

---

## 🧪 Test Commands

```bash
# Test reminder
php artisan permits:send-reminders

# Test queue
php artisan queue:work --once

# Clear cache
php artisan cache:clear
php artisan config:clear
```

---

## 📱 Frontend Integration

### Get Notifications
```javascript
const response = await fetch('/api/notifications', {
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
  }
});
const data = await response.json();
```

### Mark as Read
```javascript
await fetch(`/api/notifications/${notificationId}/read`, {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
  }
});
```

### Mark All as Read
```javascript
await fetch('/api/notifications/read-all', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${token}`,
    'Accept': 'application/json'
  }
});
```

---

## 🎨 Email Preview

Untuk preview email template:

```bash
php artisan make:mail PermitSubmissionReceivedMail --markdown=emails.permits.submission-received
```

Atau buat route temporary:
```php
Route::get('/email-preview', function () {
    $submission = PermitSubmission::first();
    return new App\Notifications\PermitSubmissionReceived($submission);
});
```

---

## ✅ Checklist

- [ ] Inject PermitNotificationService di controller
- [ ] Panggil notifikasi di setiap action
- [ ] Setup email config di .env
- [ ] Setup cron job
- [ ] Test kirim email
- [ ] Setup queue (optional)
- [ ] Test semua flow

---

**Quick Tip:** Gunakan `app(PermitNotificationService::class)` untuk instant access tanpa inject di constructor!
