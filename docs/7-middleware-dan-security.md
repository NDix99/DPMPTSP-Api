# 7. Middleware dan Security

## Overview Middleware dan Security

Middleware adalah layer yang berada di antara request dan response dalam aplikasi Laravel. Dalam starter kit ini, middleware digunakan untuk authentication, authorization, CORS handling, dan berbagai aspek security lainnya.

## Middleware Implementation

### 1. Admin Middleware

**File**: `app/Http/Middleware/AdminMiddleware.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Check if user has admin role
        if (!$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized. Admin access required.'], 403);
        }

        return $next($request);
    }
}
```

**Penjelasan**:
- Middleware ini memastikan hanya user dengan role 'admin' yang dapat mengakses endpoint tertentu
- Mengecek authentication terlebih dahulu
- Menggunakan method `isAdmin()` dari User model
- Mengembalikan response 403 jika user bukan admin

### 2. CORS Middleware

**File**: `app/Http/Middleware/Cors.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Cors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Set CORS headers
        $response->headers->set('Access-Control-Allow-Origin', '*');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');

        // Handle preflight OPTIONS request
        if ($request->getMethod() === 'OPTIONS') {
            $response->setStatusCode(200);
        }

        return $response;
    }
}
```

**Penjelasan**:
- Mengatur CORS headers untuk memungkinkan cross-origin requests
- Mendukung semua origin (`*`) untuk development
- Mengizinkan method HTTP yang umum digunakan
- Menangani preflight OPTIONS request

## Middleware Registration

**File**: `bootstrap/app.php`

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Register middleware aliases
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
        
        // Apply CORS middleware to API routes
        $middleware->api(prepend: [
            \App\Http\Middleware\Cors::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
```

## Laravel Sanctum Security

### Sanctum Configuration

**File**: `config/sanctum.php`

```php
<?php

use Laravel\Sanctum\Sanctum;

return [
    // Stateful domains for SPA authentication
    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,localhost:3001,localhost:5173,localhost:4173,127.0.0.1,127.0.0.1:8000,::1',
        Sanctum::currentApplicationUrlWithPort(),
    ))),

    // Authentication guards
    'guard' => ['web'],

    // Token expiration (null = never expires)
    'expiration' => null,

    // Token prefix for security scanning
    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    // Middleware configuration
    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies' => Illuminate\Cookie\Middleware\EncryptCookies::class,
        'validate_csrf_token' => Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ],
];
```

### Token Security Features

#### 1. Token Hashing
```php
// Sanctum automatically hashes tokens in database
// Plain text token is only shown once during creation
$token = $user->createToken('api-token')->plainTextToken;

// Database stores hashed version
// Plain text: 1|abcdef123456789...
// Hashed: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
```

#### 2. Token Abilities
```php
// Create token with specific abilities
$token = $user->createToken('admin-token', ['admin:read', 'admin:write']);

// Check abilities in middleware or controller
if ($request->user()->tokenCan('admin:write')) {
    // User can perform admin write operations
}
```

#### 3. Token Expiration
```php
// Create token with expiration
$token = $user->createToken('temp-token', ['*'], now()->addHours(24));

// Configure global expiration in config
'expiration' => 60, // 60 minutes
```

## Security Best Practices

### 1. Input Validation

```php
// Always validate input data
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
        'email' => 'required|email|max:255|unique:users',
        'password' => 'required|string|min:8|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
    ]);
    
    // Process validated data...
}
```

### 2. SQL Injection Prevention

```php
// Use Eloquent ORM (automatically prevents SQL injection)
$users = User::where('email', $email)->get();

// Use parameter binding for raw queries
$users = DB::select('SELECT * FROM users WHERE email = ?', [$email]);

// Never use string concatenation
// BAD: DB::select("SELECT * FROM users WHERE email = '$email'");
```

### 3. XSS Prevention

```php
// Laravel automatically escapes output in Blade templates
// {{ $user->name }} - automatically escaped
// {!! $user->name !!} - not escaped (use carefully)

// For API responses, ensure proper Content-Type headers
return response()->json($data, 200, [
    'Content-Type' => 'application/json'
]);
```

### 4. CSRF Protection

```php
// CSRF protection is handled by Sanctum for stateful requests
// For API tokens, CSRF is not needed as tokens are used instead

// Custom CSRF middleware if needed
class VerifyCsrfToken extends Middleware
{
    protected $except = [
        'api/*', // Exclude API routes from CSRF
    ];
}
```

### 5. Rate Limiting

```php
// Apply rate limiting to sensitive endpoints
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Custom rate limiting
Route::middleware('throttle:10,1')->group(function () {
    Route::get('/users', [UserController::class, 'index']);
});
```

## Advanced Security Middleware

### 1. Request Logging Middleware

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogRequests
{
    public function handle(Request $request, Closure $next)
    {
        $startTime = microtime(true);
        
        // Log request
        Log::info('API Request', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'user_id' => $request->user()?->id,
        ]);

        $response = $next($request);

        // Log response
        $endTime = microtime(true);
        Log::info('API Response', [
            'status' => $response->getStatusCode(),
            'duration' => round(($endTime - $startTime) * 1000, 2) . 'ms',
        ]);

        return $response;
    }
}
```

### 2. API Version Middleware

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiVersion
{
    public function handle(Request $request, Closure $next, $version = 'v1')
    {
        // Set API version in request
        $request->attributes->set('api_version', $version);
        
        // Add version header to response
        $response = $next($request);
        $response->headers->set('API-Version', $version);
        
        return $response;
    }
}
```

### 3. IP Whitelist Middleware

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IpWhitelist
{
    protected $whitelist = [
        '127.0.0.1',
        '::1',
        // Add more IPs as needed
    ];

    public function handle(Request $request, Closure $next)
    {
        if (!in_array($request->ip(), $this->whitelist)) {
            return response()->json(['message' => 'Access denied'], 403);
        }

        return $next($request);
    }
}
```

## Security Headers

### Security Headers Middleware

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Security headers
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Content-Security-Policy', "default-src 'self'");
        
        // Remove server information
        $response->headers->remove('Server');
        $response->headers->remove('X-Powered-By');

        return $response;
    }
}
```

## Environment-Based Security

### Development Environment

```env
APP_ENV=local
APP_DEBUG=true
LOG_LEVEL=debug

# Relaxed CORS for development
CORS_ALLOWED_ORIGINS=*
SANCTUM_STATEFUL_DOMAINS=localhost:3000,localhost:3001,localhost:5173
```

### Production Environment

```env
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error

# Strict CORS for production
CORS_ALLOWED_ORIGINS=https://yourdomain.com,https://app.yourdomain.com
SANCTUM_STATEFUL_DOMAINS=yourdomain.com,app.yourdomain.com

# Security settings
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=strict
```

## Error Handling dan Security

### Global Exception Handler

```php
// app/Exceptions/Handler.php
<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $exception)
    {
        if ($request->expectsJson()) {
            // Authentication errors
            if ($exception instanceof AuthenticationException) {
                return response()->json([
                    'message' => 'Unauthenticated'
                ], 401);
            }

            // Validation errors
            if ($exception instanceof ValidationException) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => $exception->errors()
                ], 422);
            }

            // Not found errors
            if ($exception instanceof NotFoundHttpException) {
                return response()->json([
                    'message' => 'Resource not found'
                ], 404);
            }

            // Generic server errors (don't expose details in production)
            if (app()->environment('production')) {
                return response()->json([
                    'message' => 'Server Error'
                ], 500);
            }
        }

        return parent::render($request, $exception);
    }
}
```

## Monitoring dan Audit

### Audit Log Model

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### Audit Middleware

```php
<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;

class AuditMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Log sensitive operations
        if ($this->shouldLog($request)) {
            AuditLog::create([
                'user_id' => $request->user()?->id,
                'action' => $request->method() . ' ' . $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'old_values' => $request->all(),
                'new_values' => $response->getContent(),
            ]);
        }

        return $response;
    }

    private function shouldLog(Request $request): bool
    {
        // Log admin operations
        if (str_contains($request->path(), 'admin/')) {
            return true;
        }

        // Log user management operations
        if (str_contains($request->path(), 'users') && $request->method() !== 'GET') {
            return true;
        }

        return false;
    }
}
```

## Testing Security

### Security Tests

```php
// tests/Feature/SecurityTest.php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_cannot_access_protected_routes()
    {
        $response = $this->getJson('/api/user');
        $response->assertStatus(401);

        $response = $this->getJson('/api/users');
        $response->assertStatus(401);
    }

    public function test_regular_users_cannot_access_admin_routes()
    {
        $user = User::factory()->create(['role' => 'user']);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/users');

        $response->assertStatus(403)
                ->assertJson(['message' => 'Unauthorized. Admin access required.']);
    }

    public function test_cors_headers_are_present()
    {
        $response = $this->options('/api/login');
        
        $response->assertStatus(200)
                ->assertHeader('Access-Control-Allow-Origin', '*')
                ->assertHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
    }

    public function test_rate_limiting_works()
    {
        // Make multiple requests to trigger rate limiting
        for ($i = 0; $i < 6; $i++) {
            $response = $this->postJson('/api/login', [
                'email' => 'test@example.com',
                'password' => 'password'
            ]);
        }

        // Should be rate limited after 5 attempts
        $response->assertStatus(429);
    }

    public function test_sql_injection_prevention()
    {
        $maliciousEmail = "'; DROP TABLE users; --";
        
        $response = $this->postJson('/api/login', [
            'email' => $maliciousEmail,
            'password' => 'password'
        ]);

        // Should not cause SQL error, just validation error
        $response->assertStatus(422);
        
        // Verify users table still exists
        $this->assertDatabaseHas('users', ['id' => 1]);
    }
}
```

## Best Practices Summary

### Security Checklist

1. **Authentication & Authorization**
   - ✅ Use Laravel Sanctum for API authentication
   - ✅ Implement role-based access control
   - ✅ Validate user permissions on every request

2. **Input Validation**
   - ✅ Validate all input data
   - ✅ Use Laravel's validation rules
   - ✅ Sanitize user input

3. **Data Protection**
   - ✅ Hash passwords with bcrypt
   - ✅ Use HTTPS in production
   - ✅ Implement proper session management

4. **API Security**
   - ✅ Implement rate limiting
   - ✅ Use proper CORS configuration
   - ✅ Add security headers

5. **Error Handling**
   - ✅ Don't expose sensitive information in errors
   - ✅ Log security events
   - ✅ Implement proper exception handling

6. **Monitoring & Auditing**
   - ✅ Log API requests and responses
   - ✅ Monitor failed authentication attempts
   - ✅ Implement audit trails for sensitive operations

Lanjutkan ke dokumentasi berikutnya untuk mempelajari API endpoints dan testing secara detail.