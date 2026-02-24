@component('mail::message')
# Pengajuan Perizinan Berhasil Diterima

Halo **{{ $applicant->name }}**,

Terima kasih telah mengajukan permohonan perizinan melalui sistem DPMPTSP. Pengajuan Anda telah berhasil kami terima dan sedang dalam proses verifikasi.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Tanggal Pengajuan:** {{ $submission->submitted_at->format('d F Y, H:i') }} WIB  
**Status:** Menunggu Verifikasi
@endcomponent

## Langkah Selanjutnya

Pengajuan Anda akan diverifikasi oleh tim dari **{{ $submission->dinas->name }}**. Proses verifikasi biasanya memakan waktu 3-5 hari kerja.

Anda akan menerima notifikasi email jika:
- Pengajuan memerlukan revisi dokumen
- Pengajuan telah diverifikasi dan diproses lebih lanjut
- Status pengajuan berubah

@component('mail::button', ['url' => $trackingUrl, 'color' => 'primary'])
Lacak Status Pengajuan
@endcomponent

## Informasi Penting

- Pastikan email Anda aktif untuk menerima notifikasi
- Simpan nomor pengajuan untuk tracking
- Hubungi kami jika ada pertanyaan

---

**Butuh Bantuan?**  
Hubungi kami di support@dpmptsp.go.id atau telepon (021) 1234-5678

Terima kasih atas kepercayaan Anda,  
**Tim DPMPTSP**

@endcomponent
