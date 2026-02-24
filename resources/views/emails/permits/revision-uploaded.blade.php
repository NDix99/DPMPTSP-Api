@component('mail::message')
# Dokumen Revisi Telah Diupload

Halo **{{ $verificator->name }}**,

Pemohon telah mengupload dokumen revisi untuk pengajuan perizinan yang Anda minta untuk diperbaiki.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Pemohon:** {{ $submission->user->name }}  
**Email Pemohon:** {{ $submission->user->email }}  
**Tanggal Upload Revisi:** {{ $submission->updated_at->format('d F Y, H:i') }} WIB  
**Status:** Menunggu Verifikasi Ulang 🔄
@endcomponent

@if($submission->notes)
## Catatan dari Pemohon

{{ $submission->notes }}
@endif

## Tindakan yang Diperlukan

Silakan review kembali dokumen yang telah diperbaiki oleh pemohon. Pastikan semua revisi yang diminta telah dilengkapi dengan benar.

@component('mail::button', ['url' => $reviewUrl, 'color' => 'primary'])
Review Dokumen Revisi
@endcomponent

## Catatan Verifikasi Sebelumnya

@if($submission->verification_notes)
{{ $submission->verification_notes }}
@else
Tidak ada catatan verifikasi sebelumnya.
@endif

---

**Pertanyaan?**  
Hubungi admin DPMPTSP di admin@dpmptsp.go.id

Salam,  
**Sistem DPMPTSP**

@endcomponent
