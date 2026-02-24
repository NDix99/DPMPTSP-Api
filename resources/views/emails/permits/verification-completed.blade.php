@component('mail::message')
# {{ $action === 'verified' ? 'Pengajuan Perizinan Telah Diverifikasi' : ($action === 'revision' ? 'Pengajuan Perizinan Memerlukan Revisi' : 'Pengajuan Perizinan Ditolak') }}

Halo **{{ $applicant->name }}**,

@if($action === 'verified')
Kabar baik! Pengajuan perizinan Anda telah berhasil diverifikasi oleh tim verifikator.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Status:** Terverifikasi ✅  
**Diverifikasi oleh:** {{ $submission->verifier->name }}  
**Tanggal Verifikasi:** {{ $submission->verified_at->format('d F Y, H:i') }} WIB
@endcomponent

## Langkah Selanjutnya

Pengajuan Anda akan diproses lebih lanjut oleh admin DPMPTSP untuk persetujuan final. Anda akan menerima notifikasi setelah proses persetujuan selesai.

**Estimasi waktu:** 2-3 hari kerja

@elseif($action === 'revision')
Pengajuan perizinan Anda memerlukan revisi. Mohon untuk melengkapi atau memperbaiki dokumen sesuai catatan di bawah ini.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Status:** Perlu Revisi 📝  
**Diverifikasi oleh:** {{ $submission->verifier->name }}  
**Tanggal:** {{ $submission->verified_at->format('d F Y, H:i') }} WIB

---

**Catatan Verifikator:**  
{{ $submission->verification_notes ?? 'Tidak ada catatan tambahan' }}
@endcomponent

## Tindakan yang Diperlukan

Silakan login ke sistem dan upload dokumen yang telah diperbaiki. Setelah revisi diupload, pengajuan Anda akan diverifikasi kembali.

@else
Mohon maaf, pengajuan perizinan Anda tidak dapat diproses lebih lanjut.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Status:** Ditolak ❌  
**Ditolak oleh:** {{ $submission->verifier->name }}  
**Tanggal:** {{ $submission->verified_at->format('d F Y, H:i') }} WIB

---

**Alasan Penolakan:**  
{{ $submission->verification_notes ?? 'Tidak ada catatan tambahan' }}
@endcomponent

## Informasi

Jika Anda merasa ada kesalahan atau ingin mengajukan kembali, silakan hubungi kami atau buat pengajuan baru dengan melengkapi persyaratan yang diperlukan.

@endif

@component('mail::button', ['url' => $detailUrl, 'color' => $action === 'verified' ? 'success' : ($action === 'revision' ? 'primary' : 'error')])
{{ $action === 'revision' ? 'Upload Dokumen Revisi' : 'Lihat Detail Pengajuan' }}
@endcomponent

---

**Butuh Bantuan?**  
Hubungi kami di support@dpmptsp.go.id atau telepon (021) 1234-5678

Terima kasih,  
**Tim DPMPTSP**

@endcomponent
