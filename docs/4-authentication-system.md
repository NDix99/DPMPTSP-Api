# 4. Authentication System

## Overview Authentication

Laravel API Starter Kit menggunakan Laravel Sanctum untuk sistem authentication. Sanctum menyediakan token-based authentication yang ringan dan aman untuk SPA (Single Page Applications), mobile applications, dan API sederhana.

## Laravel Sanctum Configuration

### Sanctum Config File

**File**: `config/sanctum.php`

```php
<?php

use Laravel\Sanctum\Sanctum;

return [
    // Stateful domains untuk SPA authentication
    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,localhost:3001,localhost:5173,localhost:4173,127.0.0.1,127.0.0.1:8000,::1',
        Sanctum::currentApplicationUrlWithPort(),
    ))),

    // Authentication guards
    'guard' => ['web'],

    // Token expiration (null = never expires)
    'expiration' => null,

    // Token prefix untuk security scanning
    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    // Middleware configuration
    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies' => Illuminate\Cookie\Middleware\EncryptCookies::class,
        'validate_csrf_token' => Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ],
];
```

### User Model Configuration

**File**: `app/Models/User.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
```

**Penjelasan Traits**:
- `HasApiTokens`: Menyediakan method untuk token management
- `HasFactory`: Untuk database factories
- `Notifiable`: Untuk notification system

## AuthController Implementation

**File**: `app/Http/Controllers/AuthController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register new user
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
```

## Authentication Flow

### 1. User Registration

**Endpoint**: `POST /api/register`

**Request Body**:
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

**Response Success (201)**:
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "user",
        "created_at": "2023-10-07T10:00:00.000000Z",
        "updated_at": "2023-10-07T10:00:00.000000Z"
    },
    "token": "1|abcdef123456789...",
    "token_type": "Bearer"
}
```

**Response Error (422)**:
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email has already been taken."],
        "password": ["The password confirmation does not match."]
    }
}
```

### 2. User Login

**Endpoint**: `POST /api/login`

**Request Body**:
```json
{
    "email": "john@example.com",
    "password": "password123"
}
```

**Response Success (200)**:
```json
{
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "user",
        "created_at": "2023-10-07T10:00:00.000000Z",
        "updated_at": "2023-10-07T10:00:00.000000Z"
    },
    "token": "2|xyz789456123...",
    "token_type": "Bearer"
}
```

**Response Error (422)**:
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The provided credentials are incorrect."]
    }
}
```

### 3. User Logout

**Endpoint**: `POST /api/logout`

**Headers**:
```
Authorization: Bearer 2|xyz789456123...
```

**Response Success (200)**:
```json
{
    "message": "Logged out successfully"
}
```

### 4. Get Current User

**Endpoint**: `GET /api/user`

**Headers**:
```
Authorization: Bearer 2|xyz789456123...
```

**Response Success (200)**:
```json
{
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user",
    "email_verified_at": null,
    "created_at": "2023-10-07T10:00:00.000000Z",
    "updated_at": "2023-10-07T10:00:00.000000Z"
}
```

## Token Management

### Token Creation

```php
// Create token with specific name
$token = $user->createToken('mobile-app')->plainTextToken;

// Create token with abilities
$token = $user->createToken('admin-token', ['admin:read', 'admin:write'])->plainTextToken;

// Create token with expiration
$token = $user->createToken('temp-token', ['*'], now()->addHours(24))->plainTextToken;
```

### Token Validation

```php
// Check if user has specific ability
if ($request->user()->tokenCan('admin:read')) {
    // User has admin read permission
}

// Get current token
$currentToken = $request->user()->currentAccessToken();

// Check token name
if ($currentToken->name === 'mobile-app') {
    // Token was created for mobile app
}
```

### Token Revocation

```php
// Revoke current token
$request->user()->currentAccessToken()->delete();

// Revoke all tokens
$request->user()->tokens()->delete();

// Revoke specific token
$user->tokens()->where('name', 'mobile-app')->delete();
```

## Security Features

### Password Hashing

```php
// Hash password during registration
'password' => Hash::make($request->password)

// Verify password during login
Hash::check($request->password, $user->password)
```

### Input Validation

```php
// Registration validation
$request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|string|email|max:255|unique:users',
    'password' => 'required|string|min:8|confirmed',
]);

// Login validation
$request->validate([
    'email' => 'required|email',
    'password' => 'required',
]);
```

### Rate Limiting

Tambahkan rate limiting untuk endpoint authentication:

```php
// routes/api.php
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});
```

## Authentication Middleware

### Sanctum Middleware

Laravel Sanctum otomatis menyediakan middleware `auth:sanctum`:

```php
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    // Other protected routes...
});
```

### Custom Authentication Check

```php
// Custom middleware untuk check authentication
class EnsureAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        return $next($request);
    }
}
```

## Frontend Integration

### JavaScript/Axios Example

```javascript
// Set default headers
axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

// Login function
async function login(email, password) {
    try {
        const response = await axios.post('/api/login', {
            email,
            password
        });
        
        const { token, user } = response.data;
        
        // Store token
        localStorage.setItem('token', token);
        localStorage.setItem('user', JSON.stringify(user));
        
        // Set default header
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
        
        return { success: true, user, token };
    } catch (error) {
        return { success: false, error: error.response.data };
    }
}

// Logout function
async function logout() {
    try {
        await axios.post('/api/logout');
        
        // Clear stored data
        localStorage.removeItem('token');
        localStorage.removeItem('user');
        
        // Remove default header
        delete axios.defaults.headers.common['Authorization'];
        
        return { success: true };
    } catch (error) {
        return { success: false, error: error.response.data };
    }
}

// Get current user
async function getCurrentUser() {
    try {
        const response = await axios.get('/api/user');
        return { success: true, user: response.data };
    } catch (error) {
        return { success: false, error: error.response.data };
    }
}
```

### React Hook Example

```javascript
import { useState, useEffect } from 'react';
import axios from 'axios';

export function useAuth() {
    const [user, setUser] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const token = localStorage.getItem('token');
        if (token) {
            axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
            getCurrentUser();
        } else {
            setLoading(false);
        }
    }, []);

    const login = async (email, password) => {
        try {
            const response = await axios.post('/api/login', { email, password });
            const { token, user } = response.data;
            
            localStorage.setItem('token', token);
            axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
            setUser(user);
            
            return { success: true };
        } catch (error) {
            return { success: false, error: error.response.data.message };
        }
    };

    const logout = async () => {
        try {
            await axios.post('/api/logout');
        } catch (error) {
            // Continue with logout even if API call fails
        } finally {
            localStorage.removeItem('token');
            delete axios.defaults.headers.common['Authorization'];
            setUser(null);
        }
    };

    const getCurrentUser = async () => {
        try {
            const response = await axios.get('/api/user');
            setUser(response.data);
        } catch (error) {
            localStorage.removeItem('token');
            delete axios.defaults.headers.common['Authorization'];
        } finally {
            setLoading(false);
        }
    };

    return {
        user,
        loading,
        login,
        logout,
        isAuthenticated: !!user
    };
}
```

## Error Handling

### Common Authentication Errors

```php
// 401 Unauthenticated
return response()->json(['message' => 'Unauthenticated'], 401);

// 422 Validation Error
return response()->json([
    'message' => 'The given data was invalid.',
    'errors' => $validator->errors()
], 422);

// 403 Forbidden
return response()->json(['message' => 'Forbidden'], 403);

// 429 Too Many Requests
return response()->json(['message' => 'Too Many Requests'], 429);
```

### Global Error Handler

```php
// app/Exceptions/Handler.php
public function render($request, Throwable $exception)
{
    if ($request->expectsJson()) {
        if ($exception instanceof AuthenticationException) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        
        if ($exception instanceof ValidationException) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $exception->errors()
            ], 422);
        }
    }

    return parent::render($request, $exception);
}
```

## Testing Authentication

### Feature Tests

```php
// tests/Feature/AuthTest.php
class AuthTest extends TestCase
{
    public function test_user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'user' => ['id', 'name', 'email', 'role'],
                    'token',
                    'token_type'
                ]);
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'password' => Hash::make('password')
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'user', 'token', 'token_type'
                ]);
    }

    public function test_user_can_logout()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/logout');

        $response->assertStatus(200)
                ->assertJson(['message' => 'Logged out successfully']);
    }
}
```

## Best Practices

### Security Best Practices

1. **Always use HTTPS** in production
2. **Set token expiration** untuk sensitive applications
3. **Implement rate limiting** untuk login endpoints
4. **Use strong password requirements**
5. **Log authentication attempts** untuk monitoring
6. **Implement account lockout** setelah failed attempts
7. **Use CSRF protection** untuk web applications

### Performance Best Practices

1. **Cache user data** untuk mengurangi database queries
2. **Use database indexes** pada email dan token fields
3. **Implement token cleanup** untuk expired tokens
4. **Use connection pooling** untuk database
5. **Monitor token usage** untuk performance insights

Lanjutkan ke dokumentasi berikutnya untuk mempelajari sistem profile management secara detail.