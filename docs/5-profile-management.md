# 5. Profile Management

## Overview Profile Management

Profile Management adalah fitur yang memungkinkan user untuk melihat dan mengubah informasi profil mereka sendiri. Fitur ini mencakup update informasi dasar (nama, email) dan perubahan password dengan validasi keamanan.

## ProfileController Implementation

**File**: `app/Http/Controllers/ProfileController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display user profile
     */
    public function show(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user,
        ]);
    }

    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect',
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Password updated successfully',
        ]);
    }
}
```

## API Endpoints

### 1. Get User Profile

**Endpoint**: `GET /api/profile`

**Headers**:
```
Authorization: Bearer {token}
Content-Type: application/json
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

**Response Error (401)**:
```json
{
    "message": "Unauthenticated"
}
```

### 2. Update User Profile

**Endpoint**: `PUT /api/profile`

**Headers**:
```
Authorization: Bearer {token}
Content-Type: application/json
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

**Response Error (422)**:
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "email": ["The email has already been taken."],
        "name": ["The name field is required."]
    }
}
```

### 3. Update Password

**Endpoint**: `PUT /api/profile/password`

**Headers**:
```
Authorization: Bearer {token}
Content-Type: application/json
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

## Validation Rules

### Profile Update Validation

```php
$request->validate([
    'name' => 'required|string|max:255',
    'email' => [
        'required',
        'string',
        'email',
        'max:255',
        Rule::unique('users')->ignore($user->id)
    ],
]);
```

**Penjelasan Validation Rules**:
- `name`: Wajib diisi, string, maksimal 255 karakter
- `email`: Wajib diisi, format email valid, unique kecuali untuk user saat ini

### Password Update Validation

```php
$request->validate([
    'current_password' => 'required',
    'password' => 'required|string|min:8|confirmed',
]);
```

**Penjelasan Validation Rules**:
- `current_password`: Password lama wajib diisi untuk verifikasi
- `password`: Password baru minimal 8 karakter
- `confirmed`: Harus ada field `password_confirmation` yang sama

## Security Features

### Current Password Verification

```php
if (!Hash::check($request->current_password, $user->password)) {
    return response()->json([
        'message' => 'Current password is incorrect',
    ], 422);
}
```

Verifikasi password lama memastikan hanya user yang mengetahui password saat ini yang dapat mengubahnya.

### Email Uniqueness Check

```php
Rule::unique('users')->ignore($user->id)
```

Rule ini memastikan email baru unique di database, tetapi mengabaikan record user saat ini (untuk kasus user tidak mengubah email).

### Password Hashing

```php
'password' => Hash::make($request->password)
```

Password baru selalu di-hash menggunakan bcrypt sebelum disimpan ke database.

## Frontend Integration Examples

### JavaScript/Axios Implementation

```javascript
class ProfileService {
    constructor(apiUrl, token) {
        this.apiUrl = apiUrl;
        this.token = token;
        this.headers = {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json'
        };
    }

    // Get user profile
    async getProfile() {
        try {
            const response = await axios.get(`${this.apiUrl}/profile`, {
                headers: this.headers
            });
            return { success: true, data: response.data };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }

    // Update profile
    async updateProfile(name, email) {
        try {
            const response = await axios.put(`${this.apiUrl}/profile`, {
                name,
                email
            }, {
                headers: this.headers
            });
            return { success: true, data: response.data };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }

    // Update password
    async updatePassword(currentPassword, newPassword, confirmPassword) {
        try {
            const response = await axios.put(`${this.apiUrl}/profile/password`, {
                current_password: currentPassword,
                password: newPassword,
                password_confirmation: confirmPassword
            }, {
                headers: this.headers
            });
            return { success: true, data: response.data };
        } catch (error) {
            return { success: false, error: error.response.data };
        }
    }
}

// Usage example
const profileService = new ProfileService('http://localhost:8000/api', userToken);

// Get profile
const profile = await profileService.getProfile();
if (profile.success) {
    console.log('User profile:', profile.data);
}

// Update profile
const updateResult = await profileService.updateProfile('New Name', 'newemail@example.com');
if (updateResult.success) {
    console.log('Profile updated:', updateResult.data.user);
}

// Update password
const passwordResult = await profileService.updatePassword('oldpass', 'newpass', 'newpass');
if (passwordResult.success) {
    console.log('Password updated successfully');
}
```

### React Component Example

```jsx
import React, { useState, useEffect } from 'react';
import axios from 'axios';

function ProfileForm({ token }) {
    const [profile, setProfile] = useState({
        name: '',
        email: ''
    });
    const [passwords, setPasswords] = useState({
        current_password: '',
        password: '',
        password_confirmation: ''
    });
    const [loading, setLoading] = useState(false);
    const [message, setMessage] = useState('');
    const [errors, setErrors] = useState({});

    useEffect(() => {
        fetchProfile();
    }, []);

    const fetchProfile = async () => {
        try {
            const response = await axios.get('/api/profile', {
                headers: { Authorization: `Bearer ${token}` }
            });
            setProfile({
                name: response.data.name,
                email: response.data.email
            });
        } catch (error) {
            console.error('Error fetching profile:', error);
        }
    };

    const handleProfileSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setErrors({});

        try {
            const response = await axios.put('/api/profile', profile, {
                headers: { Authorization: `Bearer ${token}` }
            });
            setMessage('Profile updated successfully');
            setProfile({
                name: response.data.user.name,
                email: response.data.user.email
            });
        } catch (error) {
            if (error.response?.data?.errors) {
                setErrors(error.response.data.errors);
            }
            setMessage('Error updating profile');
        } finally {
            setLoading(false);
        }
    };

    const handlePasswordSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setErrors({});

        try {
            await axios.put('/api/profile/password', passwords, {
                headers: { Authorization: `Bearer ${token}` }
            });
            setMessage('Password updated successfully');
            setPasswords({
                current_password: '',
                password: '',
                password_confirmation: ''
            });
        } catch (error) {
            if (error.response?.data?.message) {
                setMessage(error.response.data.message);
            }
            if (error.response?.data?.errors) {
                setErrors(error.response.data.errors);
            }
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="profile-forms">
            {message && <div className="alert">{message}</div>}

            {/* Profile Update Form */}
            <form onSubmit={handleProfileSubmit}>
                <h3>Update Profile</h3>
                
                <div className="form-group">
                    <label>Name:</label>
                    <input
                        type="text"
                        value={profile.name}
                        onChange={(e) => setProfile({...profile, name: e.target.value})}
                        required
                    />
                    {errors.name && <span className="error">{errors.name[0]}</span>}
                </div>

                <div className="form-group">
                    <label>Email:</label>
                    <input
                        type="email"
                        value={profile.email}
                        onChange={(e) => setProfile({...profile, email: e.target.value})}
                        required
                    />
                    {errors.email && <span className="error">{errors.email[0]}</span>}
                </div>

                <button type="submit" disabled={loading}>
                    {loading ? 'Updating...' : 'Update Profile'}
                </button>
            </form>

            {/* Password Update Form */}
            <form onSubmit={handlePasswordSubmit}>
                <h3>Change Password</h3>
                
                <div className="form-group">
                    <label>Current Password:</label>
                    <input
                        type="password"
                        value={passwords.current_password}
                        onChange={(e) => setPasswords({...passwords, current_password: e.target.value})}
                        required
                    />
                </div>

                <div className="form-group">
                    <label>New Password:</label>
                    <input
                        type="password"
                        value={passwords.password}
                        onChange={(e) => setPasswords({...passwords, password: e.target.value})}
                        required
                        minLength="8"
                    />
                    {errors.password && <span className="error">{errors.password[0]}</span>}
                </div>

                <div className="form-group">
                    <label>Confirm New Password:</label>
                    <input
                        type="password"
                        value={passwords.password_confirmation}
                        onChange={(e) => setPasswords({...passwords, password_confirmation: e.target.value})}
                        required
                        minLength="8"
                    />
                </div>

                <button type="submit" disabled={loading}>
                    {loading ? 'Updating...' : 'Change Password'}
                </button>
            </form>
        </div>
    );
}

export default ProfileForm;
```

### Vue.js Component Example

```vue
<template>
  <div class="profile-management">
    <div v-if="message" class="alert" :class="messageType">
      {{ message }}
    </div>

    <!-- Profile Form -->
    <form @submit.prevent="updateProfile" class="profile-form">
      <h3>Update Profile</h3>
      
      <div class="form-group">
        <label>Name:</label>
        <input 
          v-model="profile.name" 
          type="text" 
          required 
          :class="{ 'error': errors.name }"
        />
        <span v-if="errors.name" class="error-text">{{ errors.name[0] }}</span>
      </div>

      <div class="form-group">
        <label>Email:</label>
        <input 
          v-model="profile.email" 
          type="email" 
          required 
          :class="{ 'error': errors.email }"
        />
        <span v-if="errors.email" class="error-text">{{ errors.email[0] }}</span>
      </div>

      <button type="submit" :disabled="loading">
        {{ loading ? 'Updating...' : 'Update Profile' }}
      </button>
    </form>

    <!-- Password Form -->
    <form @submit.prevent="updatePassword" class="password-form">
      <h3>Change Password</h3>
      
      <div class="form-group">
        <label>Current Password:</label>
        <input v-model="passwords.current_password" type="password" required />
      </div>

      <div class="form-group">
        <label>New Password:</label>
        <input 
          v-model="passwords.password" 
          type="password" 
          required 
          minlength="8"
          :class="{ 'error': errors.password }"
        />
        <span v-if="errors.password" class="error-text">{{ errors.password[0] }}</span>
      </div>

      <div class="form-group">
        <label>Confirm New Password:</label>
        <input 
          v-model="passwords.password_confirmation" 
          type="password" 
          required 
          minlength="8"
        />
      </div>

      <button type="submit" :disabled="loading">
        {{ loading ? 'Updating...' : 'Change Password' }}
      </button>
    </form>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'ProfileManagement',
  props: {
    token: {
      type: String,
      required: true
    }
  },
  data() {
    return {
      profile: {
        name: '',
        email: ''
      },
      passwords: {
        current_password: '',
        password: '',
        password_confirmation: ''
      },
      loading: false,
      message: '',
      messageType: 'success',
      errors: {}
    };
  },
  mounted() {
    this.fetchProfile();
  },
  methods: {
    async fetchProfile() {
      try {
        const response = await axios.get('/api/profile', {
          headers: { Authorization: `Bearer ${this.token}` }
        });
        this.profile = {
          name: response.data.name,
          email: response.data.email
        };
      } catch (error) {
        this.showMessage('Error fetching profile', 'error');
      }
    },

    async updateProfile() {
      this.loading = true;
      this.errors = {};

      try {
        const response = await axios.put('/api/profile', this.profile, {
          headers: { Authorization: `Bearer ${this.token}` }
        });
        
        this.profile = {
          name: response.data.user.name,
          email: response.data.user.email
        };
        this.showMessage('Profile updated successfully', 'success');
      } catch (error) {
        if (error.response?.data?.errors) {
          this.errors = error.response.data.errors;
        }
        this.showMessage('Error updating profile', 'error');
      } finally {
        this.loading = false;
      }
    },

    async updatePassword() {
      this.loading = true;
      this.errors = {};

      try {
        await axios.put('/api/profile/password', this.passwords, {
          headers: { Authorization: `Bearer ${this.token}` }
        });
        
        this.passwords = {
          current_password: '',
          password: '',
          password_confirmation: ''
        };
        this.showMessage('Password updated successfully', 'success');
      } catch (error) {
        if (error.response?.data?.message) {
          this.showMessage(error.response.data.message, 'error');
        }
        if (error.response?.data?.errors) {
          this.errors = error.response.data.errors;
        }
      } finally {
        this.loading = false;
      }
    },

    showMessage(text, type) {
      this.message = text;
      this.messageType = type;
      setTimeout(() => {
        this.message = '';
      }, 5000);
    }
  }
};
</script>
```

## Testing Profile Management

### Feature Tests

```php
// tests/Feature/ProfileTest.php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_profile()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/profile');

        $response->assertStatus(200)
                ->assertJson([
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ]);
    }

    public function test_user_can_update_profile()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson('/api/profile', [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Profile updated successfully',
                    'user' => [
                        'name' => 'Updated Name',
                        'email' => 'updated@example.com',
                    ]
                ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    }

    public function test_user_can_update_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword')
        ]);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson('/api/profile/password', [
            'current_password' => 'oldpassword',
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Password updated successfully'
                ]);

        $user->refresh();
        $this->assertTrue(Hash::check('newpassword', $user->password));
    }

    public function test_user_cannot_update_password_with_wrong_current_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('correctpassword')
        ]);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson('/api/profile/password', [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
        ]);

        $response->assertStatus(422)
                ->assertJson([
                    'message' => 'Current password is incorrect'
                ]);
    }

    public function test_email_must_be_unique_when_updating_profile()
    {
        $existingUser = User::factory()->create(['email' => 'existing@example.com']);
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->putJson('/api/profile', [
            'name' => 'Test Name',
            'email' => 'existing@example.com',
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }
}
```

## Best Practices

### Security Best Practices

1. **Always verify current password** sebelum mengubah password
2. **Use proper validation** untuk semua input
3. **Hash passwords** dengan algoritma yang aman (bcrypt)
4. **Implement rate limiting** untuk update operations
5. **Log profile changes** untuk audit trail
6. **Sanitize input** untuk mencegah XSS

### User Experience Best Practices

1. **Provide clear feedback** untuk setiap action
2. **Show validation errors** secara real-time
3. **Confirm password changes** dengan email notification
4. **Allow partial updates** (tidak harus update semua field)
5. **Implement auto-save** untuk draft changes
6. **Show password strength** indicator

### Performance Best Practices

1. **Use efficient queries** untuk update operations
2. **Implement caching** untuk profile data
3. **Optimize database indexes** pada email field
4. **Use database transactions** untuk consistency
5. **Implement proper error handling** untuk network issues

Lanjutkan ke dokumentasi berikutnya untuk mempelajari sistem user management secara detail.