# Permit System - PDF Generation

## Overview

Sistem PDF generation menggunakan DomPDF untuk menghasilkan surat izin dalam format PDF dari template Blade yang sudah disiapkan.

## Architecture

```
Approved Submission
  ↓
Admin clicks "Generate PDF"
  ↓
PermitPdfService
  ↓
Load Blade Template
  ↓
Map Form Data to Template Variables
  ↓
Generate PDF with DomPDF
  ↓
Save to Storage (public/permits/pdfs/)
  ↓
Update Submission (status: COMPLETED, pdf_path)
  ↓
Log History
  ↓
Return PDF URL
```

## Components

### 1. PermitPdfService

Service class yang handle semua operasi PDF.

**Methods:**

- `generatePdf($submission)` - Generate PDF dari submission yang APPROVED
- `downloadPdf($submission)` - Download PDF yang sudah digenerate
- `previewPdf($submission)` - Preview PDF di browser
- `regeneratePdf($submission)` - Regenerate PDF (hapus yang lama, buat baru)

**Usage:**
```php
use App\Services\PermitPdfService;

$pdfService = new PermitPdfService();
$result = $pdfService->generatePdf($submission);

if ($result['success']) {
    $pdfPath = $result['path'];
    $pdfUrl = url('storage/' . $pdfPath);
}
```

### 2. PermitPdfController

Controller untuk handle PDF operations via API.

**Endpoints:**

- `POST /api/permits/submissions/{id}/generate-pdf` - Generate PDF (Admin)
- `POST /api/permits/submissions/{id}/regenerate-pdf` - Regenerate PDF (Admin)
- `GET /api/permits/submissions/{id}/download-pdf` - Download PDF
- `GET /api/permits/submissions/{id}/preview-pdf` - Preview PDF

### 3. Blade Templates

Template Blade untuk layout surat izin.

**Location:** `resources/views/permits/`

**Available Templates:**

1. `imb_template.blade.php` - Template untuk Izin Mendirikan Bangunan
2. `generic_template.blade.php` - Template generic untuk semua jenis izin

**Template Variables:**

```php
$submission  // PermitSubmission model
$template    // PermitTemplate model
$user        // User model (pemohon)
$dinas       // Dinas model
$approver    // User model (yang approve)
$form_data   // Array of mapped form data
$generated_at // Carbon timestamp
```

## Creating Custom Templates

### Step 1: Create Blade File

Create new file in `resources/views/permits/`:

```blade
<!-- resources/views/permits/siup_template.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Izin Usaha Perdagangan</title>
    <style>
        /* Your CSS here */
    </style>
</head>
<body>
    <!-- Your template content -->
    <h1>{{ $template->name }}</h1>
    <p>Nomor: {{ $submission->submission_number }}</p>
    
    <!-- Use mapped data -->
    <p>Nama: {{ $form_data['business_name'] }}</p>
    <p>Alamat: {{ $form_data['business_address'] }}</p>
</body>
</html>
```

### Step 2: Configure Template in Database

When creating PermitTemplate:

```json
{
  "blade_template_name": "permits.siup_template",
  "field_mapping": {
    "nama_usaha": "business_name",
    "alamat_usaha": "business_address"
  }
}
```

### Step 3: Test Template

Use preview endpoint to test:

```bash
GET /api/permits/submissions/{id}/preview-pdf
```

## Template Best Practices

### 1. CSS Styling

DomPDF supports limited CSS. Use inline styles or `<style>` tag.

**Supported:**
- Basic layout (margin, padding, width, height)
- Text styling (font-family, font-size, color, text-align)
- Borders and backgrounds
- Tables

**Not Supported:**
- Flexbox
- Grid
- Complex positioning
- Modern CSS3 features

### 2. Fonts

Use web-safe fonts:
- Times New Roman (default for formal documents)
- Arial
- Helvetica
- Courier

### 3. Page Setup

```css
@page {
    margin: 2cm 2cm 2cm 2cm;
}
```

### 4. Images

Use absolute URLs or base64:

```blade
<img src="{{ public_path('images/logo.png') }}" alt="Logo">
```

### 5. Tables

Use tables for layout (DomPDF handles tables well):

```blade
<table style="width: 100%;">
    <tr>
        <td style="width: 200px;">Label</td>
        <td>:</td>
        <td>Value</td>
    </tr>
</table>
```

## API Usage

### Generate PDF (Admin)

```bash
POST /api/permits/submissions/1/generate-pdf
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "PDF berhasil digenerate",
  "pdf_url": "http://localhost/storage/permits/pdfs/IMB-2026-02-0001_20260218120000.pdf",
  "pdf_path": "permits/pdfs/IMB-2026-02-0001_20260218120000.pdf"
}
```

### Download PDF

```bash
GET /api/permits/submissions/1/download-pdf
Authorization: Bearer {token}
```

**Response:** Binary PDF file (download)

### Preview PDF

```bash
GET /api/permits/submissions/1/preview-pdf
Authorization: Bearer {token}
```

**Response:** PDF displayed in browser

### Regenerate PDF (Admin)

```bash
POST /api/permits/submissions/1/regenerate-pdf
Authorization: Bearer {token}
```

**Response:**
```json
{
  "message": "PDF berhasil digenerate",
  "pdf_url": "http://localhost/storage/permits/pdfs/IMB-2026-02-0001_20260218130000.pdf",
  "pdf_path": "permits/pdfs/IMB-2026-02-0001_20260218130000.pdf"
}
```

## Authorization

### Generate/Regenerate PDF
- ADMIN from same dinas
- SUPERADMIN

### Download/Preview PDF
- Owner (USER who created submission)
- VERIFIKATOR from same dinas
- ADMIN from same dinas
- SUPERADMIN

## File Storage

**Location:** `storage/app/public/permits/pdfs/`

**Filename Format:** `{SUBMISSION_NUMBER}_{TIMESTAMP}.pdf`

Example: `IMB-2026-02-0001_20260218120000.pdf`

**Public URL:** `http://localhost/storage/permits/pdfs/{filename}`

## Error Handling

### Common Errors

1. **PDF belum digenerate**
```json
{
  "message": "PDF belum digenerate"
}
```

2. **File tidak ditemukan**
```json
{
  "message": "File PDF tidak ditemukan"
}
```

3. **Status tidak APPROVED**
```json
{
  "message": "PDF hanya dapat digenerate untuk pengajuan yang sudah disetujui"
}
```

4. **Template tidak ditemukan**
```json
{
  "message": "Gagal generate PDF: View [permits.xxx] not found."
}
```

## Testing

### Manual Testing

1. Create submission
2. Upload documents
3. Submit submission
4. Verify documents (as Verifikator)
5. Verify submission (as Verifikator)
6. Approve submission (as Admin)
7. Generate PDF (as Admin)
8. Download/Preview PDF

### Test with Postman

```javascript
// Generate PDF
pm.test("Generate PDF", function () {
    pm.response.to.have.status(200);
    pm.expect(pm.response.json().pdf_url).to.exist;
});

// Download PDF
pm.test("Download PDF", function () {
    pm.response.to.have.status(200);
    pm.response.to.have.header("Content-Type", "application/pdf");
});
```

## Configuration

### DomPDF Config

File: `config/dompdf.php`

**Key Settings:**

```php
'defines' => [
    'font_dir' => storage_path('fonts/'),
    'font_cache' => storage_path('fonts/'),
    'temp_dir' => sys_get_temp_dir(),
    'chroot' => realpath(base_path()),
    'enable_font_subsetting' => false,
    'pdf_backend' => 'CPDF',
    'default_media_type' => 'screen',
    'default_paper_size' => 'a4',
    'default_font' => 'serif',
    'dpi' => 96,
    'enable_php' => false,
    'enable_javascript' => true,
    'enable_remote' => true,
    'font_height_ratio' => 1.1,
    'enable_html5_parser' => true,
],
```

## Performance Tips

1. **Cache templates** - Blade templates are cached automatically
2. **Optimize images** - Use compressed images
3. **Minimize CSS** - Keep styles simple
4. **Async generation** - Consider queue for large PDFs
5. **Storage cleanup** - Implement periodic cleanup of old PDFs

## Future Enhancements

1. **Queue Jobs** - Generate PDF in background
2. **Digital Signature** - Add digital signature to PDF
3. **Watermark** - Add watermark for draft/preview
4. **QR Code** - Add QR code for verification
5. **Email Attachment** - Auto-send PDF via email
6. **Batch Generation** - Generate multiple PDFs at once
7. **PDF Compression** - Compress PDF to reduce file size
8. **Cloud Storage** - Store PDFs in S3/GCS

## Troubleshooting

### PDF tidak ter-generate

1. Check storage permissions: `storage/app/public/permits/pdfs/`
2. Check Blade template exists
3. Check field mapping is correct
4. Check submission status is APPROVED

### PDF layout rusak

1. Simplify CSS (avoid flexbox/grid)
2. Use tables for layout
3. Test with preview endpoint
4. Check DomPDF documentation for supported CSS

### Font tidak muncul

1. Use web-safe fonts
2. Install custom fonts in `storage/fonts/`
3. Configure font in `config/dompdf.php`

### File size terlalu besar

1. Optimize images
2. Reduce image resolution
3. Use PDF compression
4. Minimize embedded fonts

## Summary

PDF generation system sudah lengkap dengan:
- ✅ Service class untuk PDF operations
- ✅ Controller dengan authorization
- ✅ 4 API endpoints
- ✅ 2 sample Blade templates
- ✅ File storage management
- ✅ History logging
- ✅ Error handling

Sistem siap digunakan untuk generate surat izin dalam format PDF!
