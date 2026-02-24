# 11. Password Reset Feature

## Overview

Fitur password reset memungkinkan user untuk mereset password mereka jika lupa. Sistem ini menggunakan Laravel's built-in password reset functionality dengan email notification dan token-based verification.

## Backend Implementation

### 1. AuthController Methods

**File**: `app/Http/Controllers/AuthController.php`

#### Forgot Password Method

```php
public function forgotPassword(Request $request)
{
    $request->validate([
        'email' => 'required|email',
    ]);

    // Check if user exists
    $user = User::where('email', $request->email)->first();
    
    if (!$user) {
        // Return success message even if user doesn't exist (security best practice)
        return response()->json([
            'message' => 'If your email exists in our system, you will receive a password reset link.'
        ]);
    }

    // Send password reset link
    $status = Password::sendResetLink(
        $request->only('email')
    );

    if ($status === Password::RESET_LINK_SENT) {
        return response()->json([
            'message' => 'Password reset link has been sent to your email.'
        ]);
    }

    return response()->json([
        'message' => 'Unable to send reset link. Please try again later.'
        ], 500);
}
```

**Key Features**:
- Email validation
- Security best practice: tidak mengungkapkan apakah email exists atau tidak
- Menggunakan Laravel's Password facade untuk send reset link
- Proper error handling

#### Reset Password Method

```php
public function resetPassword(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function (User $user, string $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();

            event(new PasswordReset($user));
        }
    );

    if ($status === Password::PASSWORD_RESET) {
        return response()->json([
            'message' => 'Your password has been reset successfully.'
        ]);
    }

    return response()->json([
        'message' => __($status)
    ], 400);
}
```

**Key Features**:
- Token, email, dan password validation
- Password confirmation check
- Hash password sebelum save
- Generate new remember token
- Fire PasswordReset event
- Proper error messages

### 2. API Routes

**File**: `routes/api.php`

```php
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
```

**Endpoints**:
- `POST /api/forgot-password` - Send reset link
- `POST /api/reset-password` - Reset password dengan token

### 3. Custom Password Reset Notification

**File**: `app/Notifications/ResetPasswordNotification.php`

```php
<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    public $token;
    public $email;

    public function __construct($token, $email)
    {
        $this->token = $token;
        $this->email = $email;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
        $resetUrl = $frontendUrl . '/reset-password?token=' . $this->token . '&email=' . urlencode($this->email);

        return (new MailMessage)
            ->subject('Reset Password Notification')
            ->line('You are receiving this email because we received a password reset request for your account.')
            ->action('Reset Password', $resetUrl)
            ->line('This password reset link will expire in 60 minutes.')
            ->line('If you did not request a password reset, no further action is required.');
    }
}
```

**Key Features**:
- Custom reset URL pointing ke frontend
- Token dan email sebagai query parameters
- Clear expiration message
- Professional email template

### 4. User Model Update

**File**: `app/Models/User.php`

```php
use App\Notifications\ResetPasswordNotification;

public function sendPasswordResetNotification($token)
{
    $this->notify(new ResetPasswordNotification($token, $this->email));
}
```

Override default notification untuk menggunakan custom notification.

### 5. Database Configuration

**Table**: `password_reset_tokens`

```php
Schema::create('password_reset_tokens', function (Blueprint $table) {
    $table->string('email')->primary();
    $table->string('token');
    $table->timestamp('created_at')->nullable();
});
```

**Config**: `config/auth.php`

```php
'passwords' => [
    'users' => [
        'provider' => 'users',
        'table' => 'password_reset_tokens',
        'expire' => 60, // Token expires in 60 minutes
        'throttle' => 60, // Throttle requests every 60 seconds
    ],
],
```

### 6. Environment Configuration

**File**: `.env`

```env
# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# Frontend URL for password reset links
FRONTEND_URL=http://localhost:3000
```

**Development Options**:
- `log` - Email ditulis ke log file
- `smtp` - Menggunakan SMTP server (Mailtrap, Gmail, etc.)
- `mailgun` - Menggunakan Mailgun service
- `ses` - Menggunakan Amazon SES

## Frontend Implementation

### 1. Auth Service Update

**File**: `src/lib/auth.ts`

```typescript
async forgotPassword(email: string): Promise<{ message: string }> {
  const response = await api.post('/forgot-password', { email });
  return response.data;
}

async resetPassword(
  token: string, 
  email: string, 
  password: string, 
  password_confirmation: string
): Promise<{ message: string }> {
  const response = await api.post('/reset-password', { 
    token, 
    email, 
    password, 
    password_confirmation 
  });
  return response.data;
}
```

### 2. Forgot Password Form

**File**: `src/components/forms/forgot-password-form.tsx`

**Features**:
- Email input dengan validation
- Loading state
- Success message dengan email icon
- Error handling
- Link back to login

**Validation Schema**:
```typescript
const forgotPasswordSchema = z.object({
  email: z.string().email('Invalid email address'),
});
```

### 3. Reset Password Form

**File**: `src/components/forms/reset-password-form.tsx`

**Features**:
- Password dan confirm password inputs
- Password visibility toggle
- Token dan email dari URL parameters
- Loading state
- Auto redirect ke login setelah success
- Error handling

**Validation Schema**:
```typescript
const resetPasswordSchema = z.object({
  password: z.string().min(8, 'Password must be at least 8 characters'),
  password_confirmation: z.string(),
}).refine((data) => data.password === data.password_confirmation, {
  message: "Passwords don't match",
  path: ["password_confirmation"],
});
```

### 4. Forgot Password Page

**File**: `src/app/forgot-password/page.tsx`

**Features**:
- Redirect authenticated users ke dashboard
- Loading state
- Centered layout dengan gradient background
- Responsive design

### 5. Reset Password Page

**File**: `src/app/reset-password/page.tsx`

**Features**:
- Extract token dan email dari URL query parameters
- Validate token dan email presence
- Show error jika token/email missing
- Redirect authenticated users ke dashboard
- Loading state
- Responsive design

### 6. Login Form Update

**File**: `src/components/forms/login-form.tsx`

Added "Forgot password?" link:

```tsx
<div className="flex items-center justify-between">
  <Label htmlFor="password">Password</Label>
  <Link 
    href="/forgot-password" 
    className="text-sm text-primary hover:underline"
  >
    Forgot password?
  </Link>
</div>
```

## User Flow

### Forgot Password Flow

1. User clicks "Forgot password?" di login page
2. User diarahkan ke `/forgot-password`
3. User memasukkan email address
4. System mengirim reset link ke email
5. User melihat success message
6. User check email dan click reset link

### Reset Password Flow

1. User clicks reset link dari email
2. User diarahkan ke `/reset-password?token=xxx&email=xxx`
3. System validates token dan email
4. User memasukkan new password
5. User confirms new password
6. System resets password
7. User diarahkan ke login page
8. User login dengan new password

## API Endpoints

### Forgot Password

**Endpoint**: `POST /api/forgot-password`

**Request Body**:
```json
{
  "email": "user@example.com"
}
```

**Response Success (200)**:
```json
{
  "message": "Password reset link has been sent to your email."
}
```

**Response Error (422)**:
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

### Reset Password

**Endpoint**: `POST /api/reset-password`

**Request Body**:
```json
{
  "token": "abc123...",
  "email": "user@example.com",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

**Response Success (200)**:
```json
{
  "message": "Your password has been reset successfully."
}
```

**Response Error (400)**:
```json
{
  "message": "This password reset token is invalid."
}
```

**Response Error (422)**:
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "password": ["The password must be at least 8 characters."],
    "password_confirmation": ["The password confirmation does not match."]
  }
}
```

## Security Features

### 1. Token Expiration

- Reset tokens expire setelah 60 minutes
- Expired tokens tidak bisa digunakan
- User harus request new reset link

### 2. Rate Limiting

```php
// Add to routes/api.php
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
});
```

Limits forgot password requests to 5 per minute.

### 3. Email Enumeration Prevention

System tidak mengungkapkan apakah email exists atau tidak:

```php
if (!$user) {
    return response()->json([
        'message' => 'If your email exists in our system, you will receive a password reset link.'
    ]);
}
```

### 4. Token Hashing

Laravel automatically hashes tokens di database untuk security.

### 5. Single Use Tokens

Setelah token digunakan untuk reset password, token dihapus dari database.

## Testing

### Manual Testing

1. **Test Forgot Password**:
   ```bash
   curl -X POST http://localhost:8000/api/forgot-password \
     -H "Content-Type: application/json" \
     -d '{"email":"user@example.com"}'
   ```

2. **Check Email** (jika menggunakan log mailer):
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Test Reset Password**:
   ```bash
   curl -X POST http://localhost:8000/api/reset-password \
     -H "Content-Type: application/json" \
     -d '{
       "token":"TOKEN_FROM_EMAIL",
       "email":"user@example.com",
       "password":"newpassword123",
       "password_confirmation":"newpassword123"
     }'
   ```

### Feature Tests

```php
// tests/Feature/PasswordResetTest.php
class PasswordResetTest extends TestCase
{
    public function test_user_can_request_password_reset()
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Password reset link has been sent to your email.'
                ]);
    }

    public function test_user_can_reset_password()
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $response = $this->postJson('/api/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Your password has been reset successfully.'
                ]);

        // Verify password was changed
        $this->assertTrue(Hash::check('newpassword123', $user->fresh()->password));
    }
}
```

## Email Configuration for Production

### Using Gmail SMTP

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**Note**: Use App Password, bukan regular password.

### Using Mailgun

```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.mailgun.org
MAILGUN_SECRET=your-mailgun-secret
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Using Amazon SES

```env
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Troubleshooting

### Email Not Sending

1. Check mail configuration di `.env`
2. Check log file: `storage/logs/laravel.log`
3. Verify SMTP credentials
4. Check firewall/port blocking

### Token Invalid Error

1. Check token expiration (default 60 minutes)
2. Verify token format di URL
3. Check database `password_reset_tokens` table
4. Ensure token hasn't been used already

### Frontend URL Not Working

1. Verify `FRONTEND_URL` di `.env`
2. Check notification class menggunakan correct URL
3. Test email link manually

## Best Practices

1. **Use HTTPS** di production untuk secure token transmission
2. **Set appropriate token expiration** (default 60 minutes)
3. **Implement rate limiting** untuk prevent abuse
4. **Log password reset attempts** untuk security monitoring
5. **Use professional email templates** untuk better UX
6. **Test email delivery** sebelum production deployment
7. **Monitor failed reset attempts** untuk detect attacks
8. **Clear old tokens** periodically dari database

## Next Steps

- Implement email verification untuk new users
- Add two-factor authentication
- Implement account lockout setelah failed attempts
- Add password strength meter
- Implement password history untuk prevent reuse
