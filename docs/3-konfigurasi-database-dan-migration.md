# 3. Konfigurasi Database dan Migration

## Overview Database

Laravel API Starter Kit menggunakan sistem migration untuk mengelola struktur database. Sistem ini memungkinkan versioning database schema dan memudahkan deployment ke berbagai environment.

## Database Configuration

### SQLite (Default)

Starter kit menggunakan SQLite sebagai database default untuk kemudahan development:

```env
DB_CONNECTION=sqlite
```

File database akan dibuat di `database/database.sqlite`. SQLite cocok untuk:
- Development dan testing
- Aplikasi kecil hingga menengah
- Prototype dan MVP
- Aplikasi yang tidak memerlukan concurrent writes tinggi

### MySQL Configuration

Untuk production atau aplikasi yang memerlukan performa tinggi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_api
DB_USERNAME=root
DB_PASSWORD=your_password
```

### PostgreSQL Configuration

Untuk aplikasi enterprise atau yang memerlukan fitur advanced:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_api
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

## Migration Files

### 1. Create Users Table

**File**: `database/migrations/0001_01_01_000000_create_users_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
```

**Penjelasan Struktur Users Table**:
- `id`: Primary key auto-increment
- `name`: Nama lengkap user
- `email`: Email unique untuk login
- `email_verified_at`: Timestamp verifikasi email
- `password`: Password yang di-hash
- `remember_token`: Token untuk "remember me" functionality
- `timestamps`: created_at dan updated_at otomatis

### 2. Create Cache Table

**File**: `database/migrations/0001_01_01_000001_create_cache_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
```

### 3. Create Jobs Table

**File**: `database/migrations/0001_01_01_000002_create_jobs_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
```

### 4. Create Personal Access Tokens Table (Sanctum)

**File**: `database/migrations/2025_10_07_111349_create_personal_access_tokens_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};
```

**Penjelasan Personal Access Tokens Table**:
- `tokenable_type` & `tokenable_id`: Polymorphic relation ke User
- `name`: Nama token untuk identifikasi
- `token`: Hash token yang digunakan untuk authentication
- `abilities`: Permissions yang dimiliki token (JSON)
- `last_used_at`: Timestamp terakhir token digunakan
- `expires_at`: Waktu expiry token

### 5. Add Role to Users Table

**File**: `database/migrations/2025_10_07_111507_add_role_to_users_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
```

**Penjelasan Role System**:
- `role`: String field untuk menyimpan role user
- Default value: 'user'
- Possible values: 'user', 'admin'
- Digunakan untuk authorization dan access control

## Database Seeders

### 1. Admin Seeder

**File**: `database/seeders/AdminSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}
```

### 2. Database Seeder

**File**: `database/seeders/DatabaseSeeder.php`

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
        ]);
    }
}
```

## Migration Commands

### Basic Migration Commands

```bash
# Run all pending migrations
php artisan migrate

# Run migrations with seed
php artisan migrate --seed

# Check migration status
php artisan migrate:status

# Rollback last batch of migrations
php artisan migrate:rollback

# Rollback specific number of batches
php artisan migrate:rollback --step=2

# Reset all migrations
php artisan migrate:reset

# Fresh migration (drop all tables and re-run)
php artisan migrate:fresh

# Fresh migration with seed
php artisan migrate:fresh --seed
```

### Creating New Migrations

```bash
# Create new migration
php artisan make:migration create_posts_table

# Create migration for existing table
php artisan make:migration add_column_to_users_table --table=users

# Create model with migration
php artisan make:model Post -m
```

### Seeder Commands

```bash
# Run all seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=AdminSeeder

# Create new seeder
php artisan make:seeder PostSeeder
```

## Database Relationships

### User Model Relationships

```php
// app/Models/User.php
class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Check if user is admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relationship dengan tokens (Sanctum)
    public function tokens()
    {
        return $this->morphMany(PersonalAccessToken::class, 'tokenable');
    }
}
```

## Database Indexes

### Performance Optimization

Untuk optimasi performa, beberapa index penting:

```php
// Dalam migration
$table->index('email'); // Index untuk pencarian email
$table->index('role');  // Index untuk filter berdasarkan role
$table->index(['created_at', 'role']); // Composite index
```

### Query Optimization

```php
// Efficient queries
User::where('role', 'admin')->get();
User::where('email', $email)->first();
User::latest()->paginate(10);
```

## Backup dan Restore

### SQLite Backup

```bash
# Backup SQLite database
cp database/database.sqlite backup/database_backup_$(date +%Y%m%d).sqlite

# Restore SQLite database
cp backup/database_backup_20231007.sqlite database/database.sqlite
```

### MySQL Backup

```bash
# Backup MySQL database
mysqldump -u username -p database_name > backup/database_backup_$(date +%Y%m%d).sql

# Restore MySQL database
mysql -u username -p database_name < backup/database_backup_20231007.sql
```

## Environment-Specific Configuration

### Development Environment

```env
DB_CONNECTION=sqlite
APP_DEBUG=true
LOG_LEVEL=debug
```

### Testing Environment

```env
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
APP_ENV=testing
```

### Production Environment

```env
DB_CONNECTION=mysql
DB_HOST=production-host
DB_DATABASE=production_db
APP_DEBUG=false
LOG_LEVEL=error
```

## Troubleshooting Database Issues

### Common Problems

1. **Migration Failed**
```bash
# Check migration status
php artisan migrate:status

# Rollback and retry
php artisan migrate:rollback
php artisan migrate
```

2. **Database Connection Error**
```bash
# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

3. **Permission Issues (SQLite)**
```bash
# Fix file permissions
chmod 664 database/database.sqlite
chmod 775 database/
```

4. **Foreign Key Constraints**
```bash
# Disable foreign key checks (MySQL)
SET FOREIGN_KEY_CHECKS=0;

# Enable foreign key checks
SET FOREIGN_KEY_CHECKS=1;
```

## Best Practices

### Migration Best Practices

1. **Always use migrations** untuk perubahan database
2. **Never edit existing migrations** yang sudah di-commit
3. **Use descriptive names** untuk migration files
4. **Add indexes** untuk kolom yang sering di-query
5. **Use foreign key constraints** untuk data integrity

### Seeder Best Practices

1. **Use factories** untuk data dummy
2. **Make seeders idempotent** (bisa dijalankan berulang)
3. **Separate seeders** berdasarkan environment
4. **Use realistic data** untuk testing

Lanjutkan ke dokumentasi berikutnya untuk mempelajari sistem authentication secara detail.