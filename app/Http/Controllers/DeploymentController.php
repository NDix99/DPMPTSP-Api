<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class DeploymentController extends Controller
{
    /**
     * Secret key untuk keamanan deployment routes
     * Ganti dengan key yang aman di production
     */
    private const DEPLOYMENT_KEY = 'dpmptsp-deploy-2026';

    /**
     * Middleware untuk validasi deployment key
     */
    private function validateKey(Request $request)
    {
        $key = $request->query('key') ?? $request->header('X-Deployment-Key');
        
        if ($key !== self::DEPLOYMENT_KEY) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Invalid deployment key.'
            ], 401);
        }
        
        return null;
    }

    /**
     * Clear all caches
     * GET /api/deploy/optimize-clear?key=YOUR_KEY
     */
    public function optimizeClear(Request $request)
    {
        if ($error = $this->validateKey($request)) {
            return $error;
        }

        try {
            $results = [];

            // Config cache clear
            Artisan::call('config:clear');
            $results[] = 'Config cache cleared';

            // Route cache clear
            Artisan::call('route:clear');
            $results[] = 'Route cache cleared';

            // View cache clear
            Artisan::call('view:clear');
            $results[] = 'View cache cleared';

            // Cache clear
            Artisan::call('cache:clear');
            $results[] = 'Application cache cleared';

            // Compiled clear
            Artisan::call('clear-compiled');
            $results[] = 'Compiled files cleared';

            // Event cache clear
            Artisan::call('event:clear');
            $results[] = 'Event cache cleared';

            Log::info('Optimize clear executed via deployment route');

            return response()->json([
                'success' => true,
                'message' => 'All caches cleared successfully',
                'results' => $results,
                'timestamp' => now()->toDateTimeString()
            ]);

        } catch (\Exception $e) {
            Log::error('Optimize clear failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear caches',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create storage link
     * GET /api/deploy/storage-link?key=YOUR_KEY
     */
    public function storageLink(Request $request)
    {
        if ($error = $this->validateKey($request)) {
            return $error;
        }

        try {
            // Check if link already exists
            $linkPath = public_path('storage');
            $targetPath = storage_path('app/public');

            if (File::exists($linkPath)) {
                // Remove existing link
                if (is_link($linkPath)) {
                    File::delete($linkPath);
                    $message = 'Existing storage link removed and recreated';
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Storage directory exists but is not a symbolic link. Please remove it manually.',
                        'path' => $linkPath
                    ], 400);
                }
            } else {
                $message = 'Storage link created successfully';
            }

            // Create the symbolic link
            Artisan::call('storage:link');

            Log::info('Storage link created via deployment route');

            return response()->json([
                'success' => true,
                'message' => $message,
                'link' => $linkPath,
                'target' => $targetPath,
                'timestamp' => now()->toDateTimeString()
            ]);

        } catch (\Exception $e) {
            Log::error('Storage link failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create storage link',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cache all configurations for production
     * GET /api/deploy/optimize?key=YOUR_KEY
     */
    public function optimize(Request $request)
    {
        if ($error = $this->validateKey($request)) {
            return $error;
        }

        try {
            $results = [];

            // Config cache
            Artisan::call('config:cache');
            $results[] = 'Config cached';

            // Route cache
            Artisan::call('route:cache');
            $results[] = 'Routes cached';

            // View cache
            Artisan::call('view:cache');
            $results[] = 'Views cached';

            // Optimize
            Artisan::call('optimize');
            $results[] = 'Application optimized';

            Log::info('Optimize executed via deployment route');

            return response()->json([
                'success' => true,
                'message' => 'Application optimized successfully',
                'results' => $results,
                'timestamp' => now()->toDateTimeString()
            ]);

        } catch (\Exception $e) {
            Log::error('Optimize failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to optimize application',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Run migrations
     * GET /api/deploy/migrate?key=YOUR_KEY
     */
    public function migrate(Request $request)
    {
        if ($error = $this->validateKey($request)) {
            return $error;
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            $output = Artisan::output();

            Log::info('Migration executed via deployment route');

            return response()->json([
                'success' => true,
                'message' => 'Migrations executed successfully',
                'output' => $output,
                'timestamp' => now()->toDateTimeString()
            ]);

        } catch (\Exception $e) {
            Log::error('Migration failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to run migrations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Full deployment process
     * GET /api/deploy/full?key=YOUR_KEY
     */
    public function fullDeploy(Request $request)
    {
        if ($error = $this->validateKey($request)) {
            return $error;
        }

        try {
            $results = [];

            // 1. Install composer dependencies
            try {
                $composerPath = $this->findComposer();
                if ($composerPath) {
                    $command = "{$composerPath} install --no-dev --optimize-autoloader --no-interaction 2>&1";
                    exec($command, $output, $returnVar);
                    if ($returnVar === 0) {
                        $results[] = 'Composer dependencies installed';
                    } else {
                        $results[] = 'Composer install skipped (error occurred)';
                    }
                } else {
                    $results[] = 'Composer install skipped (composer not found)';
                }
            } catch (\Exception $e) {
                $results[] = 'Composer install skipped: ' . $e->getMessage();
            }

            // 2. Clear all caches
            Artisan::call('optimize:clear');
            $results[] = 'All caches cleared';

            // 3. Run migrations
            Artisan::call('migrate', ['--force' => true]);
            $results[] = 'Migrations executed';

            // 4. Create storage link
            try {
                Artisan::call('storage:link');
                $results[] = 'Storage link created';
            } catch (\Exception $e) {
                $results[] = 'Storage link: ' . $e->getMessage();
            }

            // 5. Cache configurations
            Artisan::call('config:cache');
            $results[] = 'Config cached';

            Artisan::call('route:cache');
            $results[] = 'Routes cached';

            Artisan::call('view:cache');
            $results[] = 'Views cached';

            // 6. Optimize
            Artisan::call('optimize');
            $results[] = 'Application optimized';

            Log::info('Full deployment executed via deployment route');

            return response()->json([
                'success' => true,
                'message' => 'Full deployment completed successfully',
                'results' => $results,
                'timestamp' => now()->toDateTimeString(),
                'note' => 'Please restart PHP-FPM and web server for changes to take effect'
            ]);

        } catch (\Exception $e) {
            Log::error('Full deployment failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Full deployment failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Install composer dependencies
     * GET /api/deploy/composer-install?key=YOUR_KEY
     */
    public function composerInstall(Request $request)
    {
        if ($error = $this->validateKey($request)) {
            return $error;
        }

        try {
            // Check if composer is available
            $composerPath = $this->findComposer();
            
            if (!$composerPath) {
                return response()->json([
                    'success' => false,
                    'message' => 'Composer not found. Please install composer or contact server admin.',
                    'note' => 'This command requires composer to be installed on the server.'
                ], 500);
            }

            // Run composer install
            $command = "{$composerPath} install --no-dev --optimize-autoloader --no-interaction 2>&1";
            $output = [];
            $returnVar = 0;
            
            exec($command, $output, $returnVar);
            
            if ($returnVar === 0) {
                // Clear autoload cache
                Artisan::call('clear-compiled');
                Artisan::call('optimize:clear');
                
                Log::info('Composer install executed via deployment route');
                
                return response()->json([
                    'success' => true,
                    'message' => 'Composer dependencies installed successfully',
                    'output' => implode("\n", $output),
                    'timestamp' => now()->toDateTimeString(),
                    'note' => 'Please restart PHP-FPM for changes to take effect'
                ]);
            } else {
                throw new \Exception('Composer install failed with exit code: ' . $returnVar);
            }

        } catch (\Exception $e) {
            Log::error('Composer install failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to install composer dependencies',
                'error' => $e->getMessage(),
                'note' => 'You may need to run this command manually via terminal: composer install --no-dev --optimize-autoloader'
            ], 500);
        }
    }

    /**
     * Find composer executable
     */
    private function findComposer(): ?string
    {
        // Try common composer locations
        $possiblePaths = [
            '/usr/local/bin/composer',
            '/usr/bin/composer',
            base_path('composer.phar'),
            'composer', // In PATH
        ];

        foreach ($possiblePaths as $path) {
            if (file_exists($path) || $this->commandExists($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Check if command exists
     */
    private function commandExists(string $command): bool
    {
        $return = shell_exec(sprintf("which %s 2>/dev/null", escapeshellarg($command)));
        return !empty($return);
    }

    /**
     * Get deployment status and info
     * GET /api/deploy/status?key=YOUR_KEY
     */
    public function status(Request $request)
    {
        if ($error = $this->validateKey($request)) {
            return $error;
        }

        try {
            $info = [
                'app_name' => config('app.name'),
                'app_env' => config('app.env'),
                'app_debug' => config('app.debug'),
                'app_url' => config('app.url'),
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'storage_link_exists' => File::exists(public_path('storage')),
                'storage_link_is_link' => is_link(public_path('storage')),
                'config_cached' => File::exists(base_path('bootstrap/cache/config.php')),
                'routes_cached' => File::exists(base_path('bootstrap/cache/routes-v7.php')),
                'timestamp' => now()->toDateTimeString()
            ];

            return response()->json([
                'success' => true,
                'info' => $info
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
