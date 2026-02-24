@component('mail::message')
# Pengajuan Perizinan Telah Diverifikasi - Menunggu Persetujuan

Halo **{{ $admin->name }}**,

Terdapat pengajuan perizinan yang telah diverifikasi dan menunggu persetujuan Anda.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Pemohon:** {{ $submission->user->name }}  
**Email Pemohon:** {{ $submission->user->email }}  
**Dinas:** {{ $submission->dinas->name }}  
**Diverifikasi oleh:** {{ $submission->verifier->name }}  
**Tanggal Verifikasi:** {{ $submission->verified_at->format('d F Y, H:i') }} WIB  
**Status:** Menunggu Persetujuan ⏳
@endcomponent

@if($submission->verification_notes)
## Catatan Verifikator

{{ $submission->verification_notes }}
@endif

## Tindakan yang Diperlukan

Silakan review hasil verifikasi dan dokumen pengajuan. Anda dapat:

- ✅ **Setujui** - Jika pengajuan telah memenuhi semua persyaratan
- 📝 **Minta Revisi ke Verifikator** - Jika perlu verifikasi ulang
- ❌ **Tolak** - Jika pengajuan tidak dapat disetujui

@component('mail::button', ['url' => $reviewUrl, 'color' => 'success'])
Review & Setujui Pengajuan
@endcomponent

## Informasi Penting

- Target waktu persetujuan: 2-3 hari kerja
- Pastikan semua dokumen dan hasil verifikasi telah diperiksa
- Berikan catatan yang jelas untuk keputusan Anda

---

**Dashboard Admin**  
Kelola semua pengajuan yang menunggu persetujuan

Salam,  
**Sistem DPMPTSP**

@endcomponent
