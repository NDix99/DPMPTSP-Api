<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CmsServiceCategory;
use App\Models\CmsServiceDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsServiceController extends Controller
{
    public function categories()
    {
        $categories = CmsServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
        
        return response()->json($categories);
    }

    public function categoryDetails($slug)
    {
        $category = CmsServiceCategory::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        
        // Get services from permit_templates based on category
        $services = \App\Models\PermitTemplate::where('category', $category->name)
            ->where('is_active', true)
            ->orderBy(\DB::raw('`order`'))
            ->get()
            ->map(function ($template) {
                return [
                    'id' => $template->id,
                    'name' => $template->name,
                    'slug' => \Illuminate\Support\Str::slug($template->name),
                    'description' => $template->description,
                    'processing_time' => $template->estimated_days . ' Hari Kerja',
                    'difficulty' => $this->calculateDifficulty($template),
                    'requirements' => $this->formatRequirements($template->required_documents),
                    'form_url' => '/dashboard/perizinan/ajukan/' . $template->code,
                    'status' => 'Aktif',
                    'fee' => $template->fee,
                    'code' => $template->code,
                ];
            });
        
        return response()->json([
            'category' => $category,
            'services' => $services
        ]);
    }

    private function calculateDifficulty($template)
    {
        $days = $template->estimated_days;
        $docCount = is_array($template->required_documents) ? count($template->required_documents) : 0;
        
        if ($days <= 3 && $docCount <= 3) {
            return 'Mudah';
        } elseif ($days <= 7 && $docCount <= 5) {
            return 'Sedang';
        } else {
            return 'Sulit';
        }
    }

    private function formatRequirements($documents)
    {
        if (!is_array($documents) || empty($documents)) {
            return null;
        }
        
        return implode(', ', $documents);
    }

    public function serviceDetail($slug)
    {
        $service = CmsServiceDetail::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        
        return response()->json($service);
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        
        $category = CmsServiceCategory::create($validated);
        
        return response()->json($category, 201);
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:cms_service_categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|array',
            'process' => 'nullable|array',
            'duration' => 'nullable|string',
            'cost' => 'nullable|string',
            'contact_person' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        
        $service = CmsServiceDetail::create($validated);
        
        return response()->json($service, 201);
    }

    public function updateCategory(Request $request, $id)
    {
        $category = CmsServiceCategory::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }
        
        $category->update($validated);
        
        return response()->json($category);
    }

    public function updateService(Request $request, $id)
    {
        $service = CmsServiceDetail::findOrFail($id);
        
        $validated = $request->validate([
            'category_id' => 'exists:cms_service_categories,id',
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'requirements' => 'nullable|array',
            'process' => 'nullable|array',
            'duration' => 'nullable|string',
            'cost' => 'nullable|string',
            'contact_person' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        
        $service->update($validated);
        
        return response()->json($service);
    }
}
