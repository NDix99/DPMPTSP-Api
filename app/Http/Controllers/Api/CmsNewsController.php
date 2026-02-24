<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CmsNews;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CmsNewsController extends Controller
{
    public function index(Request $request)
    {
        $query = CmsNews::where('is_active', true);

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        // Search by title or summary
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('summary', 'like', "%{$searchTerm}%");
            });
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $news = $query->orderBy('published_at', 'desc')->paginate($perPage);
        
        return response()->json($news);
    }

    public function show($slug)
    {
        $news = CmsNews::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        
        $news->increment('views');
        
        return response()->json($news);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:cms_news_categories,id',
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|string',
            'author' => 'nullable|string',
            'published_at' => 'nullable|date',
            'is_published' => 'boolean'
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        
        $news = CmsNews::create($validated);
        
        return response()->json($news, 201);
    }

    public function update(Request $request, $id)
    {
        $news = CmsNews::findOrFail($id);
        
        $validated = $request->validate([
            'category_id' => 'exists:cms_news_categories,id',
            'title' => 'string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'string',
            'featured_image' => 'nullable|string',
            'author' => 'nullable|string',
            'published_at' => 'nullable|date',
            'is_published' => 'boolean'
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        
        $news->update($validated);
        
        return response()->json($news);
    }

    public function destroy($id)
    {
        $news = CmsNews::findOrFail($id);
        $news->delete();
        
        return response()->json(['message' => 'News deleted successfully']);
    }
}
