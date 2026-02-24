<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{
    CmsNews, CmsContactMessage, CmsGallery, CmsServiceDetail,
    CmsAnnouncement, CmsTestimonial
};

class CmsStatisticsController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'total_news' => CmsNews::count(),
            'published_news' => CmsNews::where('is_published', true)->count(),
            'total_messages' => CmsContactMessage::count(),
            'unread_messages' => CmsContactMessage::where('is_read', false)->count(),
            'total_gallery' => CmsGallery::count(),
            'total_services' => CmsServiceDetail::count(),
            'active_announcements' => CmsAnnouncement::where('is_active', true)
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->count(),
            'total_testimonials' => CmsTestimonial::count(),
            'recent_news' => CmsNews::with('category')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(['id', 'title', 'slug', 'category_id', 'is_published', 'created_at']),
            'recent_messages' => CmsContactMessage::orderBy('created_at', 'desc')
                ->limit(5)
                ->get(['id', 'name', 'subject', 'is_read', 'created_at'])
        ]);
    }

    public function newsStats()
    {
        $totalViews = CmsNews::sum('views');
        $avgViews = CmsNews::avg('views');
        $mostViewed = CmsNews::orderBy('views', 'desc')->limit(10)->get(['id', 'title', 'slug', 'views']);
        
        return response()->json([
            'total_views' => $totalViews,
            'average_views' => round($avgViews, 2),
            'most_viewed' => $mostViewed
        ]);
    }
}
