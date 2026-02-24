# All Users Page Setup Guide

## Overview
Halaman `/admin/users/all` sudah diupdate untuk menggunakan data real dari backend API dengan fitur filter, search, dan informasi detail.

## Backend API

### Endpoint
**GET /api/manage/users/all-details**

### Query Parameters
- `role` (optional): Filter by role (all, superadmin, admin, verifikator, user)
- `status` (optional): Filter by status (all, active, pending, inactive)
- `search` (optional): Search by name, email, or department name

### Response Format
```json
{
  "data": [
    {
      "id": "1",
      "name": "John Doe",
      "email": "john@example.com",
      "role": "USER",
      "status": "active",
      "department": "Dinas PTSP",
      "dinas_id": 1,
      "application_count": 5,
      "verified_count": null,
      "created_at": "2024-01-01T00:00:00.000000Z",
      "last_login": "2024-02-20T10:30:00.000000Z",
      "email_verified_at": "2024-01-01T00:00:00.000000Z"
    }
  ],
  "total": 100
}
```

### Features

1. **Role-based Information**
   - USER: Shows `application_count` (jumlah permohonan)
   - VERIFIKATOR: Shows `verified_count` (jumlah verifikasi)
   - ADMIN/SUPERADMIN: No additional counts

2. **Last Login Tracking**
   - Fetched from `activity_logs` table
   - Falls back to `created_at` if no login activity

3. **Department Information**
   - Shows dinas name for users with `dinas_id`
   - Searchable by department name

4. **Status Determination**
   - `active`: Email verified (`email_verified_at` is not null)
   - `pending`: Email not verified (`email_verified_at` is null)

## Frontend Integration

### API Service
File: `src/lib/user.ts`

Function: `getAllUsersWithDetails(params)`

Parameters:
```typescript
{
  role?: string;      // 'all', 'superadmin', 'admin', 'verifikator', 'user'
  status?: string;    // 'all', 'active', 'pending', 'inactive'
  search?: string;    // Search term
}
```

### Page Features

1. **Tab Filters**
   - Semua (All)
   - Super Admin
   - Admin
   - Verifikator
   - User
   - Shows count badge for each tab

2. **Status Filter**
   - Dropdown select: Semua Status, Aktif, Pending, Tidak Aktif

3. **Search**
   - Real-time search with 500ms debounce
   - Searches: name, email, department

4. **Statistics Cards**
   - Total Pengguna
   - Admin & Super Admin
   - Verifikator
   - Regular User

5. **User Table**
   - Nama (with role icon)
   - Email
   - Role (colored badge)
   - Status (colored badge)
   - Dinas/Info (department, application count, verified count)
   - Terdaftar (registration date)
   - Login Terakhir (last login date)
   - Aksi (Edit, Hapus)

## Models & Relations

### User Model
File: `app/Models/User.php`

New relation added:
```php
public function activityLogs()
{
    return $this->hasMany(ActivityLog::class);
}
```

Existing relations used:
- `dinas()` - BelongsTo Dinas
- `permitSubmissions()` - HasMany PermitSubmission
- `verifiedSubmissions()` - HasMany PermitSubmission (verified_by)

### UserResource
File: `app/Http/Resources/UserResource.php`

Enhanced with:
- `status` - Computed from email_verified_at
- `last_login` - From activity_logs
- `application_count` - For USER role
- `verified_count` - For VERIFIKATOR role

## Authorization

Endpoint requires:
- Authentication: `auth:sanctum`
- Role: `SUPERADMIN` or `ADMIN`

## Testing

1. **Seed Database**
   ```bash
   cd dpmptsp-api
   php artisan db:seed
   ```

2. **Start Backend**
   ```bash
   php artisan serve
   ```

3. **Start Frontend**
   ```bash
   cd dpmptsp-nextjs
   npm run dev
   ```

4. **Access Page**
   - Login as Admin/Superadmin
   - Navigate to: http://localhost:3000/admin/users/all

5. **Test Features**
   - Switch between role tabs
   - Use status filter dropdown
   - Search by name/email/department
   - Verify counts are accurate
   - Check last login dates

## Performance Notes

- Search is debounced (500ms) to reduce API calls
- Data is fetched on tab change and status filter change
- All filtering is done server-side for better performance
- No pagination yet (can be added if needed)

## Future Enhancements

1. Add pagination for large datasets
2. Implement Edit user functionality
3. Implement Delete user functionality
4. Add bulk actions (delete, export)
5. Add user detail modal/page
6. Add export to CSV/Excel functionality
7. Add user activity history view
