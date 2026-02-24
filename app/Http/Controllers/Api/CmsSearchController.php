<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CmsNews;
use App\Models\CmsServiceDetail;
use Illuminate\Http\Request;

class CmsSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        if (!$query) {
            return response()->json([
                'news' => [],
                'services' => []
            ]);
        }
        
        $news = CmsNews::where('is_published', true)
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%");
            })
            ->orderBy('published_at', 'desc')
            ->limit(10)
            ->get(['id', 'title', 'slug', 'excerpt', 'published_at']);
        
        $services = CmsServiceDetail::where('is_active', true)
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->orderBy('sort_order')
            ->limit(10)
            ->get(['id', 'title', 'slug', 'description']);
        
        return response()->json([
            'news' => $news,
            'services' => $services
        ]);
    }

    public function searchNews(Request $request)
    {
        $query = $request->input('q');
        $categoryId = $request->input('category_id');
        
        $newsQuery = CmsNews::with('category')
            ->where('is_published', true);
        
        if ($query) {
            $newsQuery->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%");
            });
        }
        
        if ($categoryId) {
            $newsQuery->where('category_id', $categoryId);
        }
        
        $news = $newsQuery->orderBy('published_at', 'desc')
            ->paginate(10);
        
        return response()->json($news);
    }
}
