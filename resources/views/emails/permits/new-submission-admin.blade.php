@component('mail::message')
# Pengajuan Perizinan Baru Masuk

Halo **{{ $admin->name }}**,

Terdapat pengajuan perizinan baru yang telah masuk ke sistem DPMPTSP.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Pemohon:** {{ $submission->user->name }}  
**Email Pemohon:** {{ $submission->user->email }}  
**Dinas Terkait:** {{ $submission->dinas->name }}  
**Tanggal Pengajuan:** {{ $submission->submitted_at->format('d F Y, H:i') }} WIB  
**Status:** Menunggu Verifikasi
@endcomponent

## Informasi

Pengajuan ini akan diverifikasi terlebih dahulu oleh verifikator dari {{ $submission->dinas->name }}. Anda akan menerima notifikasi ketika pengajuan telah diverifikasi dan siap untuk disetujui.

@component('mail::button', ['url' => $reviewUrl, 'color' => 'primary'])
Lihat Detail Pengajuan
@endcomponent

## Monitoring

Anda dapat memantau progress pengajuan ini melalui dashboard admin. Sistem akan mengirimkan notifikasi otomatis untuk setiap perubahan status.

---

**Dashboard Admin**  
Akses dashboard untuk melihat semua pengajuan yang sedang berjalan

Salam,  
**Sistem DPMPTSP**

@endcomponent
