# Permit System - Models Documentation

## Models Overview

### 1. PermitTemplate
Model untuk template perizinan yang tersedia per dinas.

**Relationships:**
- `belongsTo` Dinas
- `hasMany` PermitSubmission

**Scopes:**
- `active()` - Filter template yang aktif
- `category($category)` - Filter by category
- `byDinas($dinasId)` - Filter by dinas
- `ordered()` - Sort by order dan name

**Usage:**
```php
// Get active templates for a dinas
$templates = PermitTemplate::active()
    ->byDinas($dinasId)
    ->ordered()
    ->get();

// Get template with submissions count
$template = PermitTemplate::withCount('submissions')->find($id);
```

### 2. PermitSubmission
Model untuk pengajuan izin dari user.

**Relationships:**
- `belongsTo` PermitTemplate
- `belongsTo` User (applicant)
- `belongsTo` Dinas
- `belongsTo` User as verifier
- `belongsTo` User as approver
- `hasMany` PermitDocument
- `hasMany` PermitHistory

**Scopes:**
- `status($status)` - Filter by status
- `byUser($userId)` - Filter by user
- `byDinas($dinasId)` - Filter by dinas
- `recent()` - Order by created_at desc

**Helper Methods:**
- `isEditable()` - Check if can be edited
- `canBeSubmitted()` - Check if can be submitted
- `canBeVerified()` - Check if can be verified
- `canBeApproved()` - Check if can be approved
- `isCompleted()` - Check if completed
- `hasAllRequiredDocuments()` - Check document completeness
- `allDocumentsVerified()` - Check if all docs verified

**Usage:**
```php
// Get user's submissions
$submissions = PermitSubmission::byUser($userId)
    ->with(['template', 'dinas', 'documents'])
    ->recent()
    ->get();

// Check if submission can be verified
if ($submission->canBeVerified() && $submission->allDocumentsVerified()) {
    // Proceed with verification
}
```

### 3. PermitDocument
Model untuk dokumen pendukung pengajuan.

**Relationships:**
- `belongsTo` PermitSubmission
- `belongsTo` User as verifier

**Scopes:**
- `verified()` - Filter verified documents
- `pending()` - Filter pending documents
- `rejected()` - Filter rejected documents

**Accessors:**
- `file_url` - Get full URL to file
- `file_size_human` - Get human readable file size

**Helper Methods:**
- `isVerified()` - Check if verified
- `isPending()` - Check if pending
- `isRejected()` - Check if rejected

**Usage:**
```php
// Get pending documents for verification
$documents = PermitDocument::pending()
    ->with(['submission', 'submission.user'])
    ->get();

// Get file URL
$url = $document->file_url;
$size = $document->file_size_human; // "2.5 MB"
```

### 4. PermitHistory
Model untuk audit trail pengajuan.

**Relationships:**
- `belongsTo` PermitSubmission
- `belongsTo` User

**Scopes:**
- `action($action)` - Filter by action
- `recent()` - Order by created_at desc

**Static Methods:**
- `log()` - Create history record

**Usage:**
```php
// Log an action
PermitHistory::log(
    submissionId: $submission->id,
    userId: auth()->id(),
    action: 'SUBMITTED',
    statusFrom: 'DRAFT',
    statusTo: 'SUBMITTED',
    notes: 'Pengajuan telah disubmit',
    metadata: ['ip' => request()->ip()]
);

// Get submission history
$history = PermitHistory::where('submission_id', $id)
    ->with('user')
    ->recent()
    ->get();
```

## PermitHelper Class

Utility class untuk operasi umum sistem perizinan.

**Methods:**

### generateSubmissionNumber($templateCode)
Generate nomor pengajuan unik.
```php
$number = PermitHelper::generateSubmissionNumber('IMB');
// Output: IMB/2026/02/0001
```

### mapFormData($formData, $fieldMapping)
Map form data ke template variables.
```php
$mapped = PermitHelper::mapFormData(
    ['nama_pemohon' => 'John Doe'],
    ['nama_pemohon' => 'applicant_name']
);
// Output: ['applicant_name' => 'John Doe']
```

### getStatusColor($status)
Get status color for UI.
```php
$color = PermitHelper::getStatusColor('APPROVED');
// Output: 'green'
```

### getStatusLabel($status)
Get status label in Indonesian.
```php
$label = PermitHelper::getStatusLabel('SUBMITTED');
// Output: 'Diajukan'
```

### getActionLabel($action)
Get action label in Indonesian.
```php
$label = PermitHelper::getActionLabel('VERIFIED');
// Output: 'Memverifikasi dokumen'
```

### validateFileUpload($file, $maxSize, $allowedTypes)
Validate uploaded file.
```php
$result = PermitHelper::validateFileUpload($file, 5, ['pdf', 'jpg']);
// Output: ['valid' => true, 'message' => 'File valid']
```

## Model Updates

### User Model
Added relationships:
- `permitSubmissions()` - Submissions created by user
- `verifiedSubmissions()` - Submissions verified by user
- `approvedSubmissions()` - Submissions approved by user
- `permitHistories()` - History records created by user

### Dinas Model
Added relationships:
- `permitTemplates()` - Templates owned by dinas
- `permitSubmissions()` - Submissions for dinas

## Best Practices

1. **Always use transactions** for operations that modify multiple tables
2. **Log all actions** using PermitHistory::log()
3. **Check permissions** before allowing status changes
4. **Validate documents** before changing submission status
5. **Use scopes** for consistent querying
6. **Eager load relationships** to avoid N+1 queries

## Example: Complete Submission Flow

```php
use Illuminate\Support\Facades\DB;
use App\Models\PermitSubmission;
use App\Models\PermitHistory;
use App\Helpers\PermitHelper;

// 1. Create submission
DB::transaction(function () use ($request, $template) {
    $submission = PermitSubmission::create([
        'submission_number' => PermitHelper::generateSubmissionNumber($template->code),
        'template_id' => $template->id,
        'user_id' => auth()->id(),
        'dinas_id' => $template->dinas_id,
        'form_data' => $request->form_data,
        'status' => 'DRAFT',
    ]);

    PermitHistory::log(
        $submission->id,
        auth()->id(),
        'CREATED',
        null,
        'DRAFT',
        'Pengajuan dibuat'
    );

    return $submission;
});

// 2. Submit submission
DB::transaction(function () use ($submission) {
    $submission->update([
        'status' => 'SUBMITTED',
        'submitted_at' => now(),
    ]);

    PermitHistory::log(
        $submission->id,
        auth()->id(),
        'SUBMITTED',
        'DRAFT',
        'SUBMITTED',
        'Pengajuan disubmit untuk verifikasi'
    );
});

// 3. Verify submission
DB::transaction(function () use ($submission) {
    $submission->update([
        'status' => 'VERIFIED',
        'verified_by' => auth()->id(),
        'verified_at' => now(),
    ]);

    PermitHistory::log(
        $submission->id,
        auth()->id(),
        'VERIFIED',
        'SUBMITTED',
        'VERIFIED',
        'Dokumen telah diverifikasi'
    );
});
```
