# Email Troubleshooting Guide

## SSL Certificate Verification Failed

### Error Message
```
Unable to connect with STARTTLS: stream_socket_enable_crypto(): SSL operation failed with code 1. 
OpenSSL Error messages: error:1416F086:SSL routines:tls_process_server_certificate:certificate verify failed
```

### Penyebab
Error ini terjadi karena:
1. SSL certificate dari mail server tidak valid atau self-signed
2. PHP tidak bisa memverifikasi certificate chain
3. Certificate authority (CA) tidak dikenali oleh sistem

### Solusi

#### Solusi 1: Disable SSL Verification (Development/Testing Only)

**⚠️ WARNING: Jangan gunakan di production karena tidak aman!**

Tambahkan di `.env`:
```env
MAIL_VERIFY_PEER=false
```

Kemudian jalankan:
```bash
php artisan config:cache
```

#### Solusi 2: Update CA Certificates (Recommended untuk Production)

**Untuk Ubuntu/Debian:**
```bash
sudo apt-get update
sudo apt-get install ca-certificates
sudo update-ca-certificates
```

**Untuk CentOS/RHEL:**
```bash
sudo yum install ca-certificates
sudo update-ca-trust
```

#### Solusi 3: Gunakan Port 465 dengan SSL

Ubah konfigurasi di `.env`:
```env
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_VERIFY_PEER=true
```

#### Solusi 4: Specify CA Bundle Path

Jika Anda memiliki CA bundle file, tambahkan di `config/mail.php`:

```php
'smtp' => [
    'transport' => 'smtp',
    'host' => env('MAIL_HOST', '127.0.0.1'),
    'port' => env('MAIL_PORT', 587),
    'encryption' => env('MAIL_ENCRYPTION', 'tls'),
    'username' => env('MAIL_USERNAME'),
    'password' => env('MAIL_PASSWORD'),
    'timeout' => null,
    'verify_peer' => env('MAIL_VERIFY_PEER', true),
    'stream' => [
        'ssl' => [
            'cafile' => '/path/to/cacert.pem',
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ],
],
```

## Testing Email Configuration

### Test dengan Artisan Tinker

```bash
php artisan tinker
```

```php
Mail::raw('Test email', function ($message) {
    $message->to('test@example.com')
            ->subject('Test Email');
});
```

### Test dengan Custom Command

Buat file `app/Console/Commands/TestEmail.php`:

```php
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    protected $signature = 'email:test {email}';
    protected $description = 'Send test email';

    public function handle()
    {
        $email = $this->argument('email');
        
        try {
            Mail::raw('This is a test email from Laravel', function ($message) use ($email) {
                $message->to($email)
                        ->subject('Test Email');
            });
            
            $this->info('Email sent successfully to ' . $email);
        } catch (\Exception $e) {
            $this->error('Failed to send email: ' . $e->getMessage());
        }
    }
}
```

Jalankan:
```bash
php artisan email:test your@email.com
```

## Common Issues

### 1. Connection Timeout

**Error:** `Connection could not be established with host`

**Solusi:**
- Pastikan firewall tidak memblokir port 587/465
- Cek apakah mail server accessible dari server Anda
- Gunakan `telnet mail.temankoding.com 587` untuk test koneksi

### 2. Authentication Failed

**Error:** `Failed to authenticate on SMTP server`

**Solusi:**
- Verifikasi username dan password benar
- Pastikan akun email tidak terkunci
- Cek apakah perlu enable "Less secure app access" (untuk Gmail)

### 3. Rate Limiting

**Error:** `Too many emails sent`

**Solusi:**
- Implementasi queue untuk email
- Gunakan throttling
- Upgrade mail service plan

## Best Practices

### 1. Use Queue for Emails

```php
// app/Notifications/VerifyEmailNotification.php
public function via($notifiable)
{
    return ['mail'];
}

// Implement ShouldQueue
class VerifyEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;
}
```

### 2. Configure Queue Worker

```bash
php artisan queue:work --tries=3
```

### 3. Monitor Email Logs

```php
// config/mail.php
'log' => [
    'transport' => 'log',
    'channel' => env('MAIL_LOG_CHANNEL', 'stack'),
],
```

### 4. Use Failover Mailer

```php
'failover' => [
    'transport' => 'failover',
    'mailers' => [
        'smtp',
        'log',
    ],
    'retry_after' => 60,
],
```

## Production Checklist

- [ ] SSL verification enabled (`MAIL_VERIFY_PEER=true`)
- [ ] Valid SSL certificate on mail server
- [ ] CA certificates updated on server
- [ ] Email queue configured
- [ ] Rate limiting implemented
- [ ] Error monitoring setup
- [ ] Backup mail service configured
- [ ] SPF and DKIM records configured
- [ ] Test email sending before deployment

## Environment-Specific Configuration

### Development
```env
MAIL_MAILER=log
MAIL_VERIFY_PEER=false
```

### Staging
```env
MAIL_MAILER=smtp
MAIL_VERIFY_PEER=false
MAIL_HOST=staging-mail.example.com
```

### Production
```env
MAIL_MAILER=smtp
MAIL_VERIFY_PEER=true
MAIL_HOST=mail.temankoding.com
MAIL_PORT=587
MAIL_ENCRYPTION=tls
```

## Debugging Tips

### Enable Debug Mode

```env
APP_DEBUG=true
LOG_LEVEL=debug
```

### Check Laravel Logs

```bash
tail -f storage/logs/laravel.log
```

### Test SMTP Connection

```bash
# Test dengan telnet
telnet mail.temankoding.com 587

# Test dengan openssl
openssl s_client -connect mail.temankoding.com:587 -starttls smtp
```

### Verify SSL Certificate

```bash
openssl s_client -connect mail.temankoding.com:587 -starttls smtp -showcerts
```

## Support

Jika masih mengalami masalah:
1. Cek dokumentasi mail provider Anda
2. Hubungi hosting support
3. Periksa firewall dan security group settings
4. Verifikasi DNS records (MX, SPF, DKIM)

---

**Note:** Selalu gunakan `MAIL_VERIFY_PEER=true` di production untuk keamanan. Disable SSL verification hanya untuk development/testing.
