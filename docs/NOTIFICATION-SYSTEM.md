# Sistem Notifikasi Email DPMPTSP

Dokumentasi lengkap untuk sistem notifikasi email perizinan DPMPTSP.

## 📋 Daftar Notifikasi

### 1. Notifikasi untuk Pemohon (User)

#### ✅ PermitSubmissionReceived
**Trigger:** Setelah pemohon submit pengajuan  
**Tujuan:** Konfirmasi bahwa pengajuan telah diterima  
**Template:** `emails.permits.submission-received`

```php
use App\Notifications\PermitSubmissionReceived;

$submission->user->notify(new PermitSubmissionReceived($submission));
```

#### 📝 PermitVerificationCompleted
**Trigger:** Setelah verifikator melakukan action (verified/revision/rejected)  
**Tujuan:** Memberitahu hasil verifikasi  
**Template:** `emails.permits.verification-completed`

```php
use App\Notifications\PermitVerificationCompleted;

// Untuk verified
$submission->user->notify(new PermitVerificationCompleted($submission, 'verified'));

// Untuk revision
$submission->user->notify(new PermitVerificationCompleted($submission, 'revision'));

// Untuk rejected
$submission->user->notify(new PermitVerificationCompleted($submission, 'rejected'));
```

#### 🎉 PermitApprovalCompleted
**Trigger:** Setelah admin melakukan final approval/rejection  
**Tujuan:** Memberitahu hasil akhir pengajuan  
**Template:** `emails.permits.approval-completed`

```php
use App\Notifications\PermitApprovalCompleted;

// Untuk approved
$submission->user->notify(new PermitApprovalCompleted($submission, 'approved'));

// Untuk rejected
$submission->user->notify(new PermitApprovalCompleted($submission, 'rejected'));
```

---

### 2. Notifikasi untuk Verifikator (Dinas)

#### 🔔 NewPermitSubmissionToVerificator
**Trigger:** Setelah pemohon submit pengajuan baru  
**Tujuan:** Memberitahu verifikator ada pengajuan baru  
**Template:** `emails.permits.new-submission-verificator`

```php
use App\Notifications\NewPermitSubmissionToVerificator;

// Kirim ke semua verifikator di dinas terkait
$verificators = User::where('role', 'VERIFIKATOR')
    ->where('dinas_id', $submission->dinas_id)
    ->get();

foreach ($verificators as $verificator) {
    $verificator->notify(new NewPermitSubmissionToVerificator($submission));
}
```

#### 🔄 PermitRevisionUploaded
**Trigger:** Setelah pemohon upload dokumen revisi  
**Tujuan:** Memberitahu verifikator untuk review ulang  
**Template:** `emails.permits.revision-uploaded`

```php
use App\Notifications\PermitRevisionUploaded;

// Kirim ke verifikator yang sama
if ($submission->verifier) {
    $submission->verifier->notify(new PermitRevisionUploaded($submission));
}
```

#### ⏰ PermitSubmissionReminder
**Trigger:** Scheduled job (cron) untuk pengajuan yang pending terlalu lama  
**Tujuan:** Reminder untuk segera melakukan action  
**Template:** `emails.permits.submission-reminder`

```php
use App\Notifications\PermitSubmissionReminder;

$daysWaiting = now()->diffInDays($submission->submitted_at);
$submission->verifier->notify(new PermitSubmissionReminder($submission, $daysWaiting));
```

---

### 3. Notifikasi untuk Admin (DPMPTSP)

#### 📨 NewPermitSubmissionToAdmin
**Trigger:** Setelah pemohon submit pengajuan baru  
**Tujuan:** Informasi ada pengajuan baru masuk  
**Template:** `emails.permits.new-submission-admin`

```php
use App\Notifications\NewPermitSubmissionToAdmin;

// Kirim ke semua admin
$admins = User::whereIn('role', ['ADMIN', 'SUPERADMIN'])->get();

foreach ($admins as $admin) {
    $admin->notify(new NewPermitSubmissionToAdmin($submission));
}
```

#### ✅ PermitVerifiedToAdmin
**Trigger:** Setelah verifikator approve pengajuan  
**Tujuan:** Memberitahu admin untuk final approval  
**Template:** `emails.permits.verified-to-admin`

```php
use App\Notifications\PermitVerifiedToAdmin;

// Kirim ke semua admin
$admins = User::whereIn('role', ['ADMIN', 'SUPERADMIN'])->get();

foreach ($admins as $admin) {
    $admin->notify(new PermitVerifiedToAdmin($submission));
}
```

---

## 🎨 Fitur Email Template

### Desain Modern & Profesional
- Menggunakan Laravel Mail Markdown Components
- Responsive design untuk mobile dan desktop
- Branding DPMPTSP yang konsisten
- Icon dan emoji untuk visual yang menarik

### Komponen yang Digunakan
- `@component('mail::message')` - Layout utama
- `@component('mail::panel')` - Info box dengan background
- `@component('mail::button')` - CTA button dengan warna
- `@component('mail::table')` - Tabel data (jika diperlukan)

### Warna Button
- `success` (hijau) - Untuk approval, verified
- `primary` (biru) - Untuk action umum
- `error` (merah) - Untuk rejection

---

## 🔧 Implementasi di Controller

### Contoh: Submit Pengajuan

```php
use App\Notifications\PermitSubmissionReceived;
use App\Notifications\NewPermitSubmissionToVerificator;
use App\Notifications\NewPermitSubmissionToAdmin;

public function submit(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    
    // Update status
    $submission->update([
        'status' => 'SUBMITTED',
        'submitted_at' => now(),
    ]);
    
    // 1. Notif ke pemohon
    $submission->user->notify(new PermitSubmissionReceived($submission));
    
    // 2. Notif ke verifikator
    $verificators = User::where('role', 'VERIFIKATOR')
        ->where('dinas_id', $submission->dinas_id)
        ->get();
    
    foreach ($verificators as $verificator) {
        $verificator->notify(new NewPermitSubmissionToVerificator($submission));
    }
    
    // 3. Notif ke admin
    $admins = User::whereIn('role', ['ADMIN', 'SUPERADMIN'])->get();
    
    foreach ($admins as $admin) {
        $admin->notify(new NewPermitSubmissionToAdmin($submission));
    }
    
    return response()->json([
        'message' => 'Pengajuan berhasil disubmit',
        'data' => $submission
    ]);
}
```

### Contoh: Verifikasi Pengajuan

```php
use App\Notifications\PermitVerificationCompleted;
use App\Notifications\PermitVerifiedToAdmin;

public function verify(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    $action = $request->action; // 'verified', 'revision', 'rejected'
    
    $submission->update([
        'status' => $action === 'verified' ? 'VERIFIED' : ($action === 'revision' ? 'REVISION' : 'REJECTED'),
        'verified_by' => auth()->id(),
        'verified_at' => now(),
        'verification_notes' => $request->notes,
    ]);
    
    // 1. Notif ke pemohon
    $submission->user->notify(new PermitVerificationCompleted($submission, $action));
    
    // 2. Jika verified, notif ke admin
    if ($action === 'verified') {
        $admins = User::whereIn('role', ['ADMIN', 'SUPERADMIN'])->get();
        
        foreach ($admins as $admin) {
            $admin->notify(new PermitVerifiedToAdmin($submission));
        }
    }
    
    return response()->json([
        'message' => 'Verifikasi berhasil',
        'data' => $submission
    ]);
}
```

### Contoh: Approval Pengajuan

```php
use App\Notifications\PermitApprovalCompleted;

public function approve(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    $action = $request->action; // 'approved', 'rejected'
    
    $submission->update([
        'status' => $action === 'approved' ? 'COMPLETED' : 'REJECTED',
        'approved_by' => auth()->id(),
        'approved_at' => now(),
        'approval_notes' => $request->notes,
        'completed_at' => $action === 'approved' ? now() : null,
    ]);
    
    // Notif ke pemohon
    $submission->user->notify(new PermitApprovalCompleted($submission, $action));
    
    return response()->json([
        'message' => 'Approval berhasil',
        'data' => $submission
    ]);
}
```

### Contoh: Upload Revisi

```php
use App\Notifications\PermitRevisionUploaded;

public function uploadRevision(Request $request, $id)
{
    $submission = PermitSubmission::findOrFail($id);
    
    // Upload dokumen revisi
    // ... kode upload ...
    
    $submission->update([
        'status' => 'SUBMITTED', // Kembali ke submitted untuk diverifikasi ulang
    ]);
    
    // Notif ke verifikator yang sama
    if ($submission->verifier) {
        $submission->verifier->notify(new PermitRevisionUploaded($submission));
    }
    
    return response()->json([
        'message' => 'Revisi berhasil diupload',
        'data' => $submission
    ]);
}
```

---

## ⏰ Scheduled Reminder (Cron Job)

Buat command untuk mengirim reminder otomatis:

```php
// app/Console/Commands/SendPermitReminders.php
namespace App\Console\Commands;

use App\Models\PermitSubmission;
use App\Notifications\PermitSubmissionReminder;
use Illuminate\Console\Command;

class SendPermitReminders extends Command
{
    protected $signature = 'permits:send-reminders';
    protected $description = 'Send reminders for pending permit submissions';

    public function handle()
    {
        // Reminder untuk verifikator (pengajuan > 3 hari)
        $pendingVerification = PermitSubmission::where('status', 'SUBMITTED')
            ->whereDate('submitted_at', '<=', now()->subDays(3))
            ->get();
        
        foreach ($pendingVerification as $submission) {
            if ($submission->verifier) {
                $daysWaiting = now()->diffInDays($submission->submitted_at);
                $submission->verifier->notify(new PermitSubmissionReminder($submission, $daysWaiting));
            }
        }
        
        // Reminder untuk admin (pengajuan verified > 2 hari)
        $pendingApproval = PermitSubmission::where('status', 'VERIFIED')
            ->whereDate('verified_at', '<=', now()->subDays(2))
            ->get();
        
        foreach ($pendingApproval as $submission) {
            $admins = User::whereIn('role', ['ADMIN', 'SUPERADMIN'])->get();
            $daysWaiting = now()->diffInDays($submission->verified_at);
            
            foreach ($admins as $admin) {
                $admin->notify(new PermitSubmissionReminder($submission, $daysWaiting));
            }
        }
        
        $this->info('Reminders sent successfully!');
    }
}
```

Daftarkan di `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    // Kirim reminder setiap hari jam 9 pagi
    $schedule->command('permits:send-reminders')->dailyAt('09:00');
}
```

---

## 🗄️ Database Notifications

Semua notifikasi juga disimpan di database untuk ditampilkan di UI. Tabel `notifications` otomatis dibuat oleh Laravel.

### Query Notifikasi

```php
// Get unread notifications
$unreadNotifications = auth()->user()->unreadNotifications;

// Mark as read
auth()->user()->notifications->markAsRead();

// Get specific type
$permitNotifications = auth()->user()->notifications()
    ->whereIn('type', [
        'App\Notifications\PermitSubmissionReceived',
        'App\Notifications\PermitVerificationCompleted',
        // ... dll
    ])
    ->get();
```

---

## 🎯 Testing

### Test Notifikasi

```php
use Illuminate\Support\Facades\Notification;

public function test_submission_sends_notifications()
{
    Notification::fake();
    
    $submission = PermitSubmission::factory()->create();
    
    // Submit pengajuan
    $this->postJson("/api/submissions/{$submission->id}/submit");
    
    // Assert notifikasi terkirim
    Notification::assertSentTo(
        $submission->user,
        PermitSubmissionReceived::class
    );
}
```

---

## 📧 Konfigurasi Email

Pastikan konfigurasi email di `.env`:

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

## 🎨 Customisasi Template

Untuk customize tampilan email lebih lanjut:

```bash
php artisan vendor:publish --tag=laravel-mail
```

File template akan di-copy ke `resources/views/vendor/mail/`.

---

## 📝 Checklist Implementasi

- [x] Buat semua Notification classes
- [x] Buat semua email templates (Blade)
- [x] Dokumentasi lengkap
- [ ] Implementasi di Controller
- [ ] Setup cron job untuk reminder
- [ ] Testing notifikasi
- [ ] Konfigurasi email production

---

**Dibuat:** {{ date('d F Y') }}  
**Versi:** 1.0.0
