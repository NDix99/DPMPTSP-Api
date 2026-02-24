# 8. API Endpoints dan Testing

## Overview API Endpoints

Laravel API Starter Kit menyediakan RESTful API endpoints yang lengkap untuk authentication, profile management, dan user management. Semua endpoints menggunakan JSON format untuk request dan response.

## Base URL dan Headers

### Base URL
```
Development: http://localhost:8000/api
Production: https://yourdomain.com/api
```

### Common Headers
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {token} (untuk protected routes)
```

## Authentication Endpoints

### 1. Register User

**Endpoint**: `POST /api/register`

**Description**: Mendaftarkan user baru ke sistem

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

### 2. Login User

**Endpoint**: `POST /api/login`

**Description**: Login user dan mendapatkan access token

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

### 3. Logout User

**Endpoint**: `POST /api/logout`

**Description**: Logout user dan menghapus access token

**Headers**:
```
Authorization: Bearer {token}
```

**Response Success (200)**:
```json
{
    "message": "Logged out successfully"
}
```

### 4. Get Current User

**Endpoint**: `GET /api/user`

**Description**: Mendapatkan informasi user yang sedang login

**Headers**:
```
Authorization: Bearer {token}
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

## Profile Management Endpoints

### 1. Get Profile

**Endpoint**: `GET /api/profile`

**Description**: Mendapatkan profil user yang sedang login

**Headers**:
```
Authorization: Bearer {token}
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

### 2. Update Profile

**Endpoint**: `PUT /api/profile`

**Description**: Update informasi profil user

**Headers**:
```
Authorization: Bearer {token}
```

**Request Body**:
```json
{
    "name": "John Smith",
    "email": "johnsmith@example.com"
}
```

**Response Success (200)**:
```json
{
    "message": "Profile updated successfully",
    "user": {
        "id": 1,
        "name": "John Smith",
        "email": "johnsmith@example.com",
        "role": "user",
        "email_verified_at": null,
        "created_at": "2023-10-07T10:00:00.000000Z",
        "updated_at": "2023-10-07T11:30:00.000000Z"
    }
}
```

### 3. Update Password

**Endpoint**: `PUT /api/profile/password`

**Description**: Update password user

**Headers**:
```
Authorization: Bearer {token}
```

**Request Body**:
```json
{
    "current_password": "oldpassword123",
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
}
```

**Response Success (200)**:
```json
{
    "message": "Password updated successfully"
}
```

**Response Error (422)**:
```json
{
    "message": "Current password is incorrect"
}
```

## User Management Endpoints (Admin Only)

### 1. Get All Users

**Endpoint**: `GET /api/users`

**Description**: Mendapatkan daftar semua user dengan pagination

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Query Parameters**:
```
?page=1&per_page=10&search=john&role=user&sort_by=created_at&sort_order=desc
```

**Response Success (200)**:
```json
{
    "current_page": 1,
    "data": [
        {
            "id": 1,
            "name": "Admin",
            "email": "admin@example.com",
            "role": "admin",
            "email_verified_at": null,
            "created_at": "2023-10-07T10:00:00.000000Z",
            "updated_at": "2023-10-07T10:00:00.000000Z"
        },
        {
            "id": 2,
            "name": "John Doe",
            "email": "john@example.com",
            "role": "user",
            "email_verified_at": null,
            "created_at": "2023-10-07T11:00:00.000000Z",
            "updated_at": "2023-10-07T11:00:00.000000Z"
        }
    ],
    "first_page_url": "http://localhost:8000/api/users?page=1",
    "from": 1,
    "last_page": 1,
    "last_page_url": "http://localhost:8000/api/users?page=1",
    "next_page_url": null,
    "path": "http://localhost:8000/api/users",
    "per_page": 10,
    "prev_page_url": null,
    "to": 2,
    "total": 2
}
```

### 2. Create User

**Endpoint**: `POST /api/users`

**Description**: Membuat user baru (admin only)

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Request Body**:
```json
{
    "name": "Jane Smith",
    "email": "jane@example.com",
    "password": "password123",
    "role": "user"
}
```

**Response Success (201)**:
```json
{
    "message": "User created successfully",
    "user": {
        "id": 3,
        "name": "Jane Smith",
        "email": "jane@example.com",
        "role": "user",
        "created_at": "2023-10-07T12:00:00.000000Z",
        "updated_at": "2023-10-07T12:00:00.000000Z"
    }
}
```

### 3. Get Specific User

**Endpoint**: `GET /api/users/{id}`

**Description**: Mendapatkan detail user tertentu

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Response Success (200)**:
```json
{
    "id": 2,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "user",
    "email_verified_at": null,
    "created_at": "2023-10-07T11:00:00.000000Z",
    "updated_at": "2023-10-07T11:00:00.000000Z"
}
```

### 4. Update User

**Endpoint**: `PUT /api/users/{id}`

**Description**: Update informasi user tertentu

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Request Body**:
```json
{
    "name": "John Smith Updated",
    "email": "johnupdated@example.com",
    "role": "admin",
    "password": "newpassword123"
}
```

**Note**: Field password adalah opsional

**Response Success (200)**:
```json
{
    "message": "User updated successfully",
    "user": {
        "id": 2,
        "name": "John Smith Updated",
        "email": "johnupdated@example.com",
        "role": "admin",
        "email_verified_at": null,
        "created_at": "2023-10-07T11:00:00.000000Z",
        "updated_at": "2023-10-07T13:00:00.000000Z"
    }
}
```

### 5. Delete User

**Endpoint**: `DELETE /api/users/{id}`

**Description**: Menghapus user tertentu

**Headers**:
```
Authorization: Bearer {admin_token}
```

**Response Success (200)**:
```json
{
    "message": "User deleted successfully"
}
```

## HTTP Status Codes

### Success Codes
- `200 OK`: Request berhasil
- `201 Created`: Resource berhasil dibuat
- `204 No Content`: Request berhasil tanpa response body

### Client Error Codes
- `400 Bad Request`: Request tidak valid
- `401 Unauthorized`: Authentication diperlukan
- `403 Forbidden`: Access ditolak
- `404 Not Found`: Resource tidak ditemukan
- `422 Unprocessable Entity`: Validation error
- `429 Too Many Requests`: Rate limit exceeded

### Server Error Codes
- `500 Internal Server Error`: Server error

## API Testing dengan Postman

### 1. Setup Environment

Buat environment baru di Postman dengan variables:

```
base_url: http://localhost:8000/api
token: (akan diisi setelah login)
admin_token: (akan diisi setelah login admin)
```

### 2. Collection Structure

```
Laravel API Starter Kit/
├── Authentication/
│   ├── Register
│   ├── Login
│   ├── Logout
│   └── Get Current User
├── Profile Management/
│   ├── Get Profile
│   ├── Update Profile
│   └── Update Password
└── User Management/
    ├── Get All Users
    ├── Create User
    ├── Get User
    ├── Update User
    └── Delete User
```

### 3. Pre-request Scripts

**Login Request Pre-script**:
```javascript
// Clear existing tokens
pm.environment.unset("token");
pm.environment.unset("admin_token");
```

**Login Request Test**:
```javascript
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Response has token", function () {
    var jsonData = pm.response.json();
    pm.expect(jsonData).to.have.property('token');
    
    // Store token for future requests
    if (jsonData.user.role === 'admin') {
        pm.environment.set("admin_token", jsonData.token);
    } else {
        pm.environment.set("token", jsonData.token);
    }
});
```

### 4. Sample Postman Collection

```json
{
    "info": {
        "name": "Laravel API Starter Kit",
        "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
    },
    "item": [
        {
            "name": "Authentication",
            "item": [
                {
                    "name": "Register",
                    "request": {
                        "method": "POST",
                        "header": [
                            {
                                "key": "Content-Type",
                                "value": "application/json"
                            }
                        ],
                        "body": {
                            "mode": "raw",
                            "raw": "{\n    \"name\": \"Test User\",\n    \"email\": \"test@example.com\",\n    \"password\": \"password123\",\n    \"password_confirmation\": \"password123\"\n}"
                        },
                        "url": {
                            "raw": "{{base_url}}/register",
                            "host": ["{{base_url}}"],
                            "path": ["register"]
                        }
                    }
                },
                {
                    "name": "Login",
                    "request": {
                        "method": "POST",
                        "header": [
                            {
                                "key": "Content-Type",
                                "value": "application/json"
                            }
                        ],
                        "body": {
                            "mode": "raw",
                            "raw": "{\n    \"email\": \"admin@example.com\",\n    \"password\": \"password\"\n}"
                        },
                        "url": {
                            "raw": "{{base_url}}/login",
                            "host": ["{{base_url}}"],
                            "path": ["login"]
                        }
                    }
                }
            ]
        }
    ]
}
```

## Testing dengan cURL

### 1. Authentication Tests

```bash
# Register
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'

# Get current user
curl -X GET http://localhost:8000/api/user \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"

# Logout
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 2. Profile Management Tests

```bash
# Get profile
curl -X GET http://localhost:8000/api/profile \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"

# Update profile
curl -X PUT http://localhost:8000/api/profile \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated Name",
    "email": "updated@example.com"
  }'

# Update password
curl -X PUT http://localhost:8000/api/profile/password \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "current_password": "oldpassword",
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
  }'
```

### 3. User Management Tests

```bash
# Get all users (admin only)
curl -X GET http://localhost:8000/api/users \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN_HERE"

# Create user (admin only)
curl -X POST http://localhost:8000/api/users \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "New User",
    "email": "newuser@example.com",
    "password": "password123",
    "role": "user"
  }'

# Update user (admin only)
curl -X PUT http://localhost:8000/api/users/2 \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN_HERE" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated User",
    "email": "updateduser@example.com",
    "role": "admin"
  }'

# Delete user (admin only)
curl -X DELETE http://localhost:8000/api/users/2 \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN_HERE"
```

## Automated Testing dengan PHPUnit

### 1. Feature Tests

**File**: `tests/Feature/ApiTest.php`

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
        
        // Create regular user
        $this->user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user'
        ]);
    }

    /** @test */
    public function user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'user' => ['id', 'name', 'email', 'role'],
                    'token',
                    'token_type'
                ]);

        $this->assertDatabaseHas('users', [
            'email' => 'newuser@example.com'
        ]);
    }

    /** @test */
    public function user_can_login()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'user', 'token', 'token_type'
                ]);
    }

    /** @test */
    public function authenticated_user_can_get_profile()
    {
        $token = $this->user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/profile');

        $response->assertStatus(200)
                ->assertJson([
                    'id' => $this->user->id,
                    'email' => $this->user->email,
                ]);
    }

    /** @test */
    public function admin_can_list_users()
    {
        $token = $this->admin->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/users');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => ['id', 'name', 'email', 'role']
                    ],
                    'current_page',
                    'total'
                ]);
    }

    /** @test */
    public function regular_user_cannot_access_admin_endpoints()
    {
        $token = $this->user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/users');

        $response->assertStatus(403);
    }
}
```

### 2. Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/ApiTest.php

# Run with coverage
php artisan test --coverage

# Run specific test method
php artisan test --filter test_user_can_register
```

## API Documentation Tools

### 1. Laravel API Documentation Generator

```bash
# Install Scribe for API documentation
composer require --dev knuckleswtf/scribe

# Publish config
php artisan vendor:publish --tag=scribe-config

# Generate documentation
php artisan scribe:generate
```

### 2. Swagger/OpenAPI Documentation

**File**: `config/l5-swagger.php`

```php
// Add annotations to controllers
/**
 * @OA\Post(
 *     path="/api/login",
 *     summary="User login",
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email","password"},
 *             @OA\Property(property="email", type="string", format="email"),
 *             @OA\Property(property="password", type="string", format="password")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Successful login",
 *         @OA\JsonContent(
 *             @OA\Property(property="user", type="object"),
 *             @OA\Property(property="token", type="string"),
 *             @OA\Property(property="token_type", type="string")
 *         )
 *     )
 * )
 */
public function login(Request $request)
{
    // Implementation...
}
```

## Performance Testing

### 1. Load Testing dengan Apache Bench

```bash
# Test login endpoint
ab -n 1000 -c 10 -p login.json -T application/json http://localhost:8000/api/login

# Test authenticated endpoint
ab -n 1000 -c 10 -H "Authorization: Bearer TOKEN" http://localhost:8000/api/users
```

### 2. API Response Time Monitoring

```php
// Add to middleware
class ResponseTimeMiddleware
{
    public function handle($request, Closure $next)
    {
        $start = microtime(true);
        
        $response = $next($request);
        
        $end = microtime(true);
        $responseTime = round(($end - $start) * 1000, 2);
        
        $response->headers->set('X-Response-Time', $responseTime . 'ms');
        
        return $response;
    }
}
```

## Best Practices untuk API Testing

### 1. Test Organization
- Gunakan descriptive test names
- Group related tests dalam test classes
- Setup dan teardown yang proper

### 2. Data Management
- Use factories untuk test data
- Clean database setelah setiap test
- Use transactions untuk isolation

### 3. Assertion Best Practices
- Test status codes
- Validate response structure
- Check database state
- Verify side effects

### 4. Security Testing
- Test authentication requirements
- Verify authorization rules
- Test input validation
- Check for SQL injection vulnerabilities

Lanjutkan ke dokumentasi berikutnya untuk mempelajari frontend integration secara detail.