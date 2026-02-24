# 📊 Diagram Flow Notifikasi Email

## 🔄 Complete Flow Diagram

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         SISTEM NOTIFIKASI PERIZINAN                      │
└─────────────────────────────────────────────────────────────────────────┘

┌──────────────┐
│   PEMOHON    │
│   (USER)     │
└──────┬───────┘
       │
       │ 1. Submit Pengajuan
       ↓
┌──────────────────────────────────────────────────────────────────────────┐
│  STATUS: DRAFT → SUBMITTED                                               │
│  ✉️ NOTIFIKASI:                                                          │
│  • PermitSubmissionReceived → Pemohon                                    │
│  • NewPermitSubmissionToVerificator → Verifikator (Dinas)               │
│  • NewPermitSubmissionToAdmin → Admin (DPMPTSP)                          │
└──────────────────────────────────────────────────────────────────────────┘
       │
       │ Menunggu Verifikasi (3-5 hari)
       ↓
┌──────────────┐
│ VERIFIKATOR  │
│   (DINAS)    │
└──────┬───────┘
       │
       │ 2a. Verifikasi: VERIFIED
       ↓
┌──────────────────────────────────────────────────────────────────────────┐
│  STATUS: SUBMITTED → VERIFIED                                            │
│  ✉️ NOTIFIKASI:                                                          │
│  • PermitVerificationCompleted('verified') → Pemohon                     │
│  • PermitVerifiedToAdmin → Admin (DPMPTSP)                               │
└──────────────────────────────────────────────────────────────────────────┘
       │
       │ Menunggu Approval (2-3 hari)
       ↓
┌──────────────┐
│    ADMIN     │
│  (DPMPTSP)   │
└──────┬───────┘
       │
       │ 3a. Approval: APPROVED
       ↓
┌──────────────────────────────────────────────────────────────────────────┐
│  STATUS: VERIFIED → COMPLETED                                            │
│  ✉️ NOTIFIKASI:                                                          │
│  • PermitApprovalCompleted('approved') → Pemohon                         │
│  📄 Generate PDF Perizinan                                               │
└──────────────────────────────────────────────────────────────────────────┘
       │
       ↓
   ✅ SELESAI


═══════════════════════════════════════════════════════════════════════════

ALTERNATIVE FLOWS:

┌──────────────┐
│ VERIFIKATOR  │
└──────┬───────┘
       │
       │ 2b. Verifikasi: REVISION
       ↓
┌──────────────────────────────────────────────────────────────────────────┐
│  STATUS: SUBMITTED → REVISION                                            │
│  ✉️ NOTIFIKASI:                                                          │
│  • PermitVerificationCompleted('revision') → Pemohon                     │
└──────────────────────────────────────────────────────────────────────────┘
       │
       │ Pemohon perbaiki dokumen
       ↓
┌──────────────┐
│   PEMOHON    │
└──────┬───────┘
       │
       │ 4. Upload Revisi & Resubmit
       ↓
┌──────────────────────────────────────────────────────────────────────────┐
│  STATUS: REVISION → SUBMITTED                                            │
│  ✉️ NOTIFIKASI:                                                          │
│  • PermitRevisionUploaded → Verifikator (yang sama)                      │
└──────────────────────────────────────────────────────────────────────────┘
       │
       │ Kembali ke proses verifikasi
       ↓
   (Loop ke step 2)


═══════════════════════════════════════════════════════════════════════════

┌──────────────┐
│ VERIFIKATOR  │
└──────┬───────┘
       │
       │ 2c. Verifikasi: REJECTED
       ↓
┌──────────────────────────────────────────────────────────────────────────┐
│  STATUS: SUBMITTED → REJECTED                                            │
│  ✉️ NOTIFIKASI:                                                          │
│  • PermitVerificationCompleted('rejected') → Pemohon                     │
└──────────────────────────────────────────────────────────────────────────┘
       │
       ↓
   ❌ DITOLAK


═══════════════════════════════════════════════════════════════════════════

┌──────────────┐
│    ADMIN     │
└──────┬───────┘
       │
       │ 3b. Approval: REJECTED
       ↓
┌──────────────────────────────────────────────────────────────────────────┐
│  STATUS: VERIFIED → REJECTED                                             │
│  ✉️ NOTIFIKASI:                                                          │
│  • PermitApprovalCompleted('rejected') → Pemohon                         │
└──────────────────────────────────────────────────────────────────────────┘
       │
       ↓
   ❌ DITOLAK


═══════════════════════════════════════════════════════════════════════════

REMINDER SYSTEM (Automated):

┌──────────────────────────────────────────────────────────────────────────┐
│  CRON JOB: Daily at 09:00 AM                                             │
│  Command: php artisan permits:send-reminders                             │
└──────────────────────────────────────────────────────────────────────────┘
       │
       ├─→ Cek SUBMITTED > 3 hari
       │   ↓
       │   ✉️ PermitSubmissionReminder → Verifikator
       │
       └─→ Cek VERIFIED > 2 hari
           ↓
           ✉️ PermitSubmissionReminder → Admin

```

---

## 📋 Status Transition Table

| From Status | Action | To Status | Notifikasi |
|-------------|--------|-----------|------------|
| DRAFT | Submit | SUBMITTED | ✉️ 3 emails (Pemohon, Verifikator, Admin) |
| SUBMITTED | Verify (Approved) | VERIFIED | ✉️ 2 emails (Pemohon, Admin) |
| SUBMITTED | Verify (Revision) | REVISION | ✉️ 1 email (Pemohon) |
| SUBMITTED | Verify (Rejected) | REJECTED | ✉️ 1 email (Pemohon) |
| REVISION | Resubmit | SUBMITTED | ✉️ 1 email (Verifikator) |
| VERIFIED | Approve (Approved) | COMPLETED | ✉️ 1 email (Pemohon) |
| VERIFIED | Approve (Rejected) | REJECTED | ✉️ 1 email (Pemohon) |

---

## 🎯 Notification Matrix

### Pemohon (USER) Menerima:
1. ✅ PermitSubmissionReceived - Saat submit
2. 📝 PermitVerificationCompleted - Hasil verifikasi (3 kemungkinan)
3. 🎉 PermitApprovalCompleted - Hasil final (2 kemungkinan)

**Total: 3 jenis notifikasi, 6 kemungkinan**

### Verifikator (DINAS) Menerima:
1. 🔔 NewPermitSubmissionToVerificator - Pengajuan baru
2. 🔄 PermitRevisionUploaded - Revisi diupload
3. ⏰ PermitSubmissionReminder - Reminder jika > 3 hari

**Total: 3 jenis notifikasi**

### Admin (DPMPTSP) Menerima:
1. 📨 NewPermitSubmissionToAdmin - Pengajuan baru (info)
2. ✅ PermitVerifiedToAdmin - Siap diapprove
3. ⏰ PermitSubmissionReminder - Reminder jika > 2 hari

**Total: 3 jenis notifikasi**

---

## 🕐 Timeline Estimasi

```
Day 0: Pemohon submit
       ↓ ✉️ 3 emails terkirim
       
Day 1-3: Verifikator review
       
Day 3: ⏰ Reminder ke Verifikator (jika belum action)
       
Day 3-5: Verifikator action
       ↓ ✉️ 1-2 emails terkirim
       
Day 5-7: Admin review (jika verified)
       
Day 7: ⏰ Reminder ke Admin (jika belum action)
       
Day 7-10: Admin approval
       ↓ ✉️ 1 email terkirim
       
Total: 7-10 hari kerja (ideal)
```

---

## 🎨 Email Template Preview

### 1. Submission Received (Pemohon)
```
┌─────────────────────────────────────────┐
│ 📧 Pengajuan Perizinan Berhasil Diterima│
├─────────────────────────────────────────┤
│ Halo [Nama Pemohon],                    │
│                                         │
│ ┌─────────────────────────────────────┐ │
│ │ Nomor: PER-2026-001                 │ │
│ │ Jenis: Izin Usaha                   │ │
│ │ Status: Menunggu Verifikasi         │ │
│ └─────────────────────────────────────┘ │
│                                         │
│ [Lacak Status Pengajuan] (Button)      │
└─────────────────────────────────────────┘
```

### 2. New Submission (Verifikator)
```
┌─────────────────────────────────────────┐
│ 🔔 Pengajuan Baru Memerlukan Verifikasi │
├─────────────────────────────────────────┤
│ Halo [Nama Verifikator],                │
│                                         │
│ ┌─────────────────────────────────────┐ │
│ │ Nomor: PER-2026-001                 │ │
│ │ Pemohon: John Doe                   │ │
│ │ Jenis: Izin Usaha                   │ │
│ └─────────────────────────────────────┘ │
│                                         │
│ [Review Pengajuan Sekarang] (Button)   │
└─────────────────────────────────────────┘
```

### 3. Verification Completed - Approved (Pemohon)
```
┌─────────────────────────────────────────┐
│ ✅ Pengajuan Telah Diverifikasi         │
├─────────────────────────────────────────┤
│ Halo [Nama Pemohon],                    │
│                                         │
│ Kabar baik! Pengajuan Anda telah        │
│ diverifikasi dan akan diproses lebih    │
│ lanjut oleh admin DPMPTSP.              │
│                                         │
│ [Lihat Detail] (Button)                │
└─────────────────────────────────────────┘
```

### 4. Approval Completed - Approved (Pemohon)
```
┌─────────────────────────────────────────┐
│ 🎉 Selamat! Pengajuan Disetujui         │
├─────────────────────────────────────────┤
│ Halo [Nama Pemohon],                    │
│                                         │
│ ┌─────────────────────────────────────┐ │
│ │ Status: DISETUJUI ✅                │ │
│ │ Masa Berlaku: s/d 19 Feb 2027       │ │
│ └─────────────────────────────────────┘ │
│                                         │
│ [Download Dokumen Perizinan] (Button)  │
└─────────────────────────────────────────┘
```

---

## 🔧 Implementation Checklist

### Backend
- [ ] Inject PermitNotificationService di controller
- [ ] Implementasi notifikasi di submit action
- [ ] Implementasi notifikasi di verify action
- [ ] Implementasi notifikasi di approve action
- [ ] Implementasi notifikasi di resubmit action
- [ ] Setup cron job untuk reminder
- [ ] Test semua flow notifikasi

### Configuration
- [ ] Setup SMTP di .env
- [ ] Setup FRONTEND_URL di .env
- [ ] Setup queue (optional)
- [ ] Setup supervisor untuk queue worker (production)

### Testing
- [ ] Test email ke pemohon
- [ ] Test email ke verifikator
- [ ] Test email ke admin
- [ ] Test reminder command
- [ ] Test queue processing

### Frontend
- [ ] Implementasi notification bell
- [ ] Implementasi notification list
- [ ] Implementasi mark as read
- [ ] Real-time notification (optional)

---

**Diagram ini menunjukkan complete flow dari submit sampai approval dengan semua kemungkinan path dan notifikasi yang terkirim.**
