# 2. Setup dan Instalasi Laravel API Starter Kit

## Prerequisites

Sebelum memulai instalasi, pastikan sistem Anda memiliki:

### Software Requirements
- **PHP 8.2 atau lebih tinggi**
- **Composer** (PHP dependency manager)
- **Node.js dan NPM** (untuk asset compilation)
- **Git** (untuk version control)

### Extensions PHP yang Diperlukan
- OpenSSL PHP Extension
- PDO PHP Extension
- Mbstring PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- Ctype PHP Extension
- JSON PHP Extension
- BCMath PHP Extension

## Langkah-langkah Instalasi

### 1. Clone atau Download Project

```bash
# Clone dari repository
git clone <repository-url>
cd laravel-pack/laravel-api

# Atau jika sudah ada folder project
cd laravel-pack/laravel-api
```

### 2. Install Dependencies

#### Install PHP Dependencies
```bash
composer install
```

Perintah ini akan menginstall semua package PHP yang diperlukan, termasuk:
- Laravel Framework
- Laravel Sanctum
- Laravel Tinker
- Dan dependencies lainnya

#### Install Node Dependencies (Opsional)
```bash
npm install
```

### 3. Environment Configuration

#### Copy Environment File
```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

#### Generate Application Key
```bash
php artisan key:generate
```

### 4. Database Setup

#### Konfigurasi Database di .env
```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

Starter kit menggunakan SQLite secara default untuk kemudahan development. File database akan dibuat otomatis di `database/database.sqlite`.

#### Untuk MySQL/PostgreSQL (Opsional)
Jika ingin menggunakan MySQL atau PostgreSQL, ubah konfigurasi:

```env
# MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_api
DB_USERNAME=root
DB_PASSWORD=your_password

# PostgreSQL
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_api
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

### 5. Laravel Sanctum Installation

#### Install Sanctum Package
```bash
composer require laravel/sanctum
```

#### Publish Sanctum Configuration
```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

Perintah ini akan:
- Membuat file `config/sanctum.php`
- Membuat migration untuk `personal_access_tokens` table

### 6. Database Migration

#### Run Migrations
```bash
php artisan migrate
```

Perintah ini akan membuat tabel-tabel berikut:
- `users` - Tabel untuk menyimpan data user
- `password_reset_tokens` - Tabel untuk reset password
- `sessions` - Tabel untuk session management
- `cache` - Tabel untuk cache storage
- `jobs` - Tabel untuk queue jobs
- `job_batches` - Tabel untuk batch jobs
- `failed_jobs` - Tabel untuk failed jobs
- `personal_access_tokens` - Tabel untuk Sanctum tokens

#### Seed Database dengan Admin User
```bash
php artisan db:seed
```

Perintah ini akan membuat admin user default:
- Email: `admin@example.com`
- Password: `password`
- Role: `admin`

### 7. Storage Link (Opsional)

Jika aplikasi akan menggunakan file upload:
```bash
php artisan storage:link
```

### 8. Start Development Server

```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

Untuk mengakses dari network lain:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## Verifikasi Instalasi

### 1. Test API Endpoint

Buka browser atau gunakan tool seperti Postman untuk test endpoint:

```
GET http://localhost:8000/api/user
```

Seharusnya mengembalikan error 401 (Unauthenticated) karena belum login.

### 2. Test Login Endpoint

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'
```

Seharusnya mengembalikan response dengan token.

## Struktur Project

Setelah instalasi, struktur project akan terlihat seperti ini:

```
laravel-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── UserController.php
│   │   │   └── Controller.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── Cors.php
│   ├── Models/
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   └── app.php
├── config/
│   ├── sanctum.php
│   └── ... (other config files)
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2025_10_07_111349_create_personal_access_tokens_table.php
│   │   └── 2025_10_07_111507_add_role_to_users_table.php
│   ├── seeders/
│   │   ├── AdminSeeder.php
│   │   └── DatabaseSeeder.php
│   └── database.sqlite
├── routes/
│   ├── api.php
│   ├── web.php
│   └── console.php
├── .env
├── composer.json
└── README.md
```

## Troubleshooting

### Common Issues

#### 1. Permission Errors
```bash
# Linux/Mac
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache

# Windows - Run as Administrator
icacls storage /grant Users:F /T
icacls bootstrap\cache /grant Users:F /T
```

#### 2. Database Connection Error
- Pastikan database service berjalan
- Periksa konfigurasi di file `.env`
- Untuk SQLite, pastikan folder `database` writable

#### 3. Composer Install Error
```bash
# Clear composer cache
composer clear-cache

# Update composer
composer self-update

# Install with verbose output
composer install -v
```

#### 4. Migration Error
```bash
# Reset migrations
php artisan migrate:reset

# Fresh migration
php artisan migrate:fresh --seed
```

### Environment Variables

Berikut adalah environment variables penting:

```env
# Application
APP_NAME=Laravel
APP_ENV=local
APP_KEY=base64:generated-key
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=sqlite

# Sanctum
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:3000,localhost:3001,localhost:5173,localhost:4173,127.0.0.1,127.0.0.1:8000

# Mail (untuk reset password)
MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Next Steps

Setelah instalasi berhasil, Anda dapat:

1. **Explore API Endpoints** - Test semua endpoint yang tersedia
2. **Customize Configuration** - Sesuaikan konfigurasi sesuai kebutuhan
3. **Add Custom Features** - Tambahkan fitur-fitur khusus untuk project Anda
4. **Setup Frontend** - Integrasikan dengan frontend framework pilihan Anda
5. **Deploy to Production** - Setup untuk production environment

Lanjutkan ke dokumentasi berikutnya untuk mempelajari konfigurasi database dan migration secara detail.