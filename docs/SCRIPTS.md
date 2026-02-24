# 🔧 Scripts & Utilities

Dokumentasi lengkap untuk script-script utility dan testing di DPMPTSP API.

## 📁 Struktur

```
dpmptsp-api/
├── scripts/              # Folder berisi semua script utility
│   ├── README.md        # Dokumentasi detail scripts
│   ├── check-*.php      # Script untuk pengecekan data
│   ├── test-*.php       # Script untuk testing fitur
│   ├── generate-*.php   # Script untuk generate data
│   └── *.sh             # Shell scripts untuk setup/deployment
├── run-script.sh        # Helper untuk menjalankan script (Linux/Mac)
└── run-script.bat       # Helper untuk menjalankan script (Windows)
```

## 🚀 Quick Start

### Windows

```bash
# Lihat daftar script yang tersedia
run-script.bat

# Jalankan script tertentu
run-script.bat check-templates
run-script.bat test-email
run-script.bat cms-setup
```

### Linux/Mac

```bash
# Beri permission execute
chmod +x run-script.sh

# Lihat daftar script yang tersedia
./run-script.sh

# Jalankan script tertentu
./run-script.sh check-templates
./run-script.sh test-email
./run-script.sh cms-setup
```

## 📋 Kategori Script

### 1. Check Scripts (Pengecekan Data)

Script untuk mengecek dan melihat data di database.

| Script | Deskripsi | Usage |
|--------|-----------|-------|
| `check-submission` | Cek detail submission tertentu | `run-script check-submission` |
| `check-submissions` | List semua submissions | `run-script check-submissions` |
| `check-templates` | List semua permit templates | `run-script check-templates` |

### 2. Test Scripts (Testing Fitur)

Script untuk testing berbagai fitur aplikasi.

| Script | Deskripsi | Usage |
|--------|-----------|-------|
| `test-activity-log` | Test sistem activity log | `run-script test-activity-log` |
| `test-email` | Test email SMTP (simple) | `run-script test-email` |
| `test-email-verbose` | Test email SMTP (verbose) | `run-script test-email-verbose` |
| `test-login-flow` | Test login flow + activity log | `run-script test-login-flow` |
| `test-monthly-trend` | Test API monthly trend | `run-script test-monthly-trend` |
| `test-notification-flow` | Test notification flow | `run-script test-notification-flow` |

### 3. Utility Scripts (Generate & Tools)

Script untuk generate data atau utility lainnya.

| Script | Deskripsi | Usage |
|--------|-----------|-------|
| `generate-token` | Generate API token untuk user | `run-script generate-token` |

### 4. Setup Scripts (Setup & Deployment)

Script untuk setup dan deployment aplikasi.

| Script | Deskripsi | Usage |
|--------|-----------|-------|
| `cms-setup` | Full CMS setup (install, migrate, seed) | `run-script cms-setup` |
| `cms-test` | Test semua CMS API endpoints | `run-script cms-test` |
| `restart-server` | Restart Laravel dev server | `run-script restart-server` |

## 💡 Tips

### Menjalankan Script Langsung

Jika tidak ingin menggunakan helper, bisa jalankan langsung:

```bash
# PHP scripts
php scripts/check-templates.php
php scripts/test-email.php

# Shell scripts
bash scripts/cms-setup.sh
bash scripts/cms-test.sh
```

### Membuat Script Baru

1. Buat file di folder `scripts/`
2. Untuk PHP: gunakan template berikut

```php
<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Your code here
echo "Script running...\n";
```

3. Untuk Shell: gunakan shebang `#!/bin/bash`
4. Update dokumentasi di `scripts/README.md`

## ⚠️ Catatan Penting

- Script ini hanya untuk **development/testing**
- **Jangan jalankan di production** environment
- Pastikan database sudah di-migrate dan di-seed
- Beberapa script memerlukan konfigurasi email yang valid
- Backup database sebelum menjalankan script yang memodifikasi data

## 📚 Dokumentasi Lengkap

Lihat `scripts/README.md` untuk dokumentasi detail setiap script.

## 🆘 Troubleshooting

### Script tidak bisa dijalankan

```bash
# Windows: Pastikan PHP ada di PATH
php --version

# Linux/Mac: Beri permission
chmod +x run-script.sh
chmod +x scripts/*.sh
```

### Error "vendor/autoload.php not found"

```bash
# Install dependencies dulu
composer install
```

### Error database connection

```bash
# Cek .env file
# Pastikan DB_* configuration sudah benar
# Test connection:
php artisan migrate:status
```
