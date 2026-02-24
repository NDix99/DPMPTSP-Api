# 🧪 Testing Guide - Sistem Notifikasi Email

## 📋 Pre-requisites

### 1. Email Configuration
Pastikan `.env` sudah dikonfigurasi:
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

### 2. Database Setup
```bash
php artisan migrate
php artisan db:seed # Jika ada seeder
```

### 3. Queue Setup (Optional)
```bash
php artisan queue:table
php artisan migrate
```

---

## 🎯 Manual Testing

### Test 1: Submit Pengajuan

**Expected:** 3 emails terkirim
- ✉️ Pemohon: PermitSubmissionReceived
- ✉️ Verifikator: NewPermitSubmissionToVerificator
- ✉️ Admin: NewPermitSubmissionToAdmin

**Steps:**
```bash
# Via Tinker
php artisan tinker

# Buat test submission
$user = User::where('role', 'USER')->first();
$template = PermitTemplate::first();
$dinas = Dinas::first();

$submission = PermitSubmission::create([
    'submission_number' => 'TEST-' . time(),
    'template_id' => $template->id,
    'user_id' => $user->id,
    'dinas_id' => $dinas->id,
    'form_data' => ['test' => 'data'],
    'status' => 'DRAFT',
]);

# Submit
$submission->update([
    'status' => 'SUBMITTED',
    'submitted_at' => now(),
]);

# Kirim notifikasi
app(\App\Services\PermitNotificationService::class)->notifyNewSubmission($submission);

# Check email inbox
```

**Verify:**
- [ ] Email diterima pemohon
- [ ] Email diterima verifikator
- [ ] Email diterima admin
- [ ] Link tracking berfungsi
- [ ] Tampilan email responsive

---

### Test 2: Verifikasi - Approved

**Expected:** 2 emails terkirim
- ✉️ Pemohon: PermitVerificationCompleted (verified)
- ✉️ Admin: PermitVerifiedToAdmin

**Steps:**
```bash
php artisan tinker

$submission = PermitSubmission::where('status', 'SUBMITTED')->first();
$verificator = User::where('role', 'VERIFIKATOR')->first();

$submission->update([
    'status' => 'VERIFIED',
    'verified_by' => $verificator->id,
    'verified_at' => now(),
    'verification_notes' => 'Dokumen lengkap dan sesuai',
]);

app(\App\Services\PermitNotificationService::class)
    ->notifyVerificationCompleted($submission, 'verified');
```

**Verify:**
- [ ] Email diterima pemohon (verified)
- [ ] Email diterima admin
- [ ] Catatan verifikasi muncul
- [ ] Button CTA berfungsi

---

### Test 3: Verifikasi - Revision

**Expected:** 1 email terkirim
- ✉️ Pemohon: PermitVerificationCompleted (revision)

**Steps:**
```bash
php artisan tinker

$submission = PermitSubmission::where('status', 'SUBMITTED')->first();
$verificator = User::where('role', 'VERIFIKATOR')->first();

$submission->update([
    'status' => 'REVISION',
    'verified_by' => $verificator->id,
    'verified_at' => now(),
    'verification_notes' => 'Mohon lengkapi dokumen KTP dan NPWP',
]);

app(\App\Services\PermitNotificationService::class)
    ->notifyVerificationCompleted($submission, 'revision');
```

**Verify:**
- [ ] Email diterima pemohon
- [ ] Catatan revisi jelas
- [ ] Button upload revisi berfungsi

---

### Test 4: Upload Revisi

**Expected:** 1 email terkirim
- ✉️ Verifikator: PermitRevisionUploaded

**Steps:**
```bash
php artisan tinker

$submission = PermitSubmission::where('status', 'REVISION')->first();

$submission->update([
    'status' => 'SUBMITTED',
    'submitted_at' => now(),
]);

app(\App\Services\PermitNotificationService::class)
    ->notifyRevisionUploaded($submission);
```

**Verify:**
- [ ] Email diterima verifikator yang sama
- [ ] Info revisi muncul
- [ ] Link review berfungsi

---

### Test 5: Approval - Approved

**Expected:** 1 email terkirim
- ✉️ Pemohon: PermitApprovalCompleted (approved)

**Steps:**
```bash
php artisan tinker

$submission = PermitSubmission::where('status', 'VERIFIED')->first();
$admin = User::where('role', 'ADMIN')->first();

$submission->update([
    'status' => 'COMPLETED',
    'approved_by' => $admin->id,
    'approved_at' => now(),
    'approval_notes' => 'Pengajuan disetujui',
    'completed_at' => now(),
    'expired_at' => now()->addYear(),
]);

app(\App\Services\PermitNotificationService::class)
    ->notifyApprovalCompleted($submission, 'approved');
```

**Verify:**
- [ ] Email diterima pemohon
- [ ] Tampilan celebratory (🎉)
- [ ] Info masa berlaku muncul
- [ ] Button download berfungsi

---

### Test 6: Approval - Rejected

**Expected:** 1 email terkirim
- ✉️ Pemohon: PermitApprovalCompleted (rejected)

**Steps:**
```bash
php artisan tinker

$submission = PermitSubmission::where('status', 'VERIFIED')->first();
$admin = User::where('role', 'ADMIN')->first();

$submission->update([
    'status' => 'REJECTED',
    'approved_by' => $admin->id,
    'approved_at' => now(),
    'approval_notes' => 'Tidak memenuhi persyaratan',
]);

app(\App\Services\PermitNotificationService::class)
    ->notifyApprovalCompleted($submission, 'rejected');
```

**Verify:**
- [ ] Email diterima pemohon
- [ ] Alasan penolakan jelas
- [ ] Tone empathetic

---

### Test 7: Reminder System

**Expected:** Multiple emails terkirim
- ✉️ Verifikator: Untuk submission > 3 hari
- ✉️ Admin: Untuk verified > 2 hari

**Steps:**
```bash
# Setup test data dengan tanggal lama
php artisan tinker

# Buat submission lama (> 3 hari)
$submission = PermitSubmission::create([
    'submission_number' => 'OLD-' . time(),
    'template_id' => 1,
    'user_id' => 1,
    'dinas_id' => 1,
    'status' => 'SUBMITTED',
    'submitted_at' => now()->subDays(4),
]);

# Jalankan command
exit

php artisan permits:send-reminders
```

**Verify:**
- [ ] Email reminder terkirim
- [ ] Jumlah hari waiting benar
- [ ] Tone urgent tapi professional

---

## 🤖 Automated Testing

### Unit Test: Notification Sending

```php
// tests/Feature/PermitNotificationTest.php
<?php

namespace Tests\Feature;

use App\Models\PermitSubmission;
use App\Models\User;
use App\Notifications\PermitSubmissionReceived;
use App\Services\PermitNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PermitNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected $notificationService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->notificationService = app(PermitNotificationService::class);
    }

    /** @test */
    public function it_sends_submission_received_notification()
    {
        Notification::fake();

        $submission = PermitSubmission::factory()->create([
            'status' => 'SUBMITTED',
            'submitted_at' => now(),
        ]);

        $this->notificationService->notifyNewSubmission($submission);

        Notification::assertSentTo(
            $submission->user,
            PermitSubmissionReceived::class
        );
    }

    /** @test */
    public function it_sends_verification_completed_notification()
    {
        Notification::fake();

        $submission = PermitSubmission::factory()->create([
            'status' => 'VERIFIED',
        ]);

        $this->notificationService->notifyVerificationCompleted($submission, 'verified');

        Notification::assertSentTo(
            $submission->user,
            \App\Notifications\PermitVerificationCompleted::class
        );
    }

    /** @test */
    public function it_sends_approval_completed_notification()
    {
        Notification::fake();

        $submission = PermitSubmission::factory()->create([
            'status' => 'COMPLETED',
        ]);

        $this->notificationService->notifyApprovalCompleted($submission, 'approved');

        Notification::assertSentTo(
            $submission->user,
            \App\Notifications\PermitApprovalCompleted::class
        );
    }
}
```

**Run Test:**
```bash
php artisan test --filter PermitNotificationTest
```

---

### Integration Test: Complete Flow

```php
// tests/Feature/PermitSubmissionFlowTest.php
<?php

namespace Tests\Feature;

use App\Models\PermitSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PermitSubmissionFlowTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function complete_submission_flow_sends_all_notifications()
    {
        Notification::fake();

        // 1. Submit
        $user = User::factory()->create(['role' => 'USER']);
        $submission = PermitSubmission::factory()->create([
            'user_id' => $user->id,
            'status' => 'DRAFT',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->postJson("/api/submissions/{$submission->id}/submit");

        $response->assertStatus(200);
        Notification::assertSentTo($user, \App\Notifications\PermitSubmissionReceived::class);

        // 2. Verify
        $verificator = User::factory()->create(['role' => 'VERIFIKATOR']);
        
        $response = $this->actingAs($verificator, 'sanctum')
            ->postJson("/api/submissions/{$submission->id}/verify", [
                'action' => 'verified',
                'notes' => 'Approved',
            ]);

        $response->assertStatus(200);
        Notification::assertSentTo($user, \App\Notifications\PermitVerificationCompleted::class);

        // 3. Approve
        $admin = User::factory()->create(['role' => 'ADMIN']);
        
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/submissions/{$submission->id}/approve", [
                'action' => 'approved',
                'notes' => 'Final approval',
            ]);

        $response->assertStatus(200);
        Notification::assertSentTo($user, \App\Notifications\PermitApprovalCompleted::class);
    }
}
```

---

## 📧 Email Preview Testing

### Method 1: Temporary Route

Tambahkan di `routes/web.php`:
```php
Route::get('/email-preview/{type}', function ($type) {
    $submission = PermitSubmission::with(['user', 'template', 'dinas', 'verifier', 'approver'])->first();
    
    $notifications = [
        'submission-received' => new \App\Notifications\PermitSubmissionReceived($submission),
        'new-verificator' => new \App\Notifications\NewPermitSubmissionToVerificator($submission),
        'new-admin' => new \App\Notifications\NewPermitSubmissionToAdmin($submission),
        'verification-completed' => new \App\Notifications\PermitVerificationCompleted($submission, 'verified'),
        'verified-admin' => new \App\Notifications\PermitVerifiedToAdmin($submission),
        'approval-completed' => new \App\Notifications\PermitApprovalCompleted($submission, 'approved'),
        'revision-uploaded' => new \App\Notifications\PermitRevisionUploaded($submission),
        'reminder' => new \App\Notifications\PermitSubmissionReminder($submission, 3),
    ];
    
    if (!isset($notifications[$type])) {
        abort(404);
    }
    
    return $notifications[$type]->toMail($submission->user);
})->middleware('auth');
```

**Access:**
- http://localhost:8000/email-preview/submission-received
- http://localhost:8000/email-preview/new-verificator
- http://localhost:8000/email-preview/verification-completed
- dll.

### Method 2: Mailtrap

1. Daftar di https://mailtrap.io
2. Update `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
```

3. Test kirim email, cek di Mailtrap inbox

---

## 📊 Testing Checklist

### Email Delivery
- [ ] Email terkirim ke recipient yang benar
- [ ] Subject line sesuai
- [ ] Sender name dan email benar
- [ ] No spam/bounce

### Email Content
- [ ] Data submission benar
- [ ] Nama recipient benar
- [ ] Link/button berfungsi
- [ ] Formatting rapi
- [ ] No broken images

### Email Design
- [ ] Responsive di mobile
- [ ] Responsive di desktop
- [ ] Tampil baik di Gmail
- [ ] Tampil baik di Outlook
- [ ] Tampil baik di Apple Mail

### Notification Logic
- [ ] Notifikasi terkirim ke role yang tepat
- [ ] Timing notifikasi benar
- [ ] No duplicate notifications
- [ ] Database notification tersimpan

### Performance
- [ ] Email terkirim < 5 detik
- [ ] Queue processing lancar
- [ ] No memory leak
- [ ] No timeout

---

## 🐛 Common Issues & Solutions

### Issue 1: Email tidak terkirim
**Solution:**
```bash
# Check mail config
php artisan config:clear
php artisan cache:clear

# Check queue
php artisan queue:work --once

# Check logs
tail -f storage/logs/laravel.log
```

### Issue 2: Link tidak berfungsi
**Solution:**
- Pastikan `FRONTEND_URL` di `.env` benar
- Cek URL generation di notification class

### Issue 3: Template error
**Solution:**
```bash
# Clear view cache
php artisan view:clear

# Check blade syntax
php artisan view:cache
```

### Issue 4: Notification tidak tersimpan di database
**Solution:**
```bash
# Check notifications table exists
php artisan migrate

# Check via() method returns ['mail', 'database']
```

---

## 📝 Test Report Template

```markdown
# Notification Testing Report

**Date:** [Date]
**Tester:** [Name]
**Environment:** [Development/Staging/Production]

## Test Results

### 1. Submit Pengajuan
- [ ] Pass / [ ] Fail
- Notes: ___________

### 2. Verifikasi - Approved
- [ ] Pass / [ ] Fail
- Notes: ___________

### 3. Verifikasi - Revision
- [ ] Pass / [ ] Fail
- Notes: ___________

### 4. Upload Revisi
- [ ] Pass / [ ] Fail
- Notes: ___________

### 5. Approval - Approved
- [ ] Pass / [ ] Fail
- Notes: ___________

### 6. Approval - Rejected
- [ ] Pass / [ ] Fail
- Notes: ___________

### 7. Reminder System
- [ ] Pass / [ ] Fail
- Notes: ___________

## Issues Found
1. ___________
2. ___________

## Recommendations
1. ___________
2. ___________
```

---

**Happy Testing! 🚀**
