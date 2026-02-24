<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class CmsHelper
{
    /**
     * Generate unique slug from title
     */
    public static function generateSlug($title, $model, $id = null)
    {
        $slug = Str::slug($title);
        $count = 1;
        
        while (self::slugExists($slug, $model, $id)) {
            $slug = Str::slug($title) . '-' . $count;
            $count++;
        }
        
        return $slug;
    }
    
    /**
     * Check if slug exists
     */
    private static function slugExists($slug, $model, $id = null)
    {
        $query = $model::where('slug', $slug);
        
        if ($id) {
            $query->where('id', '!=', $id);
        }
        
        return $query->exists();
    }
    
    /**
     * Format date for display
     */
    public static function formatDate($date, $format = 'd M Y')
    {
        return $date ? $date->format($format) : null;
    }
    
    /**
     * Truncate text
     */
    public static function truncate($text, $length = 100, $suffix = '...')
    {
        if (strlen($text) <= $length) {
            return $text;
        }
        
        return substr($text, 0, $length) . $suffix;
    }
    
    /**
     * Get active items
     */
    public static function getActiveItems($model, $orderBy = 'order')
    {
        return $model::where('is_active', true)
            ->orderBy($orderBy)
            ->get();
    }
}
