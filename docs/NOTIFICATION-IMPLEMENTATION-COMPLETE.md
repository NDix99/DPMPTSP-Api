# ✅ Implementasi Notifikasi - COMPLETE & READY TO USE!

```
╔══════════════════════════════════════════════════════════════════════════╗
║                                                                          ║
║              🎉 NOTIFIKASI SUDAH TERIMPLEMENTASI LENGKAP!               ║
║                                                                          ║
║                    Tinggal Setup Email & Test!                          ║
║                                                                          ║
╚══════════════════════════════════════════════════════════════════════════╝
```

## ✅ Yang Sudah Diimplementasi

### 1. Controller dengan Notifikasi ✅
**File:** `app/Http/Controllers/Api/PermitSubmissionController.php`

Sudah ditambahkan:
- ✅ Inject `PermitNotificationService` di constructor
- ✅ Method `submit()` - Kirim 3 notifikasi (pemohon, verifikator, admin)
- ✅ Method `verify()` - Kirim notifikasi hasil verifikasi
- ✅ Method `approve()` - Kirim notifikasi hasil approval
- ✅ Method `resubmit()` - Kirim notifikasi revisi ke verifikator
- ✅ Method `getNotifications()` - Get user notifications
- ✅ Method `markNotificationAsRead()` - Mark as read
- ✅ Method `markAllNotificationsAsRead()` - Mark all as read

### 2. Routes dengan Notifikasi ✅
**File:** `routes/api.php`

Sudah ditambahkan:
```php
// Workflow dengan notifikasi
POST /api/permits/submissions/{id}/submit
POST /api/permits/submissions/{id}/resubmit
POST /api/permits/submissions/{id}/verify (Verifikator)
POST /api/permits/submissions/{id}/approve (Admin)

// Notification endpoints
GET  /api/permits/notifications
POST /api/permits/notifications/{id}/read
POST /api/permits/notifications/read-all
```

### 3. Cron Job Scheduler ✅
**File:** `routes/console.php`

Sudah ditambahkan:
```php
Schedule::command('permits:send-reminders')->dailyAt('09:00');
```

---

## 🎯 Cara Pakai (Langsung Jalan!)

### Step 1: Setup Email Configuration

Edit file `.env`:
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

### Step 2: Setup Cron Job di Server

Tambahkan di crontab server:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Step 3: Test Notifikasi

```bash
# Test manual reminder
php artisan permits:send-reminders

# Clear cache
php artisan config:clear
php artisan cache:clear
```

### Step 4: (Optional) Setup Queue

Untuk performa lebih baik:
```bash
# Create queue table
php artisan queue:table
php artisan migrate

# Run queue worker
php artisan queue:work

# Or for development
php artisan queue:listen
```

---

## 📋 API Endpoints yang Siap Dipakai

### 1. Submit Pengajuan
```http
POST /api/permits/submissions/{id}/submit
Authorization: Bearer {token}

Response:
{
  "data": {
    "id": 1,
    "status": "SUBMITTED",
    ...
  }
}

✉️ Notifikasi terkirim ke:
- Pemohon (PermitSubmissionReceived)
- Verifikator (NewPermitSubmissionToVerificator)
- Admin (NewPermitSubmissionToAdmin)
```

### 2. Verifikasi Pengajuan (Verifikator)
```http
POST /api/permits/submissions/{id}/verify
Authorization: Bearer {token}
Content-Type: application/json

{
  "action": "verified",  // atau "revision", "rejected"
  "notes": "Dokumen lengkap dan sesuai"
}

✉️ Notifikasi terkirim ke:
- Pemohon (PermitVerificationCompleted)
- Admin (jika verified: PermitVerifiedToAdmin)
```

### 3. Approval Pengajuan (Admin)
```http
POST /api/permits/submissions/{id}/approve
Authorization: Bearer {token}
Content-Type: application/json

{
  "action": "approved",  // atau "rejected"
  "notes": "Pengajuan disetujui",
  "expired_at": "2027-02-19"  // optional
}

✉️ Notifikasi terkirim ke:
- Pemohon (PermitApprovalCompleted)
```

### 4. Upload Revisi (Pemohon)
```http
POST /api/permits/submissions/{id}/resubmit
Authorization: Bearer {token}
Content-Type: application/json

{
  "notes": "Dokumen sudah diperbaiki"  // optional
}

✉️ Notifikasi terkirim ke:
- Verifikator (PermitRevisionUploaded)
```

### 5. Get Notifications
```http
GET /api/permits/notifications?unread_only=true&per_page=15
Authorization: Bearer {token}

Response:
{
  "notifications": {
    "data": [...],
    "current_page": 1,
    "total": 10
  },
  "stats": {
    "total": 10,
    "unread": 3,
    "by_type": {...}
  }
}
```

### 6. Mark Notification as Read
```http
POST /api/permits/notifications/{notificationId}/read
Authorization: Bearer {token}

Response:
{
  "message": "Notification marked as read"
}
```

### 7. Mark All as Read
```http
POST /api/permits/notifications/read-all
Authorization: Bearer {token}

Response:
{
  "message": "All notifications marked as read"
}
```

---

## 🔄 Flow Lengkap dengan Notifikasi

### Scenario 1: Happy Path (Approved)

```
1. Pemohon Submit
   POST /api/permits/submissions/1/submit
   ✉️ 3 emails terkirim

2. Verifikator Verify (Approved)
   POST /api/permits/submissions/1/verify
   Body: { "action": "verified", "notes": "OK" }
   ✉️ 2 emails terkirim

3. Admin Approve
   POST /api/permits/submissions/1/approve
   Body: { "action": "approved", "notes": "Disetujui" }
   ✉️ 1 email terkirim

✅ SELESAI - Total 6 emails
```

### Scenario 2: Revision Path

```
1. Pemohon Submit
   POST /api/permits/submissions/1/submit
   ✉️ 3 emails terkirim

2. Verifikator Request Revision
   POST /api/permits/submissions/1/verify
   Body: { "action": "revision", "notes": "Lengkapi KTP" }
   ✉️ 1 email terkirim

3. Pemohon Upload Revisi
   POST /api/permits/submissions/1/resubmit
   Body: { "notes": "Sudah dilengkapi" }
   ✉️ 1 email terkirim

4. Verifikator Verify (Approved)
   POST /api/permits/submissions/1/verify
   Body: { "action": "verified", "notes": "OK" }
   ✉️ 2 emails terkirim

5. Admin Approve
   POST /api/permits/submissions/1/approve
   Body: { "action": "approved", "notes": "Disetujui" }
   ✉️ 1 email terkirim

✅ SELESAI - Total 8 emails
```

---

## 🧪 Testing

### Test 1: Submit Pengajuan
```bash
curl -X POST http://localhost:8000/api/permits/submissions/1/submit \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

**Expected:**
- Status 200
- 3 emails terkirim
- Check inbox pemohon, verifikator, admin

### Test 2: Verifikasi
```bash
curl -X POST http://localhost:8000/api/permits/submissions/1/verify \
  -H "Authorization: Bearer VERIFIKATOR_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "action": "verified",
    "notes": "Dokumen lengkap"
  }'
```

**Expected:**
- Status 200
- 2 emails terkirim
- Check inbox pemohon dan admin

### Test 3: Approval
```bash
curl -X POST http://localhost:8000/api/permits/submissions/1/approve \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "action": "approved",
    "notes": "Disetujui",
    "expired_at": "2027-02-19"
  }'
```

**Expected:**
- Status 200
- 1 email terkirim
- Check inbox pemohon

### Test 4: Get Notifications
```bash
curl -X GET "http://localhost:8000/api/permits/notifications?unread_only=true" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

### Test 5: Reminder Command
```bash
php artisan permits:send-reminders
```

**Expected:**
- Output jumlah reminder terkirim
- Check inbox verifikator/admin

---

## 📊 Database Notifications

Semua notifikasi juga tersimpan di database (tabel `notifications`).

### Query Notifications
```php
// Get all notifications
$notifications = auth()->user()->notifications;

// Get unread only
$unread = auth()->user()->unreadNotifications;

// Mark as read
auth()->user()->notifications->markAsRead();

// Get by type
$permitNotifs = auth()->user()->notifications()
    ->where('type', 'like', '%Permit%')
    ->get();
```

---

## 🎨 Email Templates

Semua email sudah menggunakan desain modern dan profesional:
- ✅ Responsive (mobile & desktop)
- ✅ DPMPTSP branding
- ✅ Color-coded buttons
- ✅ Clear call-to-action
- ✅ Information panels
- ✅ Tracking links

**Preview email:**
- Buat route temporary untuk preview
- Atau test kirim ke Mailtrap

---

## ⚙️ Configuration Checklist

### ✅ Yang Sudah Selesai
- [x] Notification classes (8 files)
- [x] Email templates (8 files)
- [x] Service helper class
- [x] Console command
- [x] Controller implementation
- [x] Routes configuration
- [x] Cron job scheduler
- [x] Documentation

### ⏳ Yang Perlu Anda Lakukan
- [ ] Setup email config di .env
- [ ] Setup FRONTEND_URL di .env
- [ ] Setup cron job di server
- [ ] Test kirim email
- [ ] Setup queue (optional)
- [ ] Deploy ke production

---

## 🚀 Quick Commands

```bash
# Test reminder
php artisan permits:send-reminders

# Clear cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Queue (optional)
php artisan queue:table
php artisan migrate
php artisan queue:work

# Check routes
php artisan route:list | grep permits
```

---

## 💡 Tips

1. **Test dengan Mailtrap** dulu sebelum production
2. **Setup Queue** untuk performa optimal
3. **Monitor Logs** di `storage/logs/laravel.log`
4. **Check Email Inbox** spam folder juga
5. **Use Postman** untuk testing API

---

## 🎯 Summary

```
╔══════════════════════════════════════════════════════════════════════════╗
║                                                                          ║
║                    ✅ SISTEM NOTIFIKASI LENGKAP!                        ║
║                                                                          ║
║  📧 8 Notification Classes                                              ║
║  📧 8 Email Templates                                                   ║
║  🔧 Service Helper                                                      ║
║  ⏰ Cron Command                                                        ║
║  🎮 Controller Implementation                                           ║
║  🛣️  Routes Configuration                                               ║
║  📅 Scheduler Setup                                                     ║
║  📚 Complete Documentation                                              ║
║                                                                          ║
║              Tinggal Setup Email & Langsung Pakai! 🚀                   ║
║                                                                          ║
╚══════════════════════════════════════════════════════════════════════════╝
```

---

**Status:** ✅ Complete & Ready to Use  
**Next Step:** Setup email di `.env` dan test!  
**Documentation:** Lihat `NOTIFICATION-INDEX.md` untuk detail lengkap

**Happy Coding! 🎉**
