<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{
    CmsHero, CmsFeature, CmsService, CmsStat, CmsTestimonial,
    CmsNews, CmsAnnouncement, CmsAboutVisionMission, CmsContactInfo, CmsGallery, CmsAchievement
};
use Illuminate\Support\Facades\Cache;

class CmsController extends Controller
{
    public function homepage()
    {
        // Cache homepage data for 5 minutes
        $data = Cache::remember('cms_homepage', 300, function () {
            return [
                'heroes' => CmsHero::where('is_active', true)->orderBy(\DB::raw('`order`'))->get(),
                'features' => CmsFeature::where('is_active', true)->orderBy('sort_order')->get(),
                'services' => CmsService::where('is_active', true)->orderBy('sort_order')->get(),
                'stats' => CmsStat::where('is_active', true)->orderBy('sort_order')->get(),
                'testimonials' => CmsTestimonial::where('is_active', true)->orderBy('sort_order')->get(),
                'achievements' => CmsAchievement::where('is_active', true)->orderBy('sort_order')->get(),
                'gallery' => CmsGallery::where('is_active', true)->orderBy('sort_order')->limit(6)->get(),
                'latest_news' => CmsNews::with('category')->where('is_published', true)->orderBy('published_at', 'desc')->limit(3)->get(),
                'announcements' => CmsAnnouncement::where('is_active', true)->where('start_date', '<=', now())->where('end_date', '>=', now())->orderBy('priority', 'desc')->get()
            ];
        });

        return response()->json($data);
    }

    public function about()
    {
        return response()->json([
            'about' => CmsAboutVisionMission::where('is_active', true)->first(),
            'stats' => CmsStat::where('is_active', true)->orderBy('sort_order')->get()
        ]);
    }

    public function contact()
    {
        return response()->json([
            'contact_info' => CmsContactInfo::where('is_active', true)->first()
        ]);
    }
}
