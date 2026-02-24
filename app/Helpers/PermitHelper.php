<?php

namespace App\Helpers;

use App\Models\PermitSubmission;
use Carbon\Carbon;

class PermitHelper
{
    /**
     * Generate unique submission number.
     * Format: {TEMPLATE_CODE}/{YEAR}/{MONTH}/{SEQUENCE}
     * Example: IMB/2026/02/0001
     *
     * @param string $templateCode
     * @return string
     */
    public static function generateSubmissionNumber(string $templateCode): string
    {
        $year = Carbon::now()->format('Y');
        $month = Carbon::now()->format('m');
        
        // Get last submission number for this month
        $prefix = "{$templateCode}/{$year}/{$month}/";
        $lastSubmission = PermitSubmission::where('submission_number', 'like', $prefix . '%')
            ->orderBy('submission_number', 'desc')
            ->first();
        
        if ($lastSubmission) {
            // Extract sequence number and increment
            $lastNumber = (int) substr($lastSubmission->submission_number, -4);
            $sequence = $lastNumber + 1;
        } else {
            $sequence = 1;
        }
        
        return $prefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Map form data to template variables based on field mapping.
     *
     * @param array $formData
     * @param array $fieldMapping
     * @return array
     */
    public static function mapFormData(array $formData, array $fieldMapping): array
    {
        $mappedData = [];
        
        foreach ($fieldMapping as $formField => $templateVar) {
            $mappedData[$templateVar] = $formData[$formField] ?? null;
        }
        
        return $mappedData;
    }

    /**
     * Get status badge color for frontend.
     *
     * @param string $status
     * @return string
     */
    public static function getStatusColor(string $status): string
    {
        return match ($status) {
            'DRAFT' => 'gray',
            'SUBMITTED' => 'blue',
            'VERIFIED' => 'cyan',
            'REVISION' => 'yellow',
            'APPROVED' => 'green',
            'REJECTED' => 'red',
            'COMPLETED' => 'emerald',
            'CANCELLED' => 'gray',
            default => 'gray',
        };
    }

    /**
     * Get status label in Indonesian.
     *
     * @param string $status
     * @return string
     */
    public static function getStatusLabel(string $status): string
    {
        return match ($status) {
            'DRAFT' => 'Draft',
            'SUBMITTED' => 'Diajukan',
            'VERIFIED' => 'Terverifikasi',
            'REVISION' => 'Perlu Revisi',
            'APPROVED' => 'Disetujui',
            'REJECTED' => 'Ditolak',
            'COMPLETED' => 'Selesai',
            'CANCELLED' => 'Dibatalkan',
            default => $status,
        };
    }

    /**
     * Get action label in Indonesian.
     *
     * @param string $action
     * @return string
     */
    public static function getActionLabel(string $action): string
    {
        return match ($action) {
            'CREATED' => 'Membuat pengajuan',
            'SUBMITTED' => 'Mengajukan permohonan',
            'VERIFIED' => 'Memverifikasi dokumen',
            'APPROVED' => 'Menyetujui permohonan',
            'REJECTED' => 'Menolak permohonan',
            'REVISION_REQUESTED' => 'Meminta revisi',
            'REVISED' => 'Merevisi pengajuan',
            'COMPLETED' => 'Menyelesaikan permohonan',
            'CANCELLED' => 'Membatalkan permohonan',
            'DOCUMENT_UPLOADED' => 'Mengunggah dokumen',
            'DOCUMENT_VERIFIED' => 'Memverifikasi dokumen',
            'DOCUMENT_REJECTED' => 'Menolak dokumen',
            'DOCUMENT_DELETED' => 'Menghapus dokumen',
            'PDF_GENERATED' => 'Generate PDF surat',
            'PDF_REGENERATED' => 'Regenerate PDF surat',
            default => $action,
        };
    }

    /**
     * Validate file upload.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param int $maxSize in MB
     * @param array $allowedTypes
     * @return array ['valid' => bool, 'message' => string]
     */
    public static function validateFileUpload($file, int $maxSize = 5, array $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png']): array
    {
        // Check file size
        $fileSizeInMB = $file->getSize() / 1024 / 1024;
        if ($fileSizeInMB > $maxSize) {
            return [
                'valid' => false,
                'message' => "Ukuran file maksimal {$maxSize}MB"
            ];
        }

        // Check file type
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowedTypes)) {
            return [
                'valid' => false,
                'message' => 'Tipe file tidak diizinkan. Hanya: ' . implode(', ', $allowedTypes)
            ];
        }

        return [
            'valid' => true,
            'message' => 'File valid'
        ];
    }
}
