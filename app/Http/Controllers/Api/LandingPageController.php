<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{CmsStat, CmsService, CmsNews, CmsContactInfo, CmsContact};

class LandingPageController extends Controller
{
    /**
     * Get all landing page data
     */
    public function index()
    {
        return response()->json([
            'stats' => $this->getStats(),
            'services' => $this->getServices(),
            'news' => $this->getNews(),
            'contact' => $this->getContact()
        ]);
    }

    /**
     * Get statistics data
     */
    public function stats()
    {
        return response()->json($this->getStats());
    }

    /**
     * Get services data
     */
    public function services()
    {
        return response()->json($this->getServices());
    }

    /**
     * Get news data
     */
    public function news()
    {
        return response()->json($this->getNews());
    }

    /**
     * Get contact information
     */
    public function contact()
    {
        return response()->json($this->getContact());
    }

    /**
     * Private method to get stats
     */
    private function getStats()
    {
        return CmsStat::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['label', 'value', 'icon', 'suffix']);
    }

    /**
     * Private method to get services
     */
    private function getServices()
    {
        return CmsService::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['title', 'description', 'icon', 'link']);
    }

    /**
     * Private method to get latest news
     */
    private function getNews()
    {
        return CmsNews::with('category:id,name,slug')
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get(['id', 'category_id', 'title', 'slug', 'excerpt', 'published_at']);
    }

    /**
     * Private method to get contact info
     */
    private function getContact()
    {
        $contactInfo = CmsContactInfo::where('is_active', true)->first();
        $contacts = CmsContact::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['type', 'label', 'value', 'icon']);

        return [
            'info' => $contactInfo,
            'contacts' => $contacts
        ];
    }
}
