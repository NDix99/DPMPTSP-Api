# Struktur Database Sistem Perizinan

## Overview
Sistem perizinan ini dirancang untuk mengelola pengajuan izin pemerintah dengan flow yang jelas dan terstruktur.

## Tabel Utama

### 1. permit_templates
Template perizinan yang tersedia per dinas.

**Kolom Penting:**
- `code`: Kode unik template (e.g., 'IMB-001', 'SIUP-001')
- `dinas_id`: Relasi ke tabel dinas
- `blade_template_name`: Nama file Blade untuk generate PDF
- `form_fields`: JSON config untuk form builder (field types, validations, dll)
- `field_mapping`: JSON mapping antara form fields dengan variabel template
- `required_documents`: JSON list dokumen yang wajib diupload
- `estimated_days`: Estimasi waktu proses (hari)
- `fee`: Biaya administrasi

**Contoh form_fields:**
```json
{
  "fields": [
    {
      "name": "nama_pemohon",
      "label": "Nama Pemohon",
      "type": "text",
      "required": true,
      "validation": "string|max:255"
    },
    {
      "name": "nik",
      "label": "NIK",
      "type": "text",
      "required": true,
      "validation": "numeric|digits:16"
    },
    {
      "name": "alamat",
      "label": "Alamat",
      "type": "textarea",
      "required": true
    }
  ]
}
```

**Contoh field_mapping:**
```json
{
  "nama_pemohon": "applicant_name",
  "nik": "id_number",
  "alamat": "address"
}
```

**Contoh required_documents:**
```json
[
  "KTP",
  "NPWP",
  "Surat Tanah",
  "Denah Bangunan"
]
```

### 2. permit_submissions
Pengajuan izin dari user.

**Status Flow:**
1. `DRAFT` → Belum disubmit, masih bisa diedit
2. `SUBMITTED` → Sudah disubmit, menunggu verifikasi dokumen
3. `VERIFIED` → Dokumen sudah diverifikasi, menunggu approval
4. `REVISION` → Perlu revisi (kembali ke user)
5. `APPROVED` → Disetujui, siap generate surat
6. `COMPLETED` → Surat sudah diterbitkan
7. `REJECTED` → Ditolak
8. `CANCELLED` → Dibatalkan oleh user

**Kolom Penting:**
- `submission_number`: Nomor unik pengajuan (auto-generated)
- `form_data`: JSON data yang diisi user
- `pdf_path`: Path ke file PDF surat yang sudah digenerate
- `verified_by`, `approved_by`: Tracking siapa yang verifikasi/approve
- `expired_at`: Tanggal kadaluarsa izin (jika applicable)

### 3. permit_documents
Dokumen pendukung yang diupload user.

**Kolom Penting:**
- `submission_id`: Relasi ke permit_submissions
- `document_type`: Jenis dokumen (sesuai required_documents di template)
- `file_path`: Path file di storage
- `status`: PENDING, VERIFIED, REJECTED
- `verified_by`: Siapa yang verifikasi dokumen ini

### 4. permit_histories
Log semua aktivitas pada submission.

**Kolom Penting:**
- `action`: Jenis aksi (SUBMITTED, VERIFIED, APPROVED, dll)
- `status_from`, `status_to`: Perubahan status
- `notes`: Catatan/komentar
- `metadata`: Data tambahan (JSON)

## Relasi Antar Tabel

```
dinas
  └── permit_templates (1:N)
        └── permit_submissions (1:N)
              ├── permit_documents (1:N)
              └── permit_histories (1:N)

users
  ├── permit_submissions (1:N) as applicant
  ├── permit_submissions (1:N) as verifier
  ├── permit_submissions (1:N) as approver
  └── permit_histories (1:N)
```

## Workflow Sistem

### 1. Setup Template (Admin Dinas)
- Admin dinas membuat template perizinan
- Konfigurasi form fields (dynamic form builder)
- Mapping fields ke template Blade
- Set dokumen yang wajib diupload

### 2. Pengajuan (User)
- User pilih jenis izin
- Isi form sesuai template
- Upload dokumen pendukung
- Submit pengajuan → status: SUBMITTED

### 3. Verifikasi Dokumen (Verifikator)
- Verifikator cek kelengkapan dokumen
- Verifikasi setiap dokumen (VERIFIED/REJECTED)
- Jika semua OK → status: VERIFIED
- Jika ada masalah → status: REVISION (kembali ke user)

### 4. Approval (Admin/Kepala Dinas)
- Admin review pengajuan
- Approve → status: APPROVED
- Reject → status: REJECTED

### 5. Generate Surat (Sistem)
- Setelah APPROVED, sistem generate PDF
- Gunakan template Blade + data dari form_data
- Save PDF ke storage
- Update pdf_path di submission
- Status: COMPLETED

### 6. Download Surat (User)
- User bisa download surat yang sudah jadi

## Indexes untuk Performance

Semua tabel sudah dilengkapi index pada kolom yang sering di-query:
- Foreign keys
- Status columns
- Date columns (submitted_at, created_at)
- Search columns (submission_number, code)

## Soft Deletes

Tabel yang menggunakan soft deletes:
- permit_templates
- permit_submissions
- permit_documents

Tabel yang TIDAK soft delete:
- permit_histories (untuk audit trail yang permanen)

## Security Considerations

1. **File Upload**: Validasi tipe file dan size di controller
2. **Access Control**: User hanya bisa akses submission miliknya sendiri
3. **Role-based**: Verifikator dan Admin punya akses berbeda
4. **Audit Trail**: Semua aksi tercatat di permit_histories
5. **Soft Delete**: Data tidak benar-benar terhapus untuk keperluan audit

## Next Steps

1. ✅ Migration sudah dibuat dan dijalankan
2. ⏳ Buat Models dengan relationships
3. ⏳ Buat Controllers (CRUD + workflow actions)
4. ⏳ Buat Resources untuk API response
5. ⏳ Buat Blade templates untuk PDF
6. ⏳ Setup PDF generator (DomPDF/TCPDF)
7. ⏳ Buat Seeders untuk sample data
8. ⏳ Testing
