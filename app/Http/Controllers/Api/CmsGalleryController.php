<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CmsGallery;
use Illuminate\Http\Request;

class CmsGalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = CmsGallery::where('is_active', true);
        
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }
        
        $galleries = $query->orderBy('sort_order')->get();
        
        return response()->json($galleries);
    }

    public function categories()
    {
        $categories = CmsGallery::where('is_active', true)
            ->select('category')
            ->distinct()
            ->pluck('category');
        
        return response()->json($categories);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|string',
            'category' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);
        
        $gallery = CmsGallery::create($validated);
        
        return response()->json($gallery, 201);
    }

    public function update(Request $request, $id)
    {
        $gallery = CmsGallery::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'string|max:255',
            'description' => 'nullable|string',
            'image' => 'string',
            'category' => 'nullable|string',
            'is_active' => 'boolean',
            'order' => 'integer'
        ]);
        
        $gallery->update($validated);
        
        return response()->json($gallery);
    }

    public function destroy($id)
    {
        $gallery = CmsGallery::findOrFail($id);
        $gallery->delete();
        
        return response()->json(['message' => 'Gallery deleted successfully']);
    }
}
