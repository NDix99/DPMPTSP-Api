<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePermitTemplateRequest;
use App\Http\Requests\UpdatePermitTemplateRequest;
use App\Http\Resources\PermitTemplateResource;
use App\Models\PermitTemplate;
use Illuminate\Http\Request;

class PermitTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PermitTemplate::with('dinas');

        // Filter by dinas
        if ($request->has('dinas_id')) {
            $query->byDinas($request->dinas_id);
        }

        // Filter by category
        if ($request->has('category')) {
            $query->category($request->category);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Count submissions if requested
        if ($request->boolean('with_count')) {
            $query->withCount('submissions');
        }

        $templates = $query->ordered()->paginate($request->per_page ?? 15);

        return PermitTemplateResource::collection($templates);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePermitTemplateRequest $request)
    {
        $template = PermitTemplate::create($request->validated());

        return new PermitTemplateResource($template->load('dinas'));
    }

    /**
     * Display the specified resource.
     */
    public function show(PermitTemplate $permitTemplate)
    {
        return new PermitTemplateResource(
            $permitTemplate->load('dinas')->loadCount('submissions')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePermitTemplateRequest $request, PermitTemplate $permitTemplate)
    {
        $permitTemplate->update($request->validated());

        return new PermitTemplateResource($permitTemplate->load('dinas'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PermitTemplate $permitTemplate)
    {
        // Check if template has submissions
        if ($permitTemplate->submissions()->count() > 0) {
            return response()->json([
                'message' => 'Template tidak dapat dihapus karena sudah memiliki pengajuan'
            ], 422);
        }

        $permitTemplate->delete();

        return response()->json([
            'message' => 'Template berhasil dihapus'
        ]);
    }

    /**
     * Get active forms for user (dynamic forms)
     */
    public function userForms(Request $request)
    {
        $query = PermitTemplate::with('dinas')
            ->where('is_active', true);

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('dinas', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by dinas
        if ($request->has('dinas_id')) {
            $query->byDinas($request->dinas_id);
        }

        $forms = $query->ordered()->get();

        return response()->json([
            'success' => true,
            'data' => $forms->map(function ($form) {
                return [
                    'id' => $form->id,
                    'name' => $form->name,
                    'description' => $form->description,
                    'dinasCode' => $form->dinas->code ?? null,
                    'permitTypeCode' => $form->code,
                    'hasTemplateDownload' => !empty($form->pdf_template_path),
                    'formSchema' => json_decode($form->form_fields, true),
                    'dinas' => $form->dinas ? [
                        'name' => $form->dinas->name,
                        'code' => $form->dinas->code,
                        'description' => $form->dinas->description,
                    ] : null,
                ];
            }),
        ]);
    }

    /**
     * Get form detail for user
     */
    public function userFormDetail(Request $request, PermitTemplate $permitTemplate)
    {
        if (!$permitTemplate->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Form tidak aktif'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $permitTemplate->id,
                'name' => $permitTemplate->name,
                'description' => $permitTemplate->description,
                'dinasCode' => $permitTemplate->dinas->code ?? null,
                'permitTypeCode' => $permitTemplate->code,
                'hasTemplateDownload' => !empty($permitTemplate->pdf_template_path),
                'formSchema' => json_decode($permitTemplate->form_fields, true),
                'requiredDocuments' => json_decode($permitTemplate->required_documents, true),
                'dinas' => $permitTemplate->dinas ? [
                    'name' => $permitTemplate->dinas->name,
                    'code' => $permitTemplate->dinas->code,
                    'description' => $permitTemplate->dinas->description,
                ] : null,
            ],
        ]);
    }

    /**
     * Get downloadable templates for a form
     */
    public function formTemplates(Request $request, PermitTemplate $permitTemplate)
    {
        if (!$permitTemplate->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Form tidak aktif'
            ], 404);
        }

        // Return template documents if available
        $templates = [];
        
        if ($permitTemplate->pdf_template_path) {
            $templates[] = [
                'id' => 1,
                'name' => 'Template ' . $permitTemplate->name,
                'description' => 'Template dokumen untuk ' . $permitTemplate->name,
                'fileUrl' => $permitTemplate->pdf_template_path,
                'fileType' => 'application/pdf',
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $templates,
        ]);
    }
}
