# Scripts Directory

Folder ini berisi script-script utility untuk testing dan debugging aplikasi DPMPTSP API.

## 📋 Daftar Script

### Check Scripts (Pengecekan Data)

- **check-submission.php** - Mengecek detail submission tertentu dan mapping form data
- **check-submissions.php** - Melihat daftar semua submission dan statistik per bulan
- **check-templates.php** - Melihat daftar template permit yang tersedia

### Test Scripts (Testing Fitur)

- **test-activity-log.php** - Testing sistem activity log
- **test-email.php** - Testing konfigurasi email SMTP (simple)
- **test-email-verbose.php** - Testing konfigurasi email SMTP (verbose dengan detail)
- **test-login-flow.php** - Testing flow login dengan activity log
- **test-monthly-trend.php** - Testing API monthly trend untuk statistik
- **test-notification-flow.php** - Testing flow notifikasi permit

### Utility Scripts

- **generate-token.php** - Generate API token untuk user tertentu

### Shell Scripts (Setup & Deployment)

- **cms-setup.sh** - Setup lengkap CMS (install, migrate, seed)
- **cms-test.sh** - Testing semua endpoint CMS API
- **restart-server.sh** - Restart Laravel development server

## 🚀 Cara Menggunakan

### PHP Scripts

Jalankan script dari root directory project:

```bash
php dpmptsp-api/scripts/nama-script.php
```

Contoh:
```bash
php dpmptsp-api/scripts/check-templates.php
php dpmptsp-api/scripts/test-email.php
php dpmptsp-api/scripts/generate-token.php
```

### Shell Scripts

Jalankan dari directory `dpmptsp-api`:

```bash
cd dpmptsp-api
bash scripts/cms-setup.sh
bash scripts/cms-test.sh
bash scripts/restart-server.sh
```

Atau dari root directory:

```bash
bash dpmptsp-api/scripts/cms-setup.sh
```

## ⚠️ Catatan

- Script ini hanya untuk development/testing
- Jangan jalankan di production environment
- Pastikan database sudah di-migrate dan di-seed sebelum menjalankan script
- Beberapa script memerlukan konfigurasi email yang valid

## 📝 Maintenance

Script-script ini dapat diupdate atau dihapus sesuai kebutuhan development.
