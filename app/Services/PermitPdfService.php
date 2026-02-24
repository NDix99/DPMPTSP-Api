<?php

namespace App\Services;

use App\Helpers\PermitHelper;
use App\Models\PermitSubmission;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PermitPdfService
{
    /**
     * Generate PDF for a permit submission.
     *
     * @param PermitSubmission $submission
     * @return array ['success' => bool, 'path' => string|null, 'message' => string]
     */
    public function generatePdf(PermitSubmission $submission): array
    {
        try {
            // Check if submission is approved
            if ($submission->status !== 'APPROVED') {
                return [
                    'success' => false,
                    'path' => null,
                    'message' => 'PDF hanya dapat digenerate untuk pengajuan yang sudah disetujui'
                ];
            }

            // Load relationships
            $submission->load(['template', 'user', 'dinas', 'approver', 'documents']);

            // Decode form_data and field_mapping if they're JSON strings
            $formDataArray = is_array($submission->form_data) 
                ? $submission->form_data 
                : json_decode($submission->form_data, true);

            $fieldMappingArray = is_array($submission->template->field_mapping)
                ? $submission->template->field_mapping
                : json_decode($submission->template->field_mapping, true);

            // Map form data to template variables
            $mappedData = PermitHelper::mapFormData(
                $formDataArray ?? [],
                $fieldMappingArray ?? []
            );

            // Prepare data for template
            $templateData = [
                'submission' => $submission,
                'template' => $submission->template,
                'user' => $submission->user,
                'dinas' => $submission->dinas,
                'approver' => $submission->approver,
                'form_data' => $mappedData,
                'generated_at' => now(),
            ];

            // Merge form_data directly into template data for easier access
            // This allows templates to use both $variable and $form_data['variable']
            $templateData = array_merge($templateData, $formDataArray ?? []);

            // Generate PDF
            $pdf = Pdf::loadView(
                $submission->template->blade_template_name,
                $templateData
            );

            // Set paper size and orientation
            $pdf->setPaper('a4', 'portrait');
            
            // Set options for better image quality
            $pdf->setOption('dpi', 150);
            $pdf->setOption('isPhpEnabled', true);
            $pdf->setOption('isRemoteEnabled', false);

            // Generate filename
            $filename = $this->generateFilename($submission);
            $path = "permits/pdfs/{$filename}";

            // Save to storage
            Storage::disk('public')->put($path, $pdf->output());

            // Update submission
            $submission->update([
                'pdf_path' => $path,
                'pdf_filename' => $filename,
                'status' => 'COMPLETED',
                'completed_at' => now(),
            ]);

            return [
                'success' => true,
                'path' => $path,
                'message' => 'PDF berhasil digenerate'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'path' => null,
                'message' => 'Gagal generate PDF: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generate filename for PDF.
     *
     * @param PermitSubmission $submission
     * @return string
     */
    protected function generateFilename(PermitSubmission $submission): string
    {
        $submissionNumber = str_replace('/', '-', $submission->submission_number);
        $timestamp = now()->format('YmdHis');
        
        return "{$submissionNumber}_{$timestamp}.pdf";
    }

    /**
     * Download PDF.
     *
     * @param PermitSubmission $submission
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse|array
     */
    public function downloadPdf(PermitSubmission $submission)
    {
        if (!$submission->pdf_path) {
            return [
                'success' => false,
                'message' => 'PDF belum digenerate'
            ];
        }

        if (!Storage::disk('public')->exists($submission->pdf_path)) {
            return [
                'success' => false,
                'message' => 'File PDF tidak ditemukan'
            ];
        }

        return Storage::disk('public')->download(
            $submission->pdf_path,
            $submission->pdf_filename
        );
    }

    /**
     * Preview PDF in browser.
     *
     * @param PermitSubmission $submission
     * @return \Illuminate\Http\Response|array
     */
    public function previewPdf(PermitSubmission $submission)
    {
        try {
            // Load relationships
            $submission->load(['template', 'user', 'dinas', 'approver', 'documents']);

            // Decode form_data and field_mapping if they're JSON strings
            $formDataArray = is_array($submission->form_data) 
                ? $submission->form_data 
                : json_decode($submission->form_data, true);

            $fieldMappingArray = is_array($submission->template->field_mapping)
                ? $submission->template->field_mapping
                : json_decode($submission->template->field_mapping, true);

            // Map form data
            $mappedData = PermitHelper::mapFormData(
                $formDataArray ?? [],
                $fieldMappingArray ?? []
            );

            // Prepare data
            $templateData = [
                'submission' => $submission,
                'template' => $submission->template,
                'user' => $submission->user,
                'dinas' => $submission->dinas,
                'approver' => $submission->approver,
                'form_data' => $mappedData,
                'generated_at' => now(),
            ];

            // Merge form_data directly into template data for easier access
            $templateData = array_merge($templateData, $formDataArray ?? []);

            // Generate PDF
            $pdf = Pdf::loadView(
                $submission->template->blade_template_name,
                $templateData
            );

            $pdf->setPaper('a4', 'portrait');
            
            // Set options for better image quality
            $pdf->setOption('dpi', 150);
            $pdf->setOption('isPhpEnabled', true);
            $pdf->setOption('isRemoteEnabled', false);

            // Stream to browser
            return $pdf->stream($this->generateFilename($submission));

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Gagal preview PDF: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Regenerate PDF (if needed).
     *
     * @param PermitSubmission $submission
     * @return array
     */
    public function regeneratePdf(PermitSubmission $submission): array
    {
        // Delete old PDF if exists
        if ($submission->pdf_path && Storage::disk('public')->exists($submission->pdf_path)) {
            Storage::disk('public')->delete($submission->pdf_path);
        }

        // Generate new PDF
        return $this->generatePdf($submission);
    }
}
