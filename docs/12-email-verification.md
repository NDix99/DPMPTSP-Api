# Email Verification Feature

## Overview
Fitur email verification memastikan bahwa user yang mendaftar memiliki akses ke email yang mereka gunakan untuk registrasi. User harus memverifikasi email mereka sebelum dapat login ke aplikasi.

## Backend Implementation

### 1. User Model
User model sekarang mengimplementasikan `MustVerifyEmail` interface:

```php
class User extends Authenticatable implements MustVerifyEmail
```

### 2. Custom Email Notification
`VerifyEmailNotification` mengirim link verifikasi yang mengarah ke frontend:

```php
protected function verificationUrl($notifiable)
{
    $frontendUrl = config('app.frontend_url', 'http://localhost:3000');
    $url = url('/api/email/verify/' . $notifiable->getKey() . '/' . sha1($notifiable->getEmailForVerification()));
    
    return $frontendUrl . '/verify-email?verify_url=' . urlencode($url);
}
```

### 3. API Endpoints

#### Register (Modified)
- **POST** `/api/register`
- Tidak lagi langsung memberikan token
- Mengirim email verifikasi setelah registrasi
- Response:
```json
{
  "message": "Registration successful! Please check your email to verify your account.",
  "user": { ... }
}
```

#### Login (Modified)
- **POST** `/api/login`
- Mengecek apakah email sudah diverifikasi
- Jika belum verified, return 403:
```json
{
  "message": "Please verify your email address before logging in.",
  "email_verified": false
}
```

#### Verify Email
- **GET** `/api/email/verify/{id}/{hash}`
- Memverifikasi email user
- Response:
```json
{
  "message": "Email verified successfully! You can now login."
}
```

#### Resend Verification Email
- **POST** `/api/email/resend`
- Body: `{ "email": "user@example.com" }`
- Mengirim ulang email verifikasi
- Response:
```json
{
  "message": "Verification email has been resent."
}
```

## Frontend Implementation

### 1. Register Flow
- User mengisi form registrasi
- Setelah submit, tampilkan pesan untuk cek email
- Tidak langsung login (berbeda dengan sebelumnya)

### 2. Email Verification Page
- Route: `/verify-email`
- Menerima parameter `verify_url` dari email
- Memanggil API verification endpoint
- Menampilkan status (loading, success, error)

### 3. Login Flow
- User mencoba login
- Jika email belum verified, tampilkan opsi untuk resend verification email
- Jika sudah verified, login berhasil

## Configuration

### Backend (.env)
```env
# Frontend URL for email links
FRONTEND_URL=http://localhost:3000

# Mail configuration
MAIL_MAILER=smtp
MAIL_HOST=mail.temankoding.com
MAIL_PORT=587
MAIL_USERNAME=hello@temankoding.com
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="hello@temankoding.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Frontend (.env)
```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
```

## User Flow

1. **Registration**
   - User mengisi form registrasi
   - System mengirim email verifikasi
   - User melihat pesan "Check Your Email"

2. **Email Verification**
   - User membuka email
   - Klik link verifikasi
   - Redirect ke `/verify-email` page
   - System memverifikasi email
   - Tampilkan success message

3. **Login**
   - User mencoba login
   - Jika email belum verified: tampilkan error + opsi resend
   - Jika email sudah verified: login berhasil

## Security Features

- Email verification link menggunakan signed URL dengan hash
- Link hanya valid untuk user yang sesuai
- Tidak bisa login sebelum email diverifikasi
- Opsi untuk resend verification email jika diperlukan

## Testing

### Manual Testing
1. Register user baru
2. Cek email untuk verification link
3. Klik link dan verify
4. Login dengan credentials yang baru dibuat

### Email Testing (Development)
Gunakan `MAIL_MAILER=log` untuk development, email akan tersimpan di `storage/logs/laravel.log`

## Troubleshooting

### Email tidak terkirim
- Cek konfigurasi SMTP di `.env`
- Pastikan `MAIL_MAILER=smtp` (bukan `log`)
- Cek `storage/logs/laravel.log` untuk error

### Verification link tidak bekerja
- Pastikan `FRONTEND_URL` di backend sesuai dengan URL frontend
- Cek apakah link expired atau sudah digunakan

### User tidak bisa login setelah verify
- Cek database: `email_verified_at` harus terisi
- Clear cache: `php artisan config:cache`
