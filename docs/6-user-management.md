# 6. User Management

## Overview User Management

User Management adalah fitur yang memungkinkan admin untuk mengelola semua user dalam sistem. Fitur ini mencakup CRUD operations (Create, Read, Update, Delete) untuk user dan hanya dapat diakses oleh user dengan role admin.

## UserController Implementation

**File**: `app/Http/Controllers/UserController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users with pagination
     */
    public function index(Request $request)
    {
        $users = User::paginate(10);
        return response()->json($users);
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:user,admin',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'User created successfully',
            'user' => $user,
        ], 201);
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        return response()->json($user);
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:user,admin',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user,
        ]);
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }
}
```

## Admin Middleware

**File**: `app/Http/Middleware/AdminMiddleware.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || !$request->user()->isAdmin()) {
            return response()->json(['message' => 'Unauthorized. Admin access required.'], 403);
        }

        return $next($request);
    }
}
```

## API Endpoints

### 1. Get All Users (Paginated)

**Endpoint**: `GET /api/users`

**Headers**:
```
Authorization: Bearer {admin_token}
Content-Type: application/json
```

**Query Parameters**:
```
?page=1&per_page=10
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
    "links": [
        {
            "url": null,
            "label": "&laquo; Previous",
            "active": false
        },
        {
            "url": "http://localhost:8000/api/users?page=1",
            "label": "1",
            "active": true
        },
        {
            "url": null,
            "label": "Next &raquo;",
            "active": false
        }
    ],
    "next_page_url": null,
    "path": "http://localhost:8000/api/users",
    "per_page": 10,
    "prev_page_url": null,
    "to": 2,
    "total": 2
}
```

**Response Error (403)**:
```json
{
    "message": "Unauthorized. Admin access required."
}
```

### 2. Create New User

**Endpoint**: `POST /api/users`

**Headers**:
```
Authorization: Bearer {admin_token}
Content-Type: application/json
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

**Response Error (422)**:
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email has already been taken."],
        "role": ["The selected role is invalid."]
    }
}
```

### 3. Get Specific User

**Endpoint**: `GET /api/users/{id}`

**Headers**:
```
Authorization: Bearer {admin_token}
Content-Type: application/json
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

**Response Error (404)**:
```json
{
    "message": "No query results for model [App\\Models\\User] 999"
}
```

### 4. Update User

**Endpoint**: `PUT /api/users/{id}`

**Headers**:
```
Authorization: Bearer {admin_token}
Content-Type: application/json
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

**Note**: Password field adalah opsional. Jika tidak disertakan, password tidak akan diubah.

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

**Headers**:
```
Authorization: Bearer {admin_token}
Content-Type: application/json
```

**Response Success (200)**:
```json
{
    "message": "User deleted successfully"
}
```

**Response Error (404)**:
```json
{
    "message": "No query results for model [App\\Models\\User] 999"
}
```

## Validation Rules

### Create User Validation

```php
$request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|string|email|max:255|unique:users',
    'password' => 'required|string|min:8',
    'role' => 'required|in:user,admin',
]);
```

### Update User Validation

```php
$request->validate([
    'name' => 'required|string|max:255',
    'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
    'role' => 'required|in:user,admin',
]);

// Optional password validation
if ($request->filled('password')) {
    $request->validate(['password' => 'string|min:8']);
}
```

## Route Protection

**File**: `routes/api.php`

```php
Route::middleware('auth:sanctum')->group(function () {
    // User management routes (admin only)
    Route::middleware('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::get('/users/{user}', [UserController::class, 'show']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
    });
});
```

## Frontend Integration Examples

### JavaScript/Axios Implementation

```javascript
class UserManagementService {
    constructor(apiUrl, token) {
        this.apiUrl = apiUrl;
        this.token = token;
        this.headers = {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json'
        };
    }

    // Get all users with pagination
    async getUsers(page = 1, perPage = 10) {
        try {
            const response = await axios.get(`${this.apiUrl}/users?page=${page}&per_page=${perPage}`, {
                headers: this.headers
            });
            return { success: true, data: response.data };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }

    // Create new user
    async createUser(userData) {
        try {
            const response = await axios.post(`${this.apiUrl}/users`, userData, {
                headers: this.headers
            });
            return { success: true, data: response.data };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }

    // Get specific user
    async getUser(userId) {
        try {
            const response = await axios.get(`${this.apiUrl}/users/${userId}`, {
                headers: this.headers
            });
            return { success: true, data: response.data };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }

    // Update user
    async updateUser(userId, userData) {
        try {
            const response = await axios.put(`${this.apiUrl}/users/${userId}`, userData, {
                headers: this.headers
            });
            return { success: true, data: response.data };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }

    // Delete user
    async deleteUser(userId) {
        try {
            const response = await axios.delete(`${this.apiUrl}/users/${userId}`, {
                headers: this.headers
            });
            return { success: true, data: response.data };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }
}

// Usage example
const userService = new UserManagementService('http://localhost:8000/api', adminToken);

// Get users
const users = await userService.getUsers(1, 10);
if (users.success) {
    console.log('Users:', users.data.data);
    console.log('Total:', users.data.total);
}

// Create user
const newUser = await userService.createUser({
    name: 'New User',
    email: 'newuser@example.com',
    password: 'password123',
    role: 'user'
});

// Update user
const updatedUser = await userService.updateUser(2, {
    name: 'Updated Name',
    email: 'updated@example.com',
    role: 'admin'
});

// Delete user
const deleteResult = await userService.deleteUser(3);
```

### React Component Example

```jsx
import React, { useState, useEffect } from 'react';
import axios from 'axios';

function UserManagement({ token }) {
    const [users, setUsers] = useState([]);
    const [loading, setLoading] = useState(false);
    const [currentPage, setCurrentPage] = useState(1);
    const [totalPages, setTotalPages] = useState(1);
    const [showModal, setShowModal] = useState(false);
    const [editingUser, setEditingUser] = useState(null);
    const [formData, setFormData] = useState({
        name: '',
        email: '',
        password: '',
        role: 'user'
    });
    const [errors, setErrors] = useState({});
    const [message, setMessage] = useState('');

    useEffect(() => {
        fetchUsers();
    }, [currentPage]);

    const fetchUsers = async () => {
        setLoading(true);
        try {
            const response = await axios.get(`/api/users?page=${currentPage}`, {
                headers: { Authorization: `Bearer ${token}` }
            });
            setUsers(response.data.data);
            setTotalPages(response.data.last_page);
        } catch (error) {
            setMessage('Error fetching users');
        } finally {
            setLoading(false);
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setErrors({});

        try {
            if (editingUser) {
                // Update user
                const updateData = { ...formData };
                if (!updateData.password) {
                    delete updateData.password;
                }
                
                await axios.put(`/api/users/${editingUser.id}`, updateData, {
                    headers: { Authorization: `Bearer ${token}` }
                });
                setMessage('User updated successfully');
            } else {
                // Create user
                await axios.post('/api/users', formData, {
                    headers: { Authorization: `Bearer ${token}` }
                });
                setMessage('User created successfully');
            }
            
            setShowModal(false);
            setEditingUser(null);
            setFormData({ name: '', email: '', password: '', role: 'user' });
            fetchUsers();
        } catch (error) {
            if (error.response?.data?.errors) {
                setErrors(error.response.data.errors);
            }
            setMessage('Error saving user');
        } finally {
            setLoading(false);
        }
    };

    const handleEdit = (user) => {
        setEditingUser(user);
        setFormData({
            name: user.name,
            email: user.email,
            password: '',
            role: user.role
        });
        setShowModal(true);
    };

    const handleDelete = async (userId) => {
        if (!confirm('Are you sure you want to delete this user?')) return;

        try {
            await axios.delete(`/api/users/${userId}`, {
                headers: { Authorization: `Bearer ${token}` }
            });
            setMessage('User deleted successfully');
            fetchUsers();
        } catch (error) {
            setMessage('Error deleting user');
        }
    };

    const openCreateModal = () => {
        setEditingUser(null);
        setFormData({ name: '', email: '', password: '', role: 'user' });
        setShowModal(true);
    };

    return (
        <div className="user-management">
            <div className="header">
                <h2>User Management</h2>
                <button onClick={openCreateModal} className="btn-primary">
                    Add New User
                </button>
            </div>

            {message && <div className="alert">{message}</div>}

            {loading ? (
                <div>Loading...</div>
            ) : (
                <div className="users-table">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {users.map(user => (
                                <tr key={user.id}>
                                    <td>{user.id}</td>
                                    <td>{user.name}</td>
                                    <td>{user.email}</td>
                                    <td>
                                        <span className={`role-badge ${user.role}`}>
                                            {user.role}
                                        </span>
                                    </td>
                                    <td>{new Date(user.created_at).toLocaleDateString()}</td>
                                    <td>
                                        <button 
                                            onClick={() => handleEdit(user)}
                                            className="btn-edit"
                                        >
                                            Edit
                                        </button>
                                        <button 
                                            onClick={() => handleDelete(user.id)}
                                            className="btn-delete"
                                        >
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>

                    {/* Pagination */}
                    <div className="pagination">
                        <button 
                            onClick={() => setCurrentPage(prev => Math.max(prev - 1, 1))}
                            disabled={currentPage === 1}
                        >
                            Previous
                        </button>
                        <span>Page {currentPage} of {totalPages}</span>
                        <button 
                            onClick={() => setCurrentPage(prev => Math.min(prev + 1, totalPages))}
                            disabled={currentPage === totalPages}
                        >
                            Next
                        </button>
                    </div>
                </div>
            )}

            {/* Modal */}
            {showModal && (
                <div className="modal-overlay">
                    <div className="modal">
                        <h3>{editingUser ? 'Edit User' : 'Create New User'}</h3>
                        
                        <form onSubmit={handleSubmit}>
                            <div className="form-group">
                                <label>Name:</label>
                                <input
                                    type="text"
                                    value={formData.name}
                                    onChange={(e) => setFormData({...formData, name: e.target.value})}
                                    required
                                />
                                {errors.name && <span className="error">{errors.name[0]}</span>}
                            </div>

                            <div className="form-group">
                                <label>Email:</label>
                                <input
                                    type="email"
                                    value={formData.email}
                                    onChange={(e) => setFormData({...formData, email: e.target.value})}
                                    required
                                />
                                {errors.email && <span className="error">{errors.email[0]}</span>}
                            </div>

                            <div className="form-group">
                                <label>Password {editingUser && '(leave blank to keep current)'}:</label>
                                <input
                                    type="password"
                                    value={formData.password}
                                    onChange={(e) => setFormData({...formData, password: e.target.value})}
                                    required={!editingUser}
                                    minLength="8"
                                />
                                {errors.password && <span className="error">{errors.password[0]}</span>}
                            </div>

                            <div className="form-group">
                                <label>Role:</label>
                                <select
                                    value={formData.role}
                                    onChange={(e) => setFormData({...formData, role: e.target.value})}
                                    required
                                >
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                                {errors.role && <span className="error">{errors.role[0]}</span>}
                            </div>

                            <div className="modal-actions">
                                <button type="submit" disabled={loading}>
                                    {loading ? 'Saving...' : (editingUser ? 'Update' : 'Create')}
                                </button>
                                <button 
                                    type="button" 
                                    onClick={() => setShowModal(false)}
                                >
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </div>
    );
}

export default UserManagement;
```

## Advanced Features

### Search and Filter

```php
// Enhanced index method with search and filter
public function index(Request $request)
{
    $query = User::query();

    // Search by name or email
    if ($request->has('search')) {
        $search = $request->get('search');
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // Filter by role
    if ($request->has('role')) {
        $query->where('role', $request->get('role'));
    }

    // Sort by column
    $sortBy = $request->get('sort_by', 'created_at');
    $sortOrder = $request->get('sort_order', 'desc');
    $query->orderBy($sortBy, $sortOrder);

    $users = $query->paginate($request->get('per_page', 10));
    
    return response()->json($users);
}
```

### Bulk Operations

```php
// Bulk delete users
public function bulkDelete(Request $request)
{
    $request->validate([
        'user_ids' => 'required|array',
        'user_ids.*' => 'exists:users,id'
    ]);

    $deletedCount = User::whereIn('id', $request->user_ids)->delete();

    return response()->json([
        'message' => "{$deletedCount} users deleted successfully"
    ]);
}

// Bulk update role
public function bulkUpdateRole(Request $request)
{
    $request->validate([
        'user_ids' => 'required|array',
        'user_ids.*' => 'exists:users,id',
        'role' => 'required|in:user,admin'
    ]);

    $updatedCount = User::whereIn('id', $request->user_ids)
                       ->update(['role' => $request->role]);

    return response()->json([
        'message' => "{$updatedCount} users updated successfully"
    ]);
}
```

## Testing User Management

### Feature Tests

```php
// tests/Feature/UserManagementTest.php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->adminToken = $this->admin->createToken('test-token')->plainTextToken;
        
        // Create regular user
        $this->user = User::factory()->create(['role' => 'user']);
        $this->userToken = $this->user->createToken('test-token')->plainTextToken;
    }

    public function test_admin_can_list_users()
    {
        User::factory()->count(5)->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken,
        ])->getJson('/api/users');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => ['id', 'name', 'email', 'role', 'created_at', 'updated_at']
                    ],
                    'current_page',
                    'total'
                ]);
    }

    public function test_regular_user_cannot_access_user_management()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->userToken,
        ])->getJson('/api/users');

        $response->assertStatus(403)
                ->assertJson(['message' => 'Unauthorized. Admin access required.']);
    }

    public function test_admin_can_create_user()
    {
        $userData = [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'role' => 'user'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken,
        ])->postJson('/api/users', $userData);

        $response->assertStatus(201)
                ->assertJson([
                    'message' => 'User created successfully',
                    'user' => [
                        'name' => 'New User',
                        'email' => 'newuser@example.com',
                        'role' => 'user'
                    ]
                ]);

        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'role' => 'user'
        ]);
    }

    public function test_admin_can_update_user()
    {
        $user = User::factory()->create();

        $updateData = [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'role' => 'admin'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken,
        ])->putJson("/api/users/{$user->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'User updated successfully',
                    'user' => [
                        'name' => 'Updated Name',
                        'email' => 'updated@example.com',
                        'role' => 'admin'
                    ]
                ]);
    }

    public function test_admin_can_delete_user()
    {
        $user = User::factory()->create();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken,
        ])->deleteJson("/api/users/{$user->id}");

        $response->assertStatus(200)
                ->assertJson(['message' => 'User deleted successfully']);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_cannot_create_user_with_duplicate_email()
    {
        $existingUser = User::factory()->create();

        $userData = [
            'name' => 'New User',
            'email' => $existingUser->email,
            'password' => 'password123',
            'role' => 'user'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken,
        ])->postJson('/api/users', $userData);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }
}
```

## Best Practices

### Security Best Practices

1. **Always check admin permissions** sebelum mengakses user management
2. **Validate all input** dengan strict validation rules
3. **Hash passwords** sebelum menyimpan ke database
4. **Implement audit logging** untuk track admin actions
5. **Use soft deletes** untuk user deletion (opsional)
6. **Prevent self-deletion** untuk admin users

### Performance Best Practices

1. **Use pagination** untuk large datasets
2. **Implement search indexes** pada kolom yang sering dicari
3. **Use eager loading** untuk relationships
4. **Cache user counts** dan statistics
5. **Implement database transactions** untuk bulk operations

### User Experience Best Practices

1. **Provide clear feedback** untuk setiap action
2. **Implement confirmation dialogs** untuk destructive actions
3. **Show loading states** untuk async operations
4. **Use proper error handling** dan user-friendly messages
5. **Implement bulk operations** untuk efficiency
6. **Add export functionality** untuk user data

Lanjutkan ke dokumentasi berikutnya untuk mempelajari middleware dan security secara detail.