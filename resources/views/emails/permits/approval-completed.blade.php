@component('mail::message')
# {{ $action === 'approved' ? '🎉 Selamat! Pengajuan Perizinan Disetujui' : 'Pengajuan Perizinan Ditolak' }}

Halo **{{ $applicant->name }}**,

@if($action === 'approved')
Kami dengan senang hati memberitahukan bahwa pengajuan perizinan Anda telah **DISETUJUI** oleh DPMPTSP.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Status:** Disetujui ✅  
**Disetujui oleh:** {{ $submission->approver->name }}  
**Tanggal Persetujuan:** {{ $submission->approved_at->format('d F Y, H:i') }} WIB  
@if($submission->expired_at)
**Masa Berlaku:** Sampai {{ $submission->expired_at->format('d F Y') }}
@endif
@endcomponent

@if($submission->approval_notes)
## Catatan Persetujuan

{{ $submission->approval_notes }}
@endif

## Langkah Selanjutnya

1. **Download Dokumen Perizinan** - Dokumen resmi Anda sudah tersedia
2. **Simpan dengan Baik** - Dokumen ini adalah bukti sah perizinan Anda
3. **Perhatikan Masa Berlaku** - Perpanjang sebelum masa berlaku habis

@component('mail::button', ['url' => $detailUrl, 'color' => 'success'])
Download Dokumen Perizinan
@endcomponent

## Informasi Penting

- Dokumen perizinan dapat didownload dalam format PDF
- Simpan nomor pengajuan untuk referensi di masa depan
- Hubungi kami jika ada pertanyaan terkait perizinan Anda

@else
Mohon maaf, setelah melalui proses review, pengajuan perizinan Anda tidak dapat disetujui.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Status:** Ditolak ❌  
**Ditolak oleh:** {{ $submission->approver->name }}  
**Tanggal:** {{ $submission->approved_at->format('d F Y, H:i') }} WIB

---

**Alasan Penolakan:**  
{{ $submission->approval_notes ?? 'Tidak ada catatan tambahan' }}
@endcomponent

## Informasi

Jika Anda memiliki pertanyaan atau ingin mengajukan banding, silakan hubungi kami. Anda juga dapat mengajukan permohonan baru dengan melengkapi persyaratan yang diperlukan.

@component('mail::button', ['url' => $detailUrl, 'color' => 'primary'])
Lihat Detail Pengajuan
@endcomponent

@endif

---

**Butuh Bantuan?**  
Hubungi kami di support@dpmptsp.go.id atau telepon (021) 1234-5678

Terima kasih atas kepercayaan Anda,  
**Tim DPMPTSP**

@endcomponent
