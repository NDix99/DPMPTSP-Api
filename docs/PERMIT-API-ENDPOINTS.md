# Permit System - API Endpoints Documentation

## Base URL
```
/api/permits
```

## Authentication
All endpoints require authentication via Sanctum token:
```
Authorization: Bearer {token}
```

## Role-Based Access
- **USER**: Can create and manage their own submissions
- **VERIFIKATOR**: Can verify documents and submissions
- **ADMIN**: Can approve/reject submissions
- **SUPERADMIN**: Full access to all operations

---

## 1. Templates

### GET /api/permits/templates
Get list of permit templates.

**Access**: All authenticated users

**Query Parameters**:
- `dinas_id` (optional): Filter by dinas
- `category` (optional): Filter by category
- `is_active` (optional): Filter by active status (true/false)
- `search` (optional): Search by name, code, or description
- `with_count` (optional): Include submissions count (true/false)
- `per_page` (optional): Items per page (default: 15)

**Response**:
```json
{
  "data": [
    {
      "id": 1,
      "code": "IMB",
      "name": "Izin Mendirikan Bangunan",
      "description": "Permohonan izin untuk mendirikan bangunan baru",
      "category": "Bangunan",
      "form_fields": {...},
      "field_mapping": {...},
      "required_documents": ["KTP", "Surat Tanah"],
      "estimated_days": 14,
      "fee": 500000,
      "fee_formatted": "Rp 500.000",
      "is_active": true,
      "dinas": {...},
      "submissions_count": 10
    }
  ],
  "meta": {...},
  "links": {...}
}
```

### GET /api/permits/templates/{id}
Get single template details.

**Access**: All authenticated users

### POST /api/permits/templates
Create new template.

**Access**: ADMIN, SUPERADMIN

**Request Body**:
```json
{
  "dinas_id": 1,
  "code": "IMB",
  "name": "Izin Mendirikan Bangunan",
  "description": "...",
  "category": "Bangunan",
  "blade_template_name": "permits.imb_template",
  "form_fields": {
    "fields": [
      {
        "name": "nama_pemohon",
        "label": "Nama Pemohon",
        "type": "text",
        "required": true
      }
    ]
  },
  "field_mapping": {
    "nama_pemohon": "applicant_name"
  },
  "required_documents": ["KTP", "Surat Tanah"],
  "estimated_days": 14,
  "fee": 500000,
  "is_active": true,
  "order": 1
}
```

### PUT /api/permits/templates/{id}
Update template.

**Access**: ADMIN, SUPERADMIN

### DELETE /api/permits/templates/{id}
Delete template (only if no submissions exist).

**Access**: ADMIN, SUPERADMIN

---

## 2. Submissions

### GET /api/permits/submissions
Get list of submissions.

**Access**: All authenticated users
- USER: Only their own submissions
- VERIFIKATOR/ADMIN: Submissions from their dinas
- SUPERADMIN: All submissions

**Query Parameters**:
- `status` (optional): Filter by status
- `template_id` (optional): Filter by template
- `search` (optional): Search by submission number
- `with_documents` (optional): Include documents (true/false)
- `with_histories` (optional): Include histories (true/false)
- `per_page` (optional): Items per page (default: 15)

**Response**:
```json
{
  "data": [
    {
      "id": 1,
      "submission_number": "IMB/2026/02/0001",
      "status": "SUBMITTED",
      "status_label": "Diajukan",
      "status_color": "blue",
      "form_data": {...},
      "template": {...},
      "user": {...},
      "dinas": {...},
      "documents": [...],
      "can_edit": false,
      "can_submit": false,
      "has_all_documents": true,
      "created_at": "2026-02-18T10:00:00.000000Z"
    }
  ]
}
```

### POST /api/permits/submissions
Create new submission (DRAFT status).

**Access**: All authenticated users

**Request Body**:
```json
{
  "template_id": 1,
  "form_data": {
    "nama_pemohon": "John Doe",
    "nik": "1234567890123456",
    "alamat": "Jl. Example No. 123"
  },
  "notes": "Catatan tambahan"
}
```

### GET /api/permits/submissions/{id}
Get single submission details.

**Access**: Owner, Verifikator/Admin from same dinas, SuperAdmin

### PUT /api/permits/submissions/{id}
Update submission (only DRAFT or REVISION status).

**Access**: Owner only

**Request Body**:
```json
{
  "form_data": {...},
  "notes": "Updated notes"
}
```

### DELETE /api/permits/submissions/{id}
Delete submission (only DRAFT status).

**Access**: Owner only

---

## 3. Documents

### GET /api/permits/submissions/{submissionId}/documents
Get all documents for a submission.

**Access**: Owner, Verifikator/Admin from same dinas, SuperAdmin

### POST /api/permits/documents
Upload a document.

**Access**: Owner only

**Request Body** (multipart/form-data):
```
submission_id: 1
document_type: "KTP"
file: [binary]
```

**Response**:
```json
{
  "data": {
    "id": 1,
    "submission_id": 1,
    "document_type": "KTP",
    "file_name": "ktp.pdf",
    "file_size": 1024000,
    "file_size_human": "1 MB",
    "file_url": "http://localhost/storage/permits/documents/...",
    "status": "PENDING",
    "is_verified": false
  }
}
```

### GET /api/permits/documents/{id}
Get single document details.

**Access**: Owner, Verifikator/Admin from same dinas, SuperAdmin

### POST /api/permits/documents/{id}/verify
Verify or reject a document.

**Access**: VERIFIKATOR, ADMIN, SUPERADMIN

**Request Body**:
```json
{
  "status": "VERIFIED",
  "notes": "Dokumen lengkap dan sesuai"
}
```

### DELETE /api/permits/documents/{id}
Delete a document (only if submission is editable).

**Access**: Owner only

---

## 4. Workflow Actions

### POST /api/permits/submissions/{id}/submit
Submit a DRAFT submission.

**Access**: Owner only

**Validations**:
- Status must be DRAFT
- All required documents must be uploaded

**Response**: Updated submission with status SUBMITTED

---

### POST /api/permits/submissions/{id}/verify
Verify a SUBMITTED submission.

**Access**: VERIFIKATOR, ADMIN, SUPERADMIN

**Request Body**:
```json
{
  "notes": "Dokumen telah diverifikasi"
}
```

**Validations**:
- Status must be SUBMITTED
- All documents must be verified
- User must be from same dinas

**Response**: Updated submission with status VERIFIED

---

### POST /api/permits/submissions/{id}/request-revision
Request revision from user.

**Access**: VERIFIKATOR, ADMIN, SUPERADMIN

**Request Body**:
```json
{
  "notes": "Dokumen KTP tidak jelas, mohon upload ulang"
}
```

**Validations**:
- Status must be SUBMITTED or VERIFIED
- User must be from same dinas

**Response**: Updated submission with status REVISION

---

### POST /api/permits/submissions/{id}/approve
Approve a VERIFIED submission.

**Access**: ADMIN, SUPERADMIN

**Request Body**:
```json
{
  "notes": "Pengajuan disetujui",
  "expired_at": "2027-02-18"
}
```

**Validations**:
- Status must be VERIFIED
- User must be from same dinas

**Response**: Updated submission with status APPROVED

---

### POST /api/permits/submissions/{id}/reject
Reject a submission.

**Access**: ADMIN, SUPERADMIN

**Request Body**:
```json
{
  "notes": "Lokasi bangunan tidak sesuai dengan peraturan zonasi"
}
```

**Validations**:
- Status must be SUBMITTED or VERIFIED
- User must be from same dinas

**Response**: Updated submission with status REJECTED

---

### POST /api/permits/submissions/{id}/cancel
Cancel a submission.

**Access**: Owner only

**Request Body**:
```json
{
  "notes": "Membatalkan pengajuan"
}
```

**Validations**:
- Status must be DRAFT, SUBMITTED, or REVISION

**Response**: Updated submission with status CANCELLED

---

## Status Flow

```
DRAFT
  ↓ (submit)
SUBMITTED
  ↓ (verify) or (request-revision) or (reject)
VERIFIED or REVISION or REJECTED
  ↓ (approve) or (reject)
APPROVED or REJECTED
  ↓ (generate PDF - future)
COMPLETED
```

**User can cancel**: DRAFT, SUBMITTED, REVISION

---

## Error Responses

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
  "message": "Unauthorized"
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "field_name": ["Error message"]
  }
}
```

### 404 Not Found
```json
{
  "message": "Resource not found"
}
```

---

## Testing with Postman

Import the collection from `postman-collection.json` and set:

1. **Environment Variables**:
   - `base_url`: http://localhost:8000/api
   - `token`: Your auth token

2. **Test Flow**:
   1. Login as USER
   2. Get templates
   3. Create submission (DRAFT)
   4. Upload documents
   5. Submit submission
   6. Login as VERIFIKATOR
   7. Verify documents
   8. Verify submission
   9. Login as ADMIN
   10. Approve submission

---

## Rate Limiting

All API endpoints are rate-limited to:
- 60 requests per minute for authenticated users
- 10 requests per minute for unauthenticated users
