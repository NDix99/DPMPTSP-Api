# Database Backup System Setup Guide

## Overview
This document describes the database backup system that allows administrators to create, manage, download, and restore database backups for the user data.

## Features

### 1. Backup Management
- **Create Backup**: Manual backup creation on-demand
- **List Backups**: View all available backups with details
- **Download Backup**: Download backup files (.sql)
- **Delete Backup**: Remove old or unnecessary backups
- **Restore Backup**: Restore database from backup file
- **Statistics**: View backup statistics and metrics

### 2. Backup Types
- **Manual Backup**: Created by admin on-demand
- **Auto Backup**: Scheduled automatic backups (can be configured via cron)

### 3. Supported Databases
- **MySQL**: Full database dump using mysqldump
- **SQLite**: SQL export with schema and data

## Backend Implementation

### Controller
**File**: `app/Http/Controllers/Api/BackupController.php`

Methods:
- `index()` - Get list of all backups
- `statistics()` - Get backup statistics
- `create(Request $request)` - Create new backup
- `download($filename)` - Download backup file
- `destroy($filename)` - Delete backup file
- `restore(Request $request, $filename)` - Restore database from backup

### Backup Storage
**Location**: `storage/app/backups/database/`

File naming convention:
- Manual: `backup_users_YYYYMMDD_HHMMSS.sql`
- Auto: `backup_users_YYYYMMDD_000000.sql`

### Routes
**File**: `routes/api.php`

```php
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN'])
    ->prefix('backups')
    ->group(function () {
        Route::get('/', [BackupController::class, 'index']);
        Route::get('/statistics', [BackupController::class, 'statistics']);
        Route::post('/create', [BackupController::class, 'create']);
        Route::get('/download/{filename}', [BackupController::class, 'download']);
        Route::delete('/{filename}', [BackupController::class, 'destroy']);
        Route::post('/restore/{filename}', [BackupController::class, 'restore']);
    });
```

## Frontend Implementation

### Page
**File**: `src/app/(admin)/admin/users/backup/page.tsx`

Features:
- Real-time backup list from API
- Statistics cards (total backups, size, auto backup count, success rate)
- Create backup with progress indicator
- Download backup files
- Restore database with confirmation dialog
- Delete backup with confirmation dialog
- Loading states and error handling
- Toast notifications

### API Functions
**File**: `src/lib/backup.ts`

Functions:
- `getBackups()` - Fetch all backups
- `getBackupStatistics()` - Fetch backup statistics
- `createBackup(type)` - Create new backup
- `downloadBackup(filename)` - Download backup file
- `deleteBackup(filename)` - Delete backup file
- `restoreBackup(filename)` - Restore database from backup
- `downloadBlob(blob, filename)` - Helper for file download

## API Endpoints

### 1. Get Backups List
```
GET /api/backups
```

Response:
```json
{
  "success": true,
  "data": [
    {
      "id": "backup_users_20240220_103000.sql",
      "name": "backup_users_20240220_103000.sql",
      "size": "45.2 MB",
      "size_bytes": 47400000,
      "created_at": "2024-02-20T10:30:00.000Z",
      "type": "manual",
      "status": "success",
      "path": "backups/database/backup_users_20240220_103000.sql"
    }
  ]
}
```

### 2. Get Backup Statistics
```
GET /api/backups/statistics
```

Response:
```json
{
  "success": true,
  "data": {
    "total_backups": 10,
    "total_size": "450.5 MB",
    "total_size_bytes": 472400000,
    "auto_backup_count": 7,
    "manual_backup_count": 3,
    "success_count": 10,
    "success_rate": 100
  }
}
```

### 3. Create Backup
```
POST /api/backups/create
```

Request Body:
```json
{
  "type": "manual"
}
```

Response:
```json
{
  "success": true,
  "message": "Backup created successfully",
  "data": {
    "filename": "backup_users_20240220_103000.sql",
    "size": "45.2 MB",
    "created_at": "2024-02-20T10:30:00.000Z"
  }
}
```

### 4. Download Backup
```
GET /api/backups/download/{filename}
```

Response: Binary file download

### 5. Delete Backup
```
DELETE /api/backups/{filename}
```

Response:
```json
{
  "success": true,
  "message": "Backup deleted successfully"
}
```

### 6. Restore Backup
```
POST /api/backups/restore/{filename}
```

Response:
```json
{
  "success": true,
  "message": "Database restored successfully"
}
```

## Database Configuration

### MySQL Backup
Requires mysqldump command available in system PATH.

Configuration in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### SQLite Backup
Uses PHP SQLite3 extension for backup.

Configuration in `.env`:
```env
DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database.sqlite
```

## Automatic Backup Setup

### Using Laravel Scheduler

1. Add to `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    // Daily backup at midnight
    $schedule->call(function () {
        app(\App\Http\Controllers\Api\BackupController::class)->create(
            new \Illuminate\Http\Request(['type' => 'auto'])
        );
    })->daily();
}
```

2. Add cron entry:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### Using System Cron

Create a cron job:
```bash
0 0 * * * curl -X POST http://your-domain/api/backups/create -H "Authorization: Bearer YOUR_TOKEN" -d "type=auto"
```

## Security

### Authorization
- Only SUPERADMIN and ADMIN roles can access backup endpoints
- Middleware: `auth:sanctum` and `role:SUPERADMIN,ADMIN`

### File Security
- Backups stored in `storage/app` (not publicly accessible)
- Download requires authentication
- Restore requires confirmation

### Best Practices
- Regular backup schedule (daily recommended)
- Keep multiple backup versions
- Test restore process regularly
- Monitor backup storage space
- Implement retention policy (delete old backups)

## Storage Management

### Retention Policy
Recommended: Keep backups for 30 days

Implementation example:
```php
// Delete backups older than 30 days
$files = Storage::disk('local')->files('backups/database');
foreach ($files as $file) {
    $lastModified = Storage::disk('local')->lastModified($file);
    if (Carbon::createFromTimestamp($lastModified)->addDays(30)->isPast()) {
        Storage::disk('local')->delete($file);
    }
}
```

### Disk Space Monitoring
Monitor available disk space regularly:
```bash
df -h /path/to/storage
```

## Usage Examples

### Create Manual Backup
```typescript
const result = await createBackup('manual');
console.log(result.message); // "Backup created successfully"
```

### Download Backup
```typescript
const blob = await downloadBackup('backup_users_20240220_103000.sql');
downloadBlob(blob, 'backup_users_20240220_103000.sql');
```

### Restore Backup
```typescript
const result = await restoreBackup('backup_users_20240220_103000.sql');
console.log(result.message); // "Database restored successfully"
```

### Delete Backup
```typescript
const result = await deleteBackup('backup_users_20240220_103000.sql');
console.log(result.message); // "Backup deleted successfully"
```

## Troubleshooting

### Common Issues

1. **mysqldump not found**
   - Install MySQL client tools
   - Add mysqldump to system PATH
   - Verify: `which mysqldump`

2. **Permission denied**
   - Check storage directory permissions: `chmod -R 775 storage`
   - Check ownership: `chown -R www-data:www-data storage`

3. **Backup file too large**
   - Increase PHP memory limit in `php.ini`
   - Increase max execution time
   - Consider compression

4. **Restore fails**
   - Check database credentials
   - Verify backup file integrity
   - Check database user permissions
   - Review error logs

5. **Storage full**
   - Implement retention policy
   - Delete old backups
   - Increase disk space
   - Use external storage (S3, etc.)

## Testing

### Manual Testing
1. Login as admin
2. Navigate to /admin/users/backup
3. Click "Backup Sekarang"
4. Verify backup appears in list
5. Download backup file
6. Verify file content
7. Test restore (use test database!)
8. Test delete backup

### Test Cases
- Create manual backup
- Create auto backup
- Download backup file
- Restore from backup
- Delete backup
- View statistics
- Handle errors gracefully
- Test with MySQL
- Test with SQLite

## Future Enhancements

- Backup compression (gzip)
- External storage support (S3, FTP)
- Backup encryption
- Incremental backups
- Backup verification
- Email notifications
- Backup scheduling UI
- Multi-database backup
- Backup comparison tool
- Automated retention policy

## Dependencies

### Backend
- Laravel 11.x
- PHP 8.2+
- MySQL client tools (for MySQL)
- SQLite3 extension (for SQLite)

### Frontend
- React 18.x
- Next.js 14.x
- TypeScript
- Shadcn UI components

## Notes

- Always test restore process in development first
- Keep backups in multiple locations
- Monitor backup success/failure
- Document restore procedures
- Train team on backup/restore process
- Regular backup audits
- Disaster recovery plan
