<?php

namespace App\Helpers;

class FrontendHelper
{
    /**
     * Get the appropriate frontend URL based on the request origin
     *
     * @return string
     */
    public static function getFrontendUrl()
    {
        $origin = request()->header('Origin') ?? request()->header('Referer') ?? ($_SERVER['HTTP_ORIGIN'] ?? null);
        
        // Check if request comes from DPMPTSP frontend
        if ($origin && (
            str_contains($origin, 'dpmptsp.vercel.app') ||
            str_contains($origin, 'localhost:3000')
        )) {
            return config('app.frontend_url_dpmptsp', config('app.frontend_url'));
        }
        
        // Check if request comes from SIWALI frontend
        if ($origin && str_contains($origin, 'siwali.madiunkab.go.id')) {
            return config('app.frontend_url_siwali');
        }
        
        // Default to main frontend URL
        return config('app.frontend_url');
    }

    /**
     * Store the frontend origin in session for later use
     *
     * @param string|null $origin
     * @return void
     */
    public static function storeFrontendOrigin($origin = null)
    {
        if (!$origin) {
            $origin = request()->header('Origin') ?? request()->header('Referer');
        }
        
        if ($origin) {
            session(['frontend_origin' => $origin]);
        }
    }

    /**
     * Get stored frontend origin from session
     *
     * @return string|null
     */
    public static function getStoredFrontendOrigin()
    {
        return session('frontend_origin');
    }

    /**
     * Get frontend URL from stored origin
     *
     * @return string
     */
    public static function getFrontendUrlFromStored()
    {
        $origin = self::getStoredFrontendOrigin();
        
        if (!$origin) {
            return self::getFrontendUrl();
        }
        
        // Check if stored origin is from DPMPTSP
        if (str_contains($origin, 'dpmptsp.vercel.app') ||
            str_contains($origin, 'localhost:3000')) {
            return config('app.frontend_url_dpmptsp', config('app.frontend_url'));
        }
        
        // Check if stored origin is from SIWALI
        if (str_contains($origin, 'siwali.madiunkab.go.id')) {
            return config('app.frontend_url_siwali');
        }
        
        return config('app.frontend_url');
    }
}
