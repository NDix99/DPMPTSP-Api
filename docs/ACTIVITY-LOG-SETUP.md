# Activity Log System Setup Guide

## Overview
Sistem activity log yang terintegrasi untuk tracking semua aktivitas user di sistem. Sudah diimplementasikan dengan data real dari backend API dengan fitur filter, search, dan pagination.

## Backend API

### Controller
File: `app/Http/Controllers/Api/ActivityLogController.php`

### Endpoints

#### 1. Get All Activity Logs (Admin Only)
**GET /api/activity-logs**

Query Parameters:
- `type` (optional): Filter by type (all, login, logout, create, update, delete)
- `search` (optional): Search by user name, email, or description
- `date_from` (optional): Filter from date (YYYY-MM-DD)
- `date_to` (optional): Filter to date (YYYY-MM-DD)
- `per_page` (optional): Items per page (default: 50)
- `page` (optional): Page number (default: 1)

Response:
```json
{
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "type": "login",
      "description": "User logged in",
      "ip_address": "192.168.1.100",
      "user_agent": "Mozilla/5.0...",
      "device_type": "desktop",
      "browser": "Chrome",
      "platform": "Windows",
      "location": "Jakarta, Indonesia",
      "is_suspicious": false,
      "metadata": {},
      "created_at": "2024-02-20T10:30:00.000000Z",
      "updated_at": "2024-02-20T10:30:00.000000Z",
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com",
        "role": "USER"
      }
    }
  ],
  "pagination": {
    "current_page": 1,
    "per_page": 50,
    "total": 150,
    "last_page": 3
  },
  "stats": {
    "total": 150,
    "login": 80,
    "logout": 40,
    "create": 15,
    "update": 10,
    "delete": 5
  }
}
```

#### 2. Get My Activity Logs
**GET /api/activity-logs/my-logs**

Query Parameters:
- `limit` (optional): Number of logs to return (default: 50)

Response:
```json
{
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "type": "login",
      "description": "User logged in",
      "ip_address": "192.168.1.100",
      "created_at": "2024-02-20T10:30:00.000000Z"
    }
  ]
}
```

#### 3. Get Suspicious Activities (Admin Only)
**GET /api/activity-logs/suspicious**

Query Parameters:
- `limit` (optional): Number of logs to return (default: 100)

Response:
```json
{
  "data": [
    {
      "id": 1,
      "user_id": 1,
      "type": "login",
      "description": "Failed login attempt",
      "ip_address": "192.168.1.100",
      "is_suspicious": true,
      "created_at": "2024-02-20T10:30:00.000000Z"
    }
  ]
}
```

#### 4. Get Activity Statistics (Admin Only)
**GET /api/activity-logs/stats**

Query Parameters:
- `days` (optional): Number of days to analyze (default: 7)

Response:
```json
{
  "total_activities": 150,
  "login_count": 80,
  "logout_count": 40,
  "create_count": 15,
  "update_count": 10,
  "delete_count": 5,
  "suspicious_count": 3,
  "unique_users": 25,
  "top_users": [
    {
      "user_id": 1,
      "name": "John Doe",
      "activity_count": 45
    }
  ]
}
```

## Frontend Integration

### API Service
File: `src/lib/activity-log.ts`

Functions:
```typescript
// Get all activity logs with filters
getActivityLogs(params?: {
  type?: string;
  search?: string;
  date_from?: string;
  date_to?: string;
  per_page?: number;
  page?: number;
}): Promise<ActivityLogsResponse>

// Get current user's logs
getMyActivityLogs(limit?: number): Promise<{ data: ActivityLog[] }>

// Get suspicious activities
getSuspiciousActivities(limit?: number): Promise<{ data: ActivityLog[] }>

// Get statistics
getActivityStats(days?: number): Promise<any>
```

### Page Features
File: `src/app/(admin)/admin/users/activity-log/page.tsx`

1. **Statistics Cards**
   - Total Aktivitas
   - Login (green)
   - Create/Update (blue)
   - Delete (red)

2. **Filters**
   - Type filter dropdown (all, login, logout, create, update, delete)
   - Search by user name, email, or description
   - Real-time search with 500ms debounce

3. **Activity Table**
   - Waktu (timestamp)
   - Pengguna (user name with icon)
   - Tipe (colored badge)
   - Aksi (action with icon)
   - Deskripsi (description)
   - IP Address (code format)

4. **Pagination**
   - Previous/Next buttons
   - Current page indicator
   - Disabled state for first/last page

5. **Type Badges**
   - Login: Green
   - Logout: Gray
   - Create: Blue
   - Update: Yellow
   - Delete: Red

## Activity Log Model

File: `app/Models/ActivityLog.php`

Fields:
- `user_id`: Foreign key to users table
- `type`: Activity type (login, logout, create, update, delete)
- `description`: Human-readable description
- `ip_address`: User's IP address
- `user_agent`: Browser user agent
- `device_type`: desktop, mobile, tablet
- `browser`: Chrome, Firefox, Safari, etc.
- `platform`: Windows, macOS, Linux, iOS, Android
- `location`: City, Country
- `is_suspicious`: Boolean flag for suspicious activities
- `metadata`: JSON field for additional data

Relations:
- `user()`: BelongsTo User

Scopes:
- `suspicious()`: Filter suspicious activities
- `forUser($userId)`: Filter by user
- `ofType($type)`: Filter by type
- `dateRange($start, $end)`: Filter by date range

## Activity Log Service

File: `app/Services/ActivityLogService.php`

Methods:
- `logLogin($user, $request)`: Log successful login
- `logLogout($user, $request)`: Log logout
- `logFailedLogin($email, $request)`: Log failed login attempt
- `getUserLogs($userId, $limit)`: Get user's activity logs
- `getSuspiciousActivities($limit)`: Get suspicious activities
- `getStats($days)`: Get activity statistics

## Automatic Logging

Activity logs are automatically created for:

1. **Authentication Events**
   - Login (successful)
   - Logout
   - Failed login attempts

2. **User Management**
   - User creation
   - User updates
   - User deletion
   - User blocking/unblocking

3. **Permit Management**
   - Permit submission
   - Permit verification
   - Permit approval
   - Document upload

## Suspicious Activity Detection

Activities are marked as suspicious when:
- Multiple failed login attempts from same IP
- Login from unusual location
- Rapid succession of actions
- Access to unauthorized resources
- Unusual time of access (e.g., 3 AM)

## Usage Examples

### Log Custom Activity
```php
use App\Services\ActivityLogService;

$activityLogService = app(ActivityLogService::class);

// Log custom activity
ActivityLog::create([
    'user_id' => auth()->id(),
    'type' => 'update',
    'description' => 'Updated user profile',
    'ip_address' => request()->ip(),
    'user_agent' => request()->userAgent(),
    'device_type' => 'desktop',
    'browser' => 'Chrome',
    'platform' => 'Windows',
    'location' => 'Jakarta, Indonesia',
    'is_suspicious' => false,
    'metadata' => [
        'changes' => ['name', 'email'],
    ],
]);
```

### Query Activity Logs
```php
// Get all login activities
$logins = ActivityLog::where('type', 'login')->get();

// Get suspicious activities
$suspicious = ActivityLog::suspicious()->get();

// Get user's activities
$userLogs = ActivityLog::forUser($userId)->get();

// Get activities in date range
$logs = ActivityLog::dateRange('2024-02-01', '2024-02-28')->get();
```

## Testing

### 1. Generate Test Data
```bash
# Run ActivityLogSeeder
php artisan db:seed --class=ActivityLogSeeder
```

### 2. Test API Endpoints
```bash
# Get all logs
curl -X GET http://localhost:8000/api/activity-logs \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN"

# Filter by type
curl -X GET "http://localhost:8000/api/activity-logs?type=login" \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN"

# Search
curl -X GET "http://localhost:8000/api/activity-logs?search=john" \
  -H "Authorization: Bearer YOUR_ADMIN_TOKEN"

# Get my logs
curl -X GET http://localhost:8000/api/activity-logs/my-logs \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 3. Test Frontend
1. Start backend: `php artisan serve`
2. Start frontend: `npm run dev`
3. Login as Admin
4. Navigate to: http://localhost:3000/admin/users/activity-log
5. Test filters, search, and pagination

## Performance Optimization

### Database Indexes
```sql
-- Add indexes for better query performance
CREATE INDEX idx_activity_logs_user_id ON activity_logs(user_id);
CREATE INDEX idx_activity_logs_type ON activity_logs(type);
CREATE INDEX idx_activity_logs_created_at ON activity_logs(created_at);
CREATE INDEX idx_activity_logs_is_suspicious ON activity_logs(is_suspicious);
```

### Cleanup Old Logs
```php
// Delete logs older than 90 days
ActivityLog::where('created_at', '<', now()->subDays(90))->delete();

// Or create a scheduled command
// app/Console/Commands/CleanupActivityLogs.php
```

## Monitoring Queries

### Most Active Users
```sql
SELECT 
    u.name,
    u.email,
    COUNT(al.id) as activity_count
FROM users u
JOIN activity_logs al ON u.id = al.user_id
WHERE al.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY u.id
ORDER BY activity_count DESC
LIMIT 10;
```

### Suspicious Activities
```sql
SELECT 
    al.*,
    u.name,
    u.email
FROM activity_logs al
JOIN users u ON al.user_id = u.id
WHERE al.is_suspicious = 1
ORDER BY al.created_at DESC;
```

### Failed Login Attempts
```sql
SELECT 
    ip_address,
    COUNT(*) as attempt_count,
    MAX(created_at) as last_attempt
FROM activity_logs
WHERE type = 'login' 
  AND description LIKE '%failed%'
  AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
GROUP BY ip_address
HAVING attempt_count >= 5;
```

## Future Enhancements

1. **Real-time Updates**
   - WebSocket integration
   - Live activity feed

2. **Advanced Filtering**
   - Date range picker
   - Multiple type selection
   - User role filter

3. **Export Functionality**
   - Export to CSV
   - Export to PDF
   - Email reports

4. **Visualization**
   - Activity timeline
   - Heatmap by hour/day
   - Geographic map

5. **Alerts**
   - Email alerts for suspicious activities
   - Slack/Discord notifications
   - Threshold-based alerts

6. **Retention Policy**
   - Automatic cleanup of old logs
   - Archiving to cold storage
   - Configurable retention period

## Security Considerations

1. **Access Control**
   - Only admins can view all logs
   - Users can only view their own logs
   - Sensitive data is masked

2. **Data Privacy**
   - IP addresses are stored but can be anonymized
   - User agents are stored for security purposes
   - Metadata should not contain sensitive information

3. **Audit Trail**
   - Activity logs themselves are immutable
   - No deletion of logs (only archiving)
   - Tampering detection

## Troubleshooting

### Logs Not Appearing
- Check ActivityLogService is being called
- Verify database connection
- Check user permissions

### Performance Issues
- Add database indexes
- Implement pagination
- Archive old logs
- Use caching for stats

### Missing User Information
- Check user relation is loaded
- Verify user still exists
- Handle deleted users gracefully
