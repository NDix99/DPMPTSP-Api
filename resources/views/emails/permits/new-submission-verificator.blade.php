@component('mail::message')
# Pengajuan Perizinan Baru Memerlukan Verifikasi

Halo **{{ $verificator->name }}**,

Terdapat pengajuan perizinan baru yang memerlukan verifikasi Anda.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Pemohon:** {{ $submission->user->name }}  
**Email Pemohon:** {{ $submission->user->email }}  
**Tanggal Pengajuan:** {{ $submission->submitted_at->format('d F Y, H:i') }} WIB  
**Dinas:** {{ $submission->dinas->name }}
@endcomponent

## Tindakan yang Diperlukan

Silakan review dokumen dan data yang telah diajukan oleh pemohon. Anda dapat:

- ✅ **Verifikasi** - Jika semua dokumen lengkap dan sesuai
- 📝 **Minta Revisi** - Jika ada dokumen yang perlu diperbaiki
- ❌ **Tolak** - Jika pengajuan tidak memenuhi syarat

@component('mail::button', ['url' => $reviewUrl, 'color' => 'success'])
Review Pengajuan Sekarang
@endcomponent

## Catatan Penting

- Target waktu verifikasi: 3-5 hari kerja
- Pastikan semua dokumen telah diperiksa dengan teliti
- Berikan catatan yang jelas jika meminta revisi

---

**Pertanyaan?**  
Hubungi admin DPMPTSP di admin@dpmptsp.go.id

Salam,  
**Sistem DPMPTSP**

@endcomponent
