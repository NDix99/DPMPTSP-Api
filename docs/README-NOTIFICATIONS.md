# 📧 Sistem Notifikasi Email DPMPTSP

```
╔══════════════════════════════════════════════════════════════════════════╗
║                                                                          ║
║   ██████╗ ██████╗ ███╗   ███╗██████╗ ████████╗███████╗██████╗          ║
║   ██╔══██╗██╔══██╗████╗ ████║██╔══██╗╚══██╔══╝██╔════╝██╔══██╗         ║
║   ██║  ██║██████╔╝██╔████╔██║██████╔╝   ██║   ███████╗██████╔╝         ║
║   ██║  ██║██╔═══╝ ██║╚██╔╝██║██╔═══╝    ██║   ╚════██║██╔═══╝          ║
║   ██████╔╝██║     ██║ ╚═╝ ██║██║        ██║   ███████║██║              ║
║   ╚═════╝ ╚═╝     ╚═╝     ╚═╝╚═╝        ╚═╝   ╚══════╝╚═╝              ║
║                                                                          ║
║              Sistem Notifikasi Email Perizinan                          ║
║                   Professional & Modern                                 ║
║                                                                          ║
╚══════════════════════════════════════════════════════════════════════════╝
```

## 🎯 Overview

Sistem notifikasi email lengkap untuk aplikasi perizinan DPMPTSP dengan desain modern, profesional, dan siap production.

### ✨ Highlights

- ✅ **8 Notification Classes** - Lengkap untuk semua flow
- ✅ **8 Email Templates** - Desain modern & responsive
- ✅ **Service Class** - Helper untuk kemudahan implementasi
- ✅ **Cron Command** - Reminder otomatis
- ✅ **Complete Documentation** - 6 file dokumentasi lengkap
- ✅ **Ready to Use** - Copy-paste ready code

---

## 📋 Daftar Notifikasi

### 👤 Untuk Pemohon (USER)

| # | Notifikasi | Trigger | Fungsi |
|---|------------|---------|--------|
| 1 | **PermitSubmissionReceived** | Submit pengajuan | Konfirmasi pengajuan diterima |
| 2 | **PermitVerificationCompleted** | Hasil verifikasi | Notif hasil (verified/revision/rejected) |
| 3 | **PermitApprovalCompleted** | Hasil approval | Notif final (approved/rejected) |

### 🔍 Untuk Verifikator (DINAS)

| # | Notifikasi | Trigger | Fungsi |
|---|------------|---------|--------|
| 4 | **NewPermitSubmissionToVerificator** | Submit pengajuan | Notif pengajuan baru perlu verifikasi |
| 5 | **PermitRevisionUploaded** | Upload revisi | Notif dokumen revisi sudah diupload |
| 6 | **PermitSubmissionReminder** | Cron job | Reminder pengajuan pending > 3 hari |

### 👨‍💼 Untuk Admin (DPMPTSP)

| # | Notifikasi | Trigger | Fungsi |
|---|------------|---------|--------|
| 7 | **NewPermitSubmissionToAdmin** | Submit pengajuan | Notif pengajuan baru masuk sistem |
| 8 | **PermitVerifiedToAdmin** | Verified | Notif pengajuan siap diapprove |
| 9 | **PermitSubmissionReminder** | Cron job | Reminder pengajuan pending > 2 hari |

---

## 🚀 Quick Start

### 1. Inject Service di Controller

```php
use App\Services\PermitNotificationService;

protected $notificationService;

public function __construct(PermitNotificationService $notificationService)
{
    $this->notificationService = $notificationService;
}
```

### 2. Panggil Notifikasi

```php
// Saat submit
$this->notificationService->notifyNewSubmission($submission);

// Saat verifikasi
$this->notificationService->notifyVerificationCompleted($submission, 'verified');

// Saat approval
$this->notificationService->notifyApprovalCompleted($submission, 'approved');

// Saat upload revisi
$this->notificationService->notifyRevisionUploaded($submission);
```

### 3. Setup Cron Job

```php
// routes/console.php
Schedule::command('permits:send-reminders')->dailyAt('09:00');
```

### 4. Konfigurasi Email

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

## 📊 Flow Diagram

```
PEMOHON                VERIFIKATOR              ADMIN
   │                        │                      │
   │ 1. Submit              │                      │
   ├────────────────────────┼──────────────────────┤
   │ ✉️ Received            │ ✉️ New Submission    │ ✉️ New Submission
   │                        │                      │
   │                        │ 2. Verify            │
   │                        ├──────────────────────┤
   │ ✉️ Verified            │                      │ ✉️ Verified
   │                        │                      │
   │                        │                      │ 3. Approve
   ├────────────────────────┼──────────────────────┤
   │ ✉️ Approved            │                      │
   │                        │                      │
   ✅ SELESAI              │                      │
```

---

## 📚 Dokumentasi Lengkap

### 🎯 Must Read
1. **[NOTIFICATION-INDEX.md](NOTIFICATION-INDEX.md)** - Index semua dokumentasi
2. **[NOTIFICATION-SUMMARY.md](NOTIFICATION-SUMMARY.md)** - Summary lengkap
3. **[NOTIFICATION-QUICK-REFERENCE.md](NOTIFICATION-QUICK-REFERENCE.md)** - Quick reference

### 📖 Detailed Docs
4. **[docs/NOTIFICATION-SYSTEM.md](docs/NOTIFICATION-SYSTEM.md)** - Dokumentasi lengkap
5. **[docs/NOTIFICATION-IMPLEMENTATION-EXAMPLE.md](docs/NOTIFICATION-IMPLEMENTATION-EXAMPLE.md)** - Contoh implementasi
6. **[docs/NOTIFICATION-FLOW-DIAGRAM.md](docs/NOTIFICATION-FLOW-DIAGRAM.md)** - Visual flow
7. **[docs/NOTIFICATION-TESTING-GUIDE.md](docs/NOTIFICATION-TESTING-GUIDE.md)** - Testing guide

---

## 🎨 Email Template Preview

### Submission Received (Pemohon)
```
┌─────────────────────────────────────────┐
│ 📧 Pengajuan Perizinan Berhasil Diterima│
├─────────────────────────────────────────┤
│ Halo John Doe,                          │
│                                         │
│ ┌─────────────────────────────────────┐ │
│ │ Nomor: PER-2026-001                 │ │
│ │ Jenis: Izin Usaha                   │ │
│ │ Status: Menunggu Verifikasi         │ │
│ └─────────────────────────────────────┘ │
│                                         │
│ [Lacak Status Pengajuan] 🔵            │
└─────────────────────────────────────────┘
```

### Approval Completed (Pemohon)
```
┌─────────────────────────────────────────┐
│ 🎉 Selamat! Pengajuan Disetujui         │
├─────────────────────────────────────────┤
│ Halo John Doe,                          │
│                                         │
│ ┌─────────────────────────────────────┐ │
│ │ Status: DISETUJUI ✅                │ │
│ │ Masa Berlaku: s/d 19 Feb 2027       │ │
│ └─────────────────────────────────────┘ │
│                                         │
│ [Download Dokumen Perizinan] 🟢        │
└─────────────────────────────────────────┘
```

---

## 🗂️ File Structure

```
app/
├── Notifications/                    # 8 Notification Classes
│   ├── PermitSubmissionReceived.php
│   ├── NewPermitSubmissionToVerificator.php
│   ├── NewPermitSubmissionToAdmin.php
│   ├── PermitVerificationCompleted.php
│   ├── PermitVerifiedToAdmin.php
│   ├── PermitApprovalCompleted.php
│   ├── PermitRevisionUploaded.php
│   └── PermitSubmissionReminder.php
│
├── Services/
│   └── PermitNotificationService.php # Helper Service
│
└── Console/Commands/
    └── SendPermitReminders.php       # Cron Command

resources/views/emails/permits/       # 8 Email Templates
├── submission-received.blade.php
├── new-submission-verificator.blade.php
├── new-submission-admin.blade.php
├── verification-completed.blade.php
├── verified-to-admin.blade.php
├── approval-completed.blade.php
├── revision-uploaded.blade.php
└── submission-reminder.blade.php

docs/                                 # Documentation
├── NOTIFICATION-SYSTEM.md
├── NOTIFICATION-IMPLEMENTATION-EXAMPLE.md
├── NOTIFICATION-FLOW-DIAGRAM.md
└── NOTIFICATION-TESTING-GUIDE.md
```

---

## ✅ Features

### 🎨 Modern Design
- ✅ Responsive email templates
- ✅ Professional branding
- ✅ Color-coded buttons
- ✅ Icon & emoji support
- ✅ Mobile-friendly

### 🔔 Smart Notifications
- ✅ Role-based targeting
- ✅ Multiple channels (email + database)
- ✅ Async processing with queue
- ✅ Automatic reminders
- ✅ Configurable intervals

### 🛠️ Developer Friendly
- ✅ Service class for easy usage
- ✅ Comprehensive documentation
- ✅ Copy-paste ready examples
- ✅ Testing utilities
- ✅ Type hints & comments

### 📈 Production Ready
- ✅ Queue support
- ✅ Error handling
- ✅ Logging
- ✅ Scalable architecture
- ✅ Security best practices

---

## 🧪 Testing

### Manual Test
```bash
php artisan permits:send-reminders
```

### Unit Test
```bash
php artisan test --filter PermitNotificationTest
```

### Email Preview
```bash
# Add temporary route
Route::get('/email-preview/{type}', ...);

# Visit
http://localhost:8000/email-preview/submission-received
```

---

## 📊 Statistics

```
┌─────────────────────────────────────────┐
│  Component              Count   Status  │
├─────────────────────────────────────────┤
│  Notification Classes      8      ✅    │
│  Email Templates           8      ✅    │
│  Service Classes           1      ✅    │
│  Console Commands          1      ✅    │
│  Documentation Files       6      ✅    │
│  Total Lines of Code    2000+     ✅    │
└─────────────────────────────────────────┘
```

---

## 🎯 Implementation Checklist

### Backend
- [ ] Inject PermitNotificationService di controller
- [ ] Implementasi notifikasi di submit action
- [ ] Implementasi notifikasi di verify action
- [ ] Implementasi notifikasi di approve action
- [ ] Implementasi notifikasi di resubmit action
- [ ] Setup cron job untuk reminder

### Configuration
- [ ] Setup SMTP di .env
- [ ] Setup FRONTEND_URL di .env
- [ ] Setup queue (optional)
- [ ] Setup supervisor untuk queue worker

### Testing
- [ ] Test email ke pemohon
- [ ] Test email ke verifikator
- [ ] Test email ke admin
- [ ] Test reminder command
- [ ] Test queue processing

---

## 💡 Pro Tips

1. **Use Service Class** - Lebih mudah dan konsisten
2. **Setup Queue** - Untuk performa optimal
3. **Test with Mailtrap** - Sebelum production
4. **Monitor Logs** - Untuk debugging
5. **Bookmark Quick Reference** - Untuk coding cepat

---

## 🆘 Support

Butuh bantuan? Cek dokumentasi:
1. **[NOTIFICATION-INDEX.md](NOTIFICATION-INDEX.md)** - Index lengkap
2. **[NOTIFICATION-QUICK-REFERENCE.md](NOTIFICATION-QUICK-REFERENCE.md)** - Quick help
3. **[docs/NOTIFICATION-TESTING-GUIDE.md](docs/NOTIFICATION-TESTING-GUIDE.md)** - Troubleshooting

---

## 📝 Version

**Version:** 1.0.0  
**Release Date:** 19 Februari 2026  
**Status:** ✅ Ready to Implement

---

## 🎉 Credits

Dibuat dengan ❤️ untuk DPMPTSP

```
╔══════════════════════════════════════════════════════════════════════════╗
║                                                                          ║
║                    🚀 Ready for Production!                             ║
║                                                                          ║
║              Professional • Modern • Complete                           ║
║                                                                          ║
╚══════════════════════════════════════════════════════════════════════════╝
```

---

**Happy Coding! 🎯**
