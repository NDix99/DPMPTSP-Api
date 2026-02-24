# Quick Fix: Email SSL Certificate Error

## Error
```
Unable to connect with STARTTLS: stream_socket_enable_crypto(): SSL operation failed with code 1.
OpenSSL Error messages: error:1416F086:SSL routines:tls_process_server_certificate:certificate verify failed
```

## Quick Solution (Bypass SSL Verification)

### Step 1: Update `.env` file

Add these lines to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=mail.temankoding.com
MAIL_PORT=587
MAIL_USERNAME=hello@temankoding.com
MAIL_PASSWORD=your_actual_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="hello@temankoding.com"
MAIL_FROM_NAME="${APP_NAME}"

# Bypass SSL verification
MAIL_VERIFY_PEER=false
MAIL_VERIFY_PEER_NAME=false
MAIL_ALLOW_SELF_SIGNED=true
```

### Step 2: Clear config cache

```bash
php artisan config:clear
php artisan config:cache
```

### Step 3: Test

Try registering a new user or sending a test email.

## Alternative: Use Port 465 with SSL

If the above doesn't work, try:

```env
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_VERIFY_PEER=false
MAIL_VERIFY_PEER_NAME=false
```

Then clear cache again:
```bash
php artisan config:cache
```

## What This Does

These settings tell Laravel to:
- `MAIL_VERIFY_PEER=false` - Don't verify the SSL certificate
- `MAIL_VERIFY_PEER_NAME=false` - Don't verify the certificate name matches
- `MAIL_ALLOW_SELF_SIGNED=true` - Allow self-signed certificates

## Security Note

⚠️ **WARNING**: Disabling SSL verification is NOT recommended for production!

This is a quick fix for development/testing. For production:
1. Contact your hosting provider to fix SSL certificates
2. Use a proper mail service (SendGrid, Mailgun, AWS SES)
3. Update CA certificates on your server

## Still Not Working?

### Check if mail server is accessible:
```bash
telnet mail.temankoding.com 587
```

### Test with different encryption:
```env
# Try without encryption
MAIL_ENCRYPTION=null

# Or try SSL
MAIL_ENCRYPTION=ssl
MAIL_PORT=465
```

### Check Laravel logs:
```bash
tail -f storage/logs/laravel.log
```

## Production-Ready Solution

For production, use a reliable mail service:

### Option 1: Mailtrap (Development)
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
```

### Option 2: SendGrid
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your_sendgrid_api_key
MAIL_ENCRYPTION=tls
```

### Option 3: Mailgun
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.com
MAILGUN_SECRET=your-mailgun-secret
```

---

**Remember**: Always run `php artisan config:cache` after changing `.env` file!
