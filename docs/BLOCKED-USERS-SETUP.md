# Blocked Users & Auto-Block System Setup Guide

## Overview
Sistem blocking user yang terintegrasi dengan login authentication. User akan otomatis diblokir setelah 5 kali gagal login, dan admin dapat memblokir/unblock user secara manual.

## Database Changes

### Migration
File: `database/migrations/2026_02_23_100000_add_blocking_fields_to_users_table.php`

Fields ditambahkan ke tabel `users`:
- `is_blocked` (boolean): Status blocked
- `blocked_at` (timestamp): Waktu diblokir
- `blocked_by` (foreign key): ID admin yang memblokir (null untuk auto-block)
- `block_reason` (text): Alasan blocking
- `failed_login_attempts` (integer): Counter login gagal
- `last_failed_login_at` (timestamp): Waktu login gagal terakhir

### Run Migration
```bash
cd dpmptsp-api
php artisan migrate
```

## Backend Implementation

### 1. User Model Updates
File: `app/Models/User.php`

Added:
- Fillable fields untuk blocking
- Cast untuk boolean dan datetime
- Method `isBlocked()`
- Relation `blockedByUser()`

### 2. AuthController Updates
File: `app/Http/Controllers/AuthController.php`

Login method sekarang:
1. **Track Failed Attempts**: Increment counter setiap login gagal
2. **Auto-Block**: Blokir otomatis setelah 5 kali gagal
3. **Check Blocked Status**: Tolak login jika user diblokir
4. **Reset Counter**: Reset failed attempts saat login berhasil

Auto-block logic:
```php
if ($user->failed_login_attempts >= 5 && !$user->is_blocked) {
    $user->update([
        'is_blocked' => true,
        'blocked_at' => now(),
        'blocked_by' => null, // System auto-block
        'block_reason' => "Terlalu banyak percobaan login gagal ({$user->failed_login_attempts}x)",
    ]);
}
```

### 3. UserController - Blocked Users Management
File: `app/Http/Controllers/Api/UserController.php`

New methods:
- `blocked()` - Get all blocked users with stats
- `blockUser()` - Block user manually
- `unblockUser()` - Unblock user

## API Endpoints

### 1. Get Blocked Users
**GET /api/manage/users/blocked**

Query Parameters:
- `search` (optional): Search by name or email

Response:
```json
{
  "data": [
    {
      "id": "1",
      "name": "John Doe",
      "email": "john@example.com",
      "role": "USER",
      "blocked_at": "2024-02-20T10:30:00.000000Z",
      "blocked_by": "System Auto",
      "block_reason": "Terlalu banyak percobaan login gagal (5x)",
      "failed_login_attempts": 5
    }
  ],
  "stats": {
    "total": 10,
    "auto_blocked": 7,
    "manual_blocked": 3
  }
}
```

### 2. Block User Manually
**POST /api/manage/users/{user}/block**

Request Body:
```json
{
  "reason": "Aktivitas mencurigakan - spam permohonan"
}
```

Response:
```json
{
  "message": "User berhasil diblokir.",
  "user": {
    "id": "1",
    "name": "John Doe",
    "email": "john@example.com",
    "is_blocked": true
  }
}
```

Features:
- Prevents blocking own account
- Prevents blocking SUPERADMIN
- Revokes all user tokens
- Records admin who blocked

### 3. Unblock User
**POST /api/manage/users/{user}/unblock**

Response:
```json
{
  "message": "User berhasil dibuka blokirnya.",
  "user": {
    "id": "1",
    "name": "John Doe",
    "email": "john@example.com",
    "is_blocked": false
  }
}
```

Features:
- Resets all blocking fields
- Resets failed login attempts
- User can login again

## Frontend Integration

### API Service
File: `src/lib/user.ts`

Functions:
```typescript
// Get blocked users
getBlockedUsers(search?: string): Promise<BlockedUsersResponse>

// Block user manually
blockUser(userId: string, reason: string): Promise<{ message: string }>

// Unblock user
unblockUser(userId: string): Promise<{ message: string }>
```

### Page Features
File: `src/app/(admin)/admin/users/blocked/page.tsx`

1. **Statistics Cards**
   - Total Diblokir (red)
   - Auto Blocked (orange) - by system
   - Manual Blocked (purple) - by admin

2. **Search**
   - Real-time search with 500ms debounce
   - Searches: name, email

3. **User Table**
   - Nama
   - Email
   - Role
   - Diblokir (blocked date)
   - Oleh (blocked by: System Auto or Admin name)
   - Alasan (block reason)
   - Aksi: Buka Blokir button

4. **Toast Notifications**
   - Success/error messages
   - Loading states

## Login Flow with Blocking

### Scenario 1: Failed Login (Not Yet Blocked)
1. User enters wrong password
2. System increments `failed_login_attempts`
3. Updates `last_failed_login_at`
4. Returns error: "The provided credentials are incorrect"

### Scenario 2: Auto-Block (5th Failed Attempt)
1. User fails login for 5th time
2. System automatically blocks user:
   - Sets `is_blocked = true`
   - Sets `blocked_at = now()`
   - Sets `blocked_by = null` (system)
   - Sets `block_reason = "Terlalu banyak percobaan login gagal (5x)"`
3. Returns error: "The provided credentials are incorrect"

### Scenario 3: Login Attempt When Blocked
1. User tries to login (even with correct password)
2. System checks `is_blocked` status
3. Returns error 403:
```json
{
  "message": "Akun Anda telah diblokir. Silakan hubungi administrator.",
  "is_blocked": true,
  "block_reason": "Terlalu banyak percobaan login gagal (5x)"
}
```

### Scenario 4: Successful Login
1. User logs in successfully
2. System resets:
   - `failed_login_attempts = 0`
   - `last_failed_login_at = null`
3. Returns token and user data

## Manual Blocking by Admin

### Block User
1. Admin navigates to user management
2. Selects user to block
3. Enters block reason
4. System:
   - Sets `is_blocked = true`
   - Sets `blocked_at = now()`
   - Sets `blocked_by = admin_id`
   - Sets `block_reason = admin's reason`
   - Revokes all user tokens (force logout)

### Unblock User
1. Admin navigates to blocked users page
2. Clicks "Buka Blokir" button
3. System:
   - Sets `is_blocked = false`
   - Clears all blocking fields
   - Resets failed login attempts
4. User can login again

## Security Features

1. **Auto-Block Protection**
   - Prevents brute force attacks
   - Configurable threshold (currently 5 attempts)

2. **Manual Block Protection**
   - Cannot block own account
   - Cannot block SUPERADMIN
   - Requires admin role

3. **Token Revocation**
   - All tokens revoked when blocked
   - Forces immediate logout

4. **Audit Trail**
   - Records who blocked (admin or system)
   - Records when blocked
   - Records reason

## Configuration

### Change Auto-Block Threshold
In `AuthController.php`, line ~50:
```php
// Change 5 to desired number
if ($user->failed_login_attempts >= 5 && !$user->is_blocked) {
```

### Change Auto-Block Message
In `AuthController.php`, line ~55:
```php
'block_reason' => "Terlalu banyak percobaan login gagal ({$user->failed_login_attempts}x)",
```

## Testing

### 1. Test Auto-Block
```bash
# Try to login with wrong password 5 times
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"wrongpassword"}'

# On 5th attempt, user should be auto-blocked
# Check database:
SELECT is_blocked, blocked_by, block_reason FROM users WHERE email='test@example.com';
```

### 2. Test Manual Block
```bash
# Login as admin
# Block a user
curl -X POST http://localhost:8000/api/manage/users/1/block \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"reason":"Suspicious activity"}'
```

### 3. Test Unblock
```bash
# Unblock a user
curl -X POST http://localhost:8000/api/manage/users/1/unblock \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN"
```

### 4. Test Frontend
1. Start backend: `php artisan serve`
2. Start frontend: `npm run dev`
3. Login as Admin
4. Navigate to: http://localhost:3000/admin/users/blocked
5. Test unblock functionality

## Monitoring

### Check Blocked Users
```sql
SELECT 
    id, 
    name, 
    email, 
    is_blocked, 
    blocked_at, 
    blocked_by, 
    block_reason,
    failed_login_attempts
FROM users 
WHERE is_blocked = 1;
```

### Check Failed Login Attempts
```sql
SELECT 
    id, 
    name, 
    email, 
    failed_login_attempts,
    last_failed_login_at
FROM users 
WHERE failed_login_attempts > 0
ORDER BY failed_login_attempts DESC;
```

## Future Enhancements

1. **Temporary Block**
   - Auto-unblock after X hours
   - Configurable timeout

2. **IP-Based Blocking**
   - Block by IP address
   - Track suspicious IPs

3. **Email Notifications**
   - Notify user when blocked
   - Notify admin of auto-blocks

4. **Block History**
   - Track all block/unblock events
   - Show history in user profile

5. **Whitelist**
   - Exempt certain users from auto-block
   - Whitelist trusted IPs

6. **Progressive Delays**
   - Add delays between failed attempts
   - Exponential backoff

## Troubleshooting

### User Can't Login After Unblock
- Check `is_blocked` field is false
- Check `failed_login_attempts` is reset to 0
- Clear browser cache/cookies

### Auto-Block Not Working
- Check migration ran successfully
- Check `failed_login_attempts` is incrementing
- Check threshold value in AuthController

### Manual Block Not Working
- Check admin has correct role
- Check user is not SUPERADMIN
- Check not blocking own account
