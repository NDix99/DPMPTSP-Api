# User Reports Setup Guide

## Overview
This document describes the user reports system that allows administrators to generate professional PDF and Excel reports for user data, activity logs, growth analysis, and verification status.

## Features

### 1. User Summary Report
- **Description**: Comprehensive report of all users with statistics
- **Formats**: PDF, Excel
- **Filters**: Date range (from/to)
- **Contents**:
  - Total users, active, inactive, blocked statistics
  - Distribution by role (Superadmin, Admin, Verifikator, User)
  - Complete user list with details
  - Professional styling with colored headers

### 2. Activity Log Report
- **Description**: Detailed activity log history
- **Formats**: PDF, Excel (landscape)
- **Filters**: Date range, activity type (login, logout, create, update, delete)
- **Contents**:
  - Activity statistics by type
  - Detailed log entries with timestamp, user, action, IP address
  - Type badges with color coding

### 3. User Growth Report
- **Description**: User growth analysis over time
- **Formats**: PDF, Excel
- **Filters**: Number of months (3, 6, 12)
- **Contents**:
  - Monthly growth data
  - Total users and new users per month
  - Growth percentage indicators
  - Summary statistics

### 4. Verification Status Report
- **Description**: User email verification status
- **Formats**: PDF, Excel
- **Filters**: None (all users)
- **Contents**:
  - Verification statistics and rate
  - Verified users list
  - Unverified users list
  - Separate sections for each status

## Backend Implementation

### Controller
**File**: `app/Http/Controllers/Api/UserReportController.php`

Methods:
- `userSummary(Request $request)` - Generate user summary report
- `activityLog(Request $request)` - Generate activity log report
- `userGrowth(Request $request)` - Generate user growth report
- `verificationStatus(Request $request)` - Generate verification status report

### Excel Exports
**Directory**: `app/Exports/`

Files:
- `UserSummaryExport.php` - Blue themed headers
- `ActivityLogExport.php` - Green themed headers
- `UserGrowthExport.php` - Purple themed headers
- `VerificationStatusExport.php` - Orange themed headers

All exports include:
- Professional styling with colored headers
- Borders and proper alignment
- Custom column widths
- Center alignment for specific columns

### PDF Templates
**Directory**: `resources/views/reports/`

Files:
- `user-summary.blade.php` - Portrait, blue theme
- `activity-log.blade.php` - Landscape, green theme
- `user-growth.blade.php` - Portrait, purple theme
- `verification-status.blade.php` - Portrait, orange theme

All templates include:
- Professional header with logo area
- Info section with report parameters
- Statistics cards
- Styled tables with alternating rows
- Footer with system information

### Routes
**File**: `routes/api.php`

```php
Route::middleware(['auth:sanctum', 'role:SUPERADMIN,ADMIN'])
    ->prefix('reports/users')
    ->group(function () {
        Route::get('/user-summary', [UserReportController::class, 'userSummary']);
        Route::get('/activity-log', [UserReportController::class, 'activityLog']);
        Route::get('/user-growth', [UserReportController::class, 'userGrowth']);
        Route::get('/verification-status', [UserReportController::class, 'verificationStatus']);
    });
```

## Frontend Implementation

### Page
**File**: `src/app/(admin)/admin/users/reports/page.tsx`

Features:
- Report type selection
- Dynamic filters based on report type
- Format selection (PDF/Excel)
- Generate button with loading state
- Available reports cards
- Toast notifications for success/error

### API Functions
**File**: `src/lib/user.ts`

Functions:
- `generateUserSummaryReport(format, dateFrom?, dateTo?)`
- `generateActivityLogReport(format, dateFrom?, dateTo?, type?)`
- `generateUserGrowthReport(format, months)`
- `generateVerificationStatusReport(format)`
- `downloadBlob(blob, filename)` - Helper for file download

## API Endpoints

### 1. User Summary Report
```
GET /api/reports/users/user-summary
```

Query Parameters:
- `format` (required): "pdf" or "excel"
- `date_from` (optional): Start date (YYYY-MM-DD)
- `date_to` (optional): End date (YYYY-MM-DD)

Response: Binary file download

### 2. Activity Log Report
```
GET /api/reports/users/activity-log
```

Query Parameters:
- `format` (required): "pdf" or "excel"
- `date_from` (optional): Start date (YYYY-MM-DD)
- `date_to` (optional): End date (YYYY-MM-DD)
- `type` (optional): "login", "logout", "create", "update", "delete", "all"

Response: Binary file download

### 3. User Growth Report
```
GET /api/reports/users/user-growth
```

Query Parameters:
- `format` (required): "pdf" or "excel"
- `months` (optional): Number of months (default: 6)

Response: Binary file download

### 4. Verification Status Report
```
GET /api/reports/users/verification-status
```

Query Parameters:
- `format` (required): "pdf" or "excel"

Response: Binary file download

## Usage Examples

### Generate PDF User Summary
```typescript
const blob = await generateUserSummaryReport('pdf', '2024-01-01', '2024-12-31');
downloadBlob(blob, 'user-summary-2024.pdf');
```

### Generate Excel Activity Log
```typescript
const blob = await generateActivityLogReport('excel', '2024-02-01', '2024-02-29', 'login');
downloadBlob(blob, 'activity-log-feb-2024.xlsx');
```

### Generate User Growth Report
```typescript
const blob = await generateUserGrowthReport('pdf', 12);
downloadBlob(blob, 'user-growth-12-months.pdf');
```

## Styling Guidelines

### Excel Styling
- Header row: Colored background, white text, bold, centered
- Data rows: Borders, alternating background colors
- Column widths: Optimized for content
- Alignment: Center for numbers and status, left for text

### PDF Styling
- Header: Centered, colored border bottom
- Info section: Light background, colored left border
- Statistics cards: Grid layout with colored backgrounds
- Tables: Colored headers, alternating row colors
- Footer: Centered, small text

## Security

### Authorization
- Only SUPERADMIN and ADMIN roles can access reports
- Middleware: `auth:sanctum` and `role:SUPERADMIN,ADMIN`

### Data Privacy
- Reports include sensitive user information
- Ensure proper access control
- Consider data retention policies

## Testing

### Manual Testing
1. Login as admin
2. Navigate to /admin/users/reports
3. Select report type
4. Configure filters
5. Select format
6. Click "Generate Laporan"
7. Verify file download
8. Open file and check content

### Test Cases
- Generate each report type in both formats
- Test with different date ranges
- Test with different activity types
- Test with different month periods
- Verify statistics accuracy
- Check styling and formatting

## Troubleshooting

### Common Issues

1. **PDF not generating**
   - Check dompdf installation: `composer require barryvdh/laravel-dompdf`
   - Verify view files exist in `resources/views/reports/`

2. **Excel not generating**
   - Check maatwebsite/excel installation: `composer require maatwebsite/excel`
   - Verify export classes exist in `app/Exports/`

3. **File not downloading**
   - Check browser console for errors
   - Verify API response type is 'blob'
   - Check CORS settings

4. **Empty data**
   - Verify database has data
   - Check date range filters
   - Verify user has proper permissions

## Future Enhancements

- Add CSV export format
- Add email delivery option
- Add scheduled report generation
- Add report templates customization
- Add more chart visualizations
- Add report history tracking
- Add batch report generation
