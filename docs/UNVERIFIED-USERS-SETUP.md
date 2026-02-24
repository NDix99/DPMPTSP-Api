# Unverified Users Page Setup Guide

## Overview
Halaman `/admin/users/unverified` sudah diupdate untuk menggunakan data real dari backend API dengan fitur verifikasi manual dan pengiriman reminder.

## Backend API

### Endpoints

#### 1. Get Unverified Users
**GET /api/manage/users/unverified**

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
      "registered_at": "2024-02-15T10:30:00.000000Z",
      "days_pending": 5,
      "reminder_sent": 0
    }
  ],
  "stats": {
    "total": 10,
    "critical": 3,
    "warning": 4
  }
}
```

Stats Calculation:
- `total`: Total unverified users
- `critical`: Users with days_pending > 7
- `warning`: Users with days_pending between 3-7

#### 2. Verify User Manually
**POST /api/manage/users/{user}/verify-manually**

Marks a user's email as verified without requiring them to click the verification link.

Response:
```json
{
  "message": "Email berhasil diverifikasi secara manual.",
  "user": {
    "id": "1",
    "name": "John Doe",
    "email": "john@example.com",
    "email_verified_at": "2024-02-20T10:30:00.000000Z"
  }
}
```

#### 3. Send Verification Reminder
**POST /api/manage/users/{user}/send-reminder**

Sends a verification email reminder to a specific user.

Response:
```json
{
  "message": "Email reminder berhasil dikirim."
}
```

#### 4. Send Bulk Verification Reminder
**POST /api/manage/users/send-bulk-reminder**

Sends verification email reminders to all unverified users.

Response:
```json
{
  "message": "Email reminder berhasil dikirim ke 10 pengguna.",
  "count": 10
}
```

## Frontend Integration

### API Service
File: `src/lib/user.ts`

Functions:
```typescript
// Get unverified users
getUnverifiedUsers(search?: string): Promise<UnverifiedUsersResponse>

// Verify user manually
verifyUserManually(userId: string): Promise<{ message: string }>

// Send reminder to one user
sendVerificationReminder(userId: string): Promise<{ message: string }>

// Send reminder to all unverified users
sendBulkVerificationReminder(): Promise<{ message: string; count: number }>
```

### Page Features

1. **Statistics Cards**
   - Total Belum Verifikasi
   - Kritis (>7 hari) - Red badge
   - Peringatan (3-7 hari) - Yellow badge

2. **Search**
   - Real-time search with 500ms debounce
   - Searches: name, email

3. **Bulk Actions**
   - "Kirim Reminder Massal" button
   - Sends verification email to all unverified users
   - Shows loading state during sending

4. **User Table**
   - Nama
   - Email
   - Terdaftar (registration date)
   - Pending (days pending with color-coded badge)
   - Reminder (count of reminders sent)
   - Aksi:
     - Kirim Reminder (individual)
     - Verifikasi Manual

5. **Toast Notifications**
   - Success messages for actions
   - Error messages with details
   - Loading states for async operations

### Color-Coded Badges

Days Pending Badge Colors:
- Green: 0-2 days (new registrations)
- Yellow: 3-7 days (warning)
- Red: >7 days (critical)

## Controller Methods

### unverified()
- Fetches all users with `email_verified_at` = null
- Calculates `days_pending` from registration date
- Returns stats (total, critical, warning)
- Supports search by name/email

### verifyManually()
- Marks user's email as verified
- Uses Laravel's `markEmailAsVerified()` method
- Returns error if already verified

### sendReminder()
- Sends verification email to specific user
- Uses Laravel's `sendEmailVerificationNotification()` method
- Returns error if already verified

### sendBulkReminder()
- Loops through all unverified users
- Sends verification email to each
- Logs errors but continues processing
- Returns count of successful sends

## Email Notifications

Uses Laravel's built-in email verification system:
- Notification: `VerifyEmailNotification`
- Template: Customizable in notification class
- Link: Contains signed URL for verification

## Authorization

All endpoints require:
- Authentication: `auth:sanctum`
- Role: `SUPERADMIN` or `ADMIN`

## Testing

1. **Create Unverified Users**
   ```bash
   # In Laravel Tinker
   php artisan tinker
   
   User::factory()->create([
       'email_verified_at' => null
   ]);
   ```

2. **Start Backend**
   ```bash
   cd dpmptsp-api
   php artisan serve
   ```

3. **Configure Mail**
   In `.env`:
   ```
   MAIL_MAILER=log  # For testing, logs to storage/logs
   # Or use mailtrap/mailhog for actual email testing
   ```

4. **Start Frontend**
   ```bash
   cd dpmptsp-nextjs
   npm run dev
   ```

5. **Access Page**
   - Login as Admin/Superadmin
   - Navigate to: http://localhost:3000/admin/users/unverified

6. **Test Features**
   - View unverified users list
   - Check stats cards (total, critical, warning)
   - Search by name/email
   - Click "Kirim Reminder" for individual user
   - Click "Verifikasi Manual" to verify without email
   - Click "Kirim Reminder Massal" for bulk send
   - Check email logs in `storage/logs/laravel.log`

## Performance Notes

- Search is debounced (500ms) to reduce API calls
- Bulk reminder sends emails sequentially (not queued)
- For production, consider using Laravel Queues for bulk operations
- Days pending is calculated on-the-fly (not stored)

## Future Enhancements

1. **Queue Bulk Reminders**
   - Use Laravel Queues for better performance
   - Add progress tracking

2. **Track Reminder Count**
   - Store reminder count in database
   - Show last reminder sent date

3. **Auto-Reminder System**
   - Schedule automatic reminders after X days
   - Configurable reminder intervals

4. **Delete Old Unverified Users**
   - Auto-delete after X days without verification
   - Configurable retention period

5. **Verification Statistics**
   - Track verification rate
   - Show conversion funnel

6. **Custom Email Templates**
   - Allow admin to customize reminder emails
   - Support multiple languages

## Error Handling

The page handles various error scenarios:
- Network errors
- Already verified users
- Email sending failures
- Invalid user IDs

All errors show user-friendly toast notifications with appropriate messages.
