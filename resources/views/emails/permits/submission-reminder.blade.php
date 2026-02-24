@component('mail::message')
# ⏰ Reminder: Pengajuan Perizinan Menunggu Tindakan

Halo **{{ $recipient->name }}**,

Ini adalah pengingat bahwa terdapat pengajuan perizinan yang telah menunggu tindakan Anda selama **{{ $daysWaiting }} hari**.

@component('mail::panel')
**Nomor Pengajuan:** {{ $submission->submission_number }}  
**Jenis Perizinan:** {{ $submission->template->name }}  
**Pemohon:** {{ $submission->user->name }}  
**Tanggal Pengajuan:** {{ $submission->submitted_at->format('d F Y, H:i') }} WIB  
**Status:** {{ $submission->status }}  
**Menunggu sejak:** {{ $daysWaiting }} hari yang lalu
@endcomponent

## Tindakan yang Diperlukan

Mohon untuk segera melakukan review dan tindakan yang diperlukan terhadap pengajuan ini untuk menjaga kualitas layanan kami.

**Target waktu penyelesaian:**
- Verifikasi: 3-5 hari kerja
- Persetujuan: 2-3 hari kerja

@component('mail::button', ['url' => $reviewUrl, 'color' => 'primary'])
Review Pengajuan Sekarang
@endcomponent

## Informasi

Penundaan yang terlalu lama dapat mempengaruhi kepuasan pemohon dan kualitas layanan DPMPTSP. Terima kasih atas perhatian dan tindakan cepat Anda.

---

**Pertanyaan?**  
Hubungi admin DPMPTSP di admin@dpmptsp.go.id

Salam,  
**Sistem DPMPTSP**

@endcomponent
