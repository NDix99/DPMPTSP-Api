<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermitTemplate;
use App\Models\PermitSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;

class PermitTemplateController extends Controller
{
    /**
     * Display a listing of permit templates
     */
    public function index()
    {
        $templates = PermitTemplate::with('dinas')
            ->orderBy(\DB::raw('`order`'))
            ->get();

        return response()->json([
            'success' => true,
            'data' => $templates
        ]);
    }

    /**
     * Display the specified permit template
     */
    public function show($id)
    {
        $template = PermitTemplate::with('dinas')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $template
        ]);
    }

    /**
     * Update the specified permit template
     */
    public function update(Request $request, $id)
    {
        $template = PermitTemplate::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'category' => 'sometimes|string|max:100',
            'blade_template_name' => 'sometimes|string|max:255',
            'form_fields' => 'sometimes|json',
            'required_documents' => 'sometimes|json',
            'estimated_days' => 'sometimes|integer|min:1',
            'fee' => 'sometimes|numeric|min:0',
            'is_active' => 'sometimes|boolean',
            'order' => 'sometimes|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $template->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Template updated successfully',
            'data' => $template
        ]);
    }

    /**
     * Get form fields for a template
     */
    public function getFormFields($id)
    {
        $template = PermitTemplate::findOrFail($id);
        $formFields = json_decode($template->form_fields, true);

        return response()->json([
            'success' => true,
            'data' => [
                'template_id' => $template->id,
                'template_code' => $template->code,
                'template_name' => $template->name,
                'form_fields' => $formFields
            ]
        ]);
    }

    /**
     * Update form fields for a template
     */
    public function updateFormFields(Request $request, $id)
    {
        $template = PermitTemplate::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'form_fields' => 'required|array',
            'form_fields.title' => 'required|string',
            'form_fields.variables' => 'required|array',
            'form_fields.sections' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $template->form_fields = json_encode($request->form_fields);
        $template->save();

        return response()->json([
            'success' => true,
            'message' => 'Form fields updated successfully',
            'data' => $template
        ]);
    }

    /**
     * Validate form fields structure
     */
    public function validateFormFields(Request $request, $id)
    {
        $template = PermitTemplate::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'form_fields' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $formFields = $request->form_fields;
        $errors = [];
        $warnings = [];

        // Validate structure
        if (!isset($formFields['variables']) || !is_array($formFields['variables'])) {
            $errors[] = 'Missing or invalid "variables" field';
        }

        if (!isset($formFields['sections']) || !is_array($formFields['sections'])) {
            $errors[] = 'Missing or invalid "sections" field';
        }

        // Check for required variables in template
        $bladeTemplate = $template->blade_template_name;
        if ($bladeTemplate) {
            $templatePath = resource_path("views/" . str_replace('.', '/', $bladeTemplate) . ".blade.php");
            if (file_exists($templatePath)) {
                $templateContent = file_get_contents($templatePath);
                
                // Extract variables from template
                preg_match_all('/\{\{\s*\$data\[\'([^\']+)\'\]\s*\}\}/', $templateContent, $matches);
                $templateVars = array_unique($matches[1]);
                
                $definedVars = array_keys($formFields['variables'] ?? []);
                $missingVars = array_diff($templateVars, $definedVars);
                
                if (!empty($missingVars)) {
                    $warnings[] = 'Variables used in template but not defined in form: ' . implode(', ', $missingVars);
                }
            }
        }

        return response()->json([
            'success' => count($errors) === 0,
            'message' => count($errors) === 0 ? 'Validation passed' : 'Validation failed',
            'errors' => $errors,
            'warnings' => $warnings
        ]);
    }

    /**
     * Preview template with sample data
     */
    public function preview(Request $request, $id)
    {
        $template = PermitTemplate::findOrFail($id);

        // Get sample data from request or use defaults
        $sampleData = $request->input('sample_data', $this->getDefaultSampleData($template->code));

        try {
            $bladeTemplate = $template->blade_template_name;
            
            if (!$bladeTemplate) {
                return response()->json([
                    'success' => false,
                    'message' => 'Template blade name not configured'
                ], 400);
            }

            // Render the blade template
            $html = view($bladeTemplate, ['data' => $sampleData])->render();

            return response()->json([
                'success' => true,
                'data' => [
                    'html' => $html,
                    'sample_data' => $sampleData
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error rendering template: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Test PDF generation with sample data
     */
    public function testPdf(Request $request, $id)
    {
        $template = PermitTemplate::findOrFail($id);

        // Get sample data from request or use defaults
        $sampleData = $request->input('sample_data', $this->getDefaultSampleData($template->code));

        try {
            $bladeTemplate = $template->blade_template_name;
            
            if (!$bladeTemplate) {
                return response()->json([
                    'success' => false,
                    'message' => 'Template blade name not configured'
                ], 400);
            }

            // Generate PDF
            $pdf = Pdf::loadView($bladeTemplate, ['data' => $sampleData]);
            $pdf->setPaper('A4', 'portrait');

            $filename = 'TEST-' . $template->code . '-' . date('YmdHis') . '.pdf';

            return $pdf->download($filename);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Re-run seeder for a specific template
     */
    public function reseed($id)
    {
        $template = PermitTemplate::findOrFail($id);

        try {
            $seederClass = null;

            // Map template code to seeder class
            switch ($template->code) {
                case 'PKKPR-BERUSAHA':
                    $seederClass = 'PKKPRBerusahaSeeder';
                    break;
                case 'PKKPR-NONBERUSAHA':
                    $seederClass = 'PKKPRNonBerusahaSeeder';
                    break;
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'No seeder found for this template'
                    ], 400);
            }

            // Run the seeder
            Artisan::call('db:seed', [
                '--class' => $seederClass,
                '--force' => true
            ]);

            // Reload template
            $template->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Template reseeded successfully',
                'data' => $template
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error reseeding template: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get statistics for a template
     */
    public function statistics($id)
    {
        $template = PermitTemplate::findOrFail($id);

        $stats = [
            'total_submissions' => PermitSubmission::where('permit_template_id', $id)->count(),
            'draft' => PermitSubmission::where('permit_template_id', $id)->where('status', 'DRAFT')->count(),
            'submitted' => PermitSubmission::where('permit_template_id', $id)->where('status', 'SUBMITTED')->count(),
            'verified' => PermitSubmission::where('permit_template_id', $id)->where('status', 'VERIFIED')->count(),
            'approved' => PermitSubmission::where('permit_template_id', $id)->where('status', 'APPROVED')->count(),
            'completed' => PermitSubmission::where('permit_template_id', $id)->where('status', 'COMPLETED')->count(),
            'rejected' => PermitSubmission::where('permit_template_id', $id)->where('status', 'REJECTED')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get default sample data based on template code
     */
    private function getDefaultSampleData($templateCode)
    {
        if ($templateCode === 'PKKPR-BERUSAHA') {
            return [
                'nomor_surat' => '503/001/PKKPR-B/2024',
                'tanggal_terbit' => date('d F Y'),
                'nama_pelaku_usaha' => 'PT. CONTOH USAHA MAKMUR',
                'nomor_npwp' => '01.234.567.8-901.000',
                'alamat_usaha_lengkap' => 'Jl. Raya Madiun No. 123, Kelurahan Contoh, Kecamatan Manguharjo',
                'nomor_telepon' => '0351-123456',
                'email' => 'contoh@email.com',
                'status_penanaman_modal' => 'PMDN',
                'kode_klasifikasi' => '47111',
                'judul_kbli' => 'Perdagangan Eceran Berbagai Macam Barang',
                'skala_usaha' => 'KECIL',
                'alamat_detail' => 'Jl. Industri No. 45',
                'alamat_kelurahan' => 'Kelurahan Industri',
                'alamat_kecamatan' => 'Kecamatan Manguharjo',
                'alamat_kabupaten' => 'Madiun',
                'alamat_provinsi' => 'Jawa Timur',
                'koordinat_geografis' => '-7.6298, 111.5239',
                'koordinat_batas' => [
                    ['x' => '-7.6298', 'y' => '111.5239'],
                    ['x' => '-7.6299', 'y' => '111.5241'],
                    ['x' => '-7.6301', 'y' => '111.5242'],
                    ['x' => '-7.6300', 'y' => '111.5240']
                ],
                'luas_tanah' => '500',
                'rencana_teknis' => 'Bangunan Toko 2 Lantai',
                'luas_tanah_disetujui' => '500',
                'jenis_peruntukan' => 'Perdagangan dan Jasa',
                'kode_klasifikasi_disetujui' => '47111',
                'judul_kbli_disetujui' => 'Perdagangan Eceran Berbagai Macam Barang',
                'koefisien_dasar_bangunan' => '60',
                'koefisien_lantai_bangunan' => '120',
            ];
        } elseif ($templateCode === 'PKKPR-NONBERUSAHA') {
            return [
                'nomor_surat' => '503/001/PKKPR-NB/2024',
                'tanggal_terbit' => date('d F Y'),
                'nama_pemohon' => 'BUDI SANTOSO',
                'nomor_npwp' => '01.234.567.8-901.000',
                'alamat_pemohon_lengkap' => 'Jl. Mawar No. 10, Kelurahan Contoh, Kecamatan Manguharjo',
                'nomor_telepon' => '0351-123456',
                'email' => 'budi@email.com',
                'jenis_kegiatan' => 'Rumah Tinggal',
                'jenis_bangunan' => 'Rumah Tinggal',
                'alamat_detail' => 'Jl. Melati No. 25',
                'alamat_kelurahan' => 'Kelurahan Perumahan',
                'alamat_kecamatan' => 'Kecamatan Manguharjo',
                'alamat_kabupaten' => 'Madiun',
                'alamat_provinsi' => 'Jawa Timur',
                'koordinat_geografis' => '-7.6298, 111.5239',
                'luas_tanah' => '200',
                'rencana_teknis' => 'Rumah Tinggal 1 Lantai',
                'luas_tanah_disetujui' => '200',
                'jenis_peruntukan' => 'Perumahan',
                'koefisien_dasar_bangunan' => '60',
                'koefisien_lantai_bangunan' => '120',
            ];
        }

        return [];
    }
}
