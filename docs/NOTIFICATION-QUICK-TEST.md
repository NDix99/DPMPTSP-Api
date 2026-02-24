# 🧪 Quick Test Guide - Notifikasi Email

## ⚡ Setup Cepat (5 Menit)

### 1. Edit .env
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

### 2. Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
```

### 3. Test!
```bash
php artisan permits:send-reminders
```

---

## 🚀 Test via Postman/cURL

### Test 1: Submit Pengajuan

**Endpoint:** `POST /api/permits/submissions/{id}/submit`

**Headers:**
```
Authorization: Bearer YOUR_TOKEN
Accept: application/json
```

**Expected Result:**
- ✅ Status 200
- ✅ 3 emails terkirim:
  - Pemohon: "Pengajuan Berhasil Diterima"
  - Verifikator: "Pengajuan Baru Memerlukan Verifikasi"
  - Admin: "Pengajuan Baru Masuk"

**cURL:**
```bash
curl -X POST http://localhost:8000/api/permits/submissions/1/submit \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

---

### Test 2: Verifikasi (Approved)

**Endpoint:** `POST /api/permits/submissions/{id}/verify`

**Headers:**
```
Authorization: Bearer VERIFIKATOR_TOKEN
Content-Type: application/json
Accept: application/json
```

**Body:**
```json
{
  "action": "verified",
  "notes": "Dokumen lengkap dan sesuai"
}
```

**Expected Result:**
- ✅ Status 200
- ✅ 2 emails terkirim:
  - Pemohon: "Pengajuan Telah Diverifikasi"
  - Admin: "Pengajuan Siap Disetujui"

**cURL:**
```bash
curl -X POST http://localhost:8000/api/permits/submissions/1/verify \
  -H "Authorization: Bearer VERIFIKATOR_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "action": "verified",
    "notes": "Dokumen lengkap dan sesuai"
  }'
```

---

### Test 3: Verifikasi (Revision)

**Body:**
```json
{
  "action": "revision",
  "notes": "Mohon lengkapi dokumen KTP dan NPWP"
}
```

**Expected Result:**
- ✅ Status 200
- ✅ 1 email terkirim:
  - Pemohon: "Pengajuan Memerlukan Revisi"

---

### Test 4: Approval (Approved)

**Endpoint:** `POST /api/permits/submissions/{id}/approve`

**Headers:**
```
Authorization: Bearer ADMIN_TOKEN
Content-Type: application/json
Accept: application/json
```

**Body:**
```json
{
  "action": "approved",
  "notes": "Pengajuan disetujui",
  "expired_at": "2027-02-19"
}
```

**Expected Result:**
- ✅ Status 200
- ✅ 1 email terkirim:
  - Pemohon: "Selamat! Pengajuan Disetujui"

**cURL:**
```bash
curl -X POST http://localhost:8000/api/permits/submissions/1/approve \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "action": "approved",
    "notes": "Pengajuan disetujui",
    "expired_at": "2027-02-19"
  }'
```

---

### Test 5: Resubmit (Upload Revisi)

**Endpoint:** `POST /api/permits/submissions/{id}/resubmit`

**Headers:**
```
Authorization: Bearer USER_TOKEN
Content-Type: application/json
Accept: application/json
```

**Body:**
```json
{
  "notes": "Dokumen sudah dilengkapi"
}
```

**Expected Result:**
- ✅ Status 200
- ✅ 1 email terkirim:
  - Verifikator: "Revisi Dokumen Telah Diupload"

---

### Test 6: Get Notifications

**Endpoint:** `GET /api/permits/notifications`

**Query Params:**
- `unread_only=true` (optional)
- `per_page=15` (optional)

**cURL:**
```bash
curl -X GET "http://localhost:8000/api/permits/notifications?unread_only=true" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

**Expected Response:**
```json
{
  "notifications": {
    "data": [
      {
        "id": "uuid",
        "type": "App\\Notifications\\PermitSubmissionReceived",
        "data": {
          "submission_id": 1,
          "message": "..."
        },
        "read_at": null,
        "created_at": "2026-02-19T10:00:00.000000Z"
      }
    ],
    "current_page": 1,
    "total": 10
  },
  "stats": {
    "total": 10,
    "unread": 3,
    "by_type": {
      "PermitSubmissionReceived": 2,
      "PermitVerificationCompleted": 1
    }
  }
}
```

---

### Test 7: Mark as Read

**Endpoint:** `POST /api/permits/notifications/{notificationId}/read`

**cURL:**
```bash
curl -X POST http://localhost:8000/api/permits/notifications/UUID/read \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

---

### Test 8: Mark All as Read

**Endpoint:** `POST /api/permits/notifications/read-all`

**cURL:**
```bash
curl -X POST http://localhost:8000/api/permits/notifications/read-all \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"
```

---

## 🧪 Test via Tinker

### Test Submit Notifikasi
```bash
php artisan tinker

$submission = \App\Models\PermitSubmission::first();
$service = app(\App\Services\PermitNotificationService::class);
$service->notifyNewSubmission($submission);

# Check email inbox
```

### Test Verifikasi Notifikasi
```php
$submission = \App\Models\PermitSubmission::first();
$service = app(\App\Services\PermitNotificationService::class);
$service->notifyVerificationCompleted($submission, 'verified');
```

### Test Approval Notifikasi
```php
$submission = \App\Models\PermitSubmission::first();
$service = app(\App\Services\PermitNotificationService::class);
$service->notifyApprovalCompleted($submission, 'approved');
```

### Test Reminder
```php
$submission = \App\Models\PermitSubmission::first();
$service = app(\App\Services\PermitNotificationService::class);
$stats = $service->sendReminders();
dd($stats);
```

---

## 📧 Test dengan Mailtrap

### Setup Mailtrap
1. Daftar di https://mailtrap.io
2. Buat inbox baru
3. Copy credentials

### Update .env
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@dpmptsp.go.id
MAIL_FROM_NAME="DPMPTSP"
```

### Test
```bash
php artisan config:clear
# Lakukan test submit/verify/approve
# Check Mailtrap inbox
```

---

## ✅ Checklist Testing

### Email Delivery
- [ ] Email terkirim ke pemohon
- [ ] Email terkirim ke verifikator
- [ ] Email terkirim ke admin
- [ ] No spam/bounce
- [ ] Delivery time < 5 detik

### Email Content
- [ ] Subject line benar
- [ ] Nama recipient benar
- [ ] Data submission benar
- [ ] Link/button berfungsi
- [ ] Formatting rapi

### Email Design
- [ ] Responsive di mobile
- [ ] Responsive di desktop
- [ ] Tampil baik di Gmail
- [ ] Tampil baik di Outlook
- [ ] No broken images

### Notification Logic
- [ ] Submit → 3 emails
- [ ] Verify (verified) → 2 emails
- [ ] Verify (revision) → 1 email
- [ ] Approve → 1 email
- [ ] Resubmit → 1 email
- [ ] Reminder → sesuai pending

### Database Notifications
- [ ] Tersimpan di database
- [ ] Dapat di-query
- [ ] Mark as read berfungsi
- [ ] Stats akurat

---

## 🐛 Troubleshooting

### Email tidak terkirim
```bash
# Check config
php artisan config:clear
php artisan cache:clear

# Check queue
php artisan queue:work --once

# Check logs
tail -f storage/logs/laravel.log
```

### Link tidak berfungsi
- Pastikan `FRONTEND_URL` di .env benar
- Check URL generation di notification class

### Template error
```bash
# Clear view cache
php artisan view:clear

# Check blade syntax
php artisan view:cache
```

### Notification tidak tersimpan
```bash
# Check notifications table
php artisan migrate

# Check via() method returns ['mail', 'database']
```

---

## 📊 Expected Results Summary

| Action | Emails Sent | Recipients |
|--------|-------------|------------|
| Submit | 3 | Pemohon, Verifikator, Admin |
| Verify (verified) | 2 | Pemohon, Admin |
| Verify (revision) | 1 | Pemohon |
| Verify (rejected) | 1 | Pemohon |
| Approve (approved) | 1 | Pemohon |
| Approve (rejected) | 1 | Pemohon |
| Resubmit | 1 | Verifikator |
| Reminder | Variable | Verifikator/Admin |

---

## 🎯 Quick Test Scenario

### Complete Flow (5 menit)
```bash
# 1. Submit
curl -X POST http://localhost:8000/api/permits/submissions/1/submit \
  -H "Authorization: Bearer USER_TOKEN"
# ✅ Check: 3 emails

# 2. Verify
curl -X POST http://localhost:8000/api/permits/submissions/1/verify \
  -H "Authorization: Bearer VERIFIKATOR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"action":"verified","notes":"OK"}'
# ✅ Check: 2 emails

# 3. Approve
curl -X POST http://localhost:8000/api/permits/submissions/1/approve \
  -H "Authorization: Bearer ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"action":"approved","notes":"Disetujui"}'
# ✅ Check: 1 email

# Total: 6 emails ✅
```

---

**Status:** Ready to Test!  
**Time:** ~5-10 menit  
**Result:** Email notifikasi lengkap! 🎉
