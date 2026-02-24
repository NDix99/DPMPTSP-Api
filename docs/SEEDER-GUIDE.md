# 🌱 Laravel Seeder Guide

## 📋 Overview

Seeder untuk populate database Laravel dengan data awal yang diperlukan untuk development dan testing.

## 🎯 Available Seeders

### 1. DinasSeeder
**File:** `database/seeders/DinasSeeder.php`

Membuat 19 Dinas (instansi pemerintah):
- DPMPTSP - Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu
- PUPR - Dinas Pekerjaan Umum dan Penataan Ruang
- KESEHATAN - Dinas Kesehatan
- PENDIDIKAN - Dinas Pendidikan
- PERTANIAN - Dinas Pertanian
- Dan 14 dinas lainnya...

### 2. UserSeeder
**File:** `database/seeders/UserSeeder.php`

Membuat users dengan berbagai role:
- 1 Superadmin
- 1 Admin (DPMPTSP)
- 4 Verifikators (PUPR, Kesehatan, Pendidikan, Pertanian)
- 3 Demo Users (regular users)

### 3. CmsSeeder
**File:** `database/seeders/CmsSeeder.php`

Membuat data CMS:
- Heroes (banner homepage)
- Features (fitur unggulan)
- Services (layanan)
- Stats (statistik)
- Testimonials
- News & Categories
- Announcements
- Gallery
- Contact Info
- Dan lainnya...

### 4. PermitSeeder
**File:** `database/seeders/PermitSeeder.php`

Membuat template perizinan:
- IMB (Izin Mendirikan Bangunan)
- SIUP (Surat Izin Usaha Perdagangan)
- Dan template lainnya...

---

## 🚀 Cara Menggunakan

### Run All Seeders
```bash
cd dpmptsp-api
php artisan db:seed
```

### Run Specific Seeder
```bash
# Seed Dinas only
php artisan db:seed --class=DinasSeeder

# Seed Users only
php artisan db:seed --class=UserSeeder

# Seed CMS only
php artisan db:seed --class=CmsSeeder

# Seed Permits only
php artisan db:seed --class=PermitSeeder
```

### Fresh Migration + Seed
```bash
# Drop all tables, migrate, and seed
php artisan migrate:fresh --seed
```

### Refresh Specific Seeder
```bash
# Re-run specific seeder (will update existing data)
php artisan db:seed --class=UserSeeder
```

---

## 🔑 Default Credentials

### Superadmin
```
Email: superadmin@dpmptsp.go.id
Password: password123
Role: SUPERADMIN
Access: Full system access
```

### Admin
```
Email: admin@dpmptsp.go.id
Password: password123
Role: ADMIN
Dinas: DPMPTSP
Access: Approve permits, manage users
```

### Verifikators
```
PUPR:
Email: verifikator.pupr@dpmptsp.go.id
Password: password123
Role: VERIFIKATOR
Dinas: PUPR

Kesehatan:
Email: verifikator.kesehatan@dpmptsp.go.id
Password: password123
Role: VERIFIKATOR
Dinas: Kesehatan

Pendidikan:
Email: verifikator.pendidikan@dpmptsp.go.id
Password: password123
Role: VERIFIKATOR
Dinas: Pendidikan

Pertanian:
Email: verifikator.pertanian@dpmptsp.go.id
Password: password123
Role: VERIFIKATOR
Dinas: Pertanian
```

### Demo Users
```
User 1:
Email: demo.user@example.com
Password: password123
Role: USER

User 2:
Email: john.doe@example.com
Password: password123
Role: USER

User 3:
Email: jane.smith@example.com
Password: password123
Role: USER
```

---

## 📊 Data Created

### Dinas (19 records)
- DPMPTSP
- STTP
- SIUP
- IUI
- AMDAL
- TDUP
- HO
- IMB
- TDG
- K3
- KESEHATAN
- PENDIDIKAN
- PERTANIAN
- PERHUBUNGAN
- PUPR
- ESDM
- KELAUTAN
- KEHUTANAN
- KOPERASI

### Users (9 records)
- 1 Superadmin
- 1 Admin
- 4 Verifikators
- 3 Demo Users

### CMS Data
- Heroes
- Features
- Services
- Stats
- Testimonials
- News
- Announcements
- Gallery
- Contact Info
- Social Media
- Office Locations
- And more...

### Permit Templates
- IMB Template
- SIUP Template
- Other permit templates

---

## 🔧 Customization

### Add New User
Edit `database/seeders/UserSeeder.php`:
```php
$user = User::updateOrCreate(
    ['email' => 'newuser@example.com'],
    [
        'name' => 'New User',
        'password' => Hash::make('password123'),
        'role' => 'USER',
        'email_verified_at' => now(),
    ]
);
```

### Add New Dinas
Edit `database/seeders/DinasSeeder.php`:
```php
[
    'code' => 'NEWDINAS',
    'name' => 'Dinas Baru',
    'description' => 'Deskripsi dinas baru'
],
```

### Add CMS Data
Edit `database/seeders/CmsSeeder.php` and add your data.

---

## 🧪 Testing

### Test Login
```bash
# Start Laravel
php artisan serve

# Test login via curl
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "demo.user@example.com",
    "password": "password123"
  }'
```

### Test API
```bash
# Get current user (need token from login)
curl http://localhost:8000/api/user \
  -H "Authorization: Bearer YOUR_TOKEN"

# Get dinas list
curl http://localhost:8000/api/dinas \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## 🚨 Troubleshooting

### Seeder Error: Class not found
```bash
# Regenerate autoload
composer dump-autoload

# Try again
php artisan db:seed
```

### Duplicate Entry Error
```bash
# Seeders use updateOrCreate, so this shouldn't happen
# But if it does, try fresh migration
php artisan migrate:fresh --seed
```

### Permission Denied
```bash
# Fix storage permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

---

## 📝 Seeder Order

Seeders run in this order (defined in `DatabaseSeeder.php`):
1. **DinasSeeder** - Create dinas first (required for users)
2. **UserSeeder** - Create users (requires dinas)
3. **CmsSeeder** - Create CMS data
4. **PermitSeeder** - Create permit templates (requires dinas)

**Important:** Don't change the order! Users need Dinas to exist first.

---

## 🎯 Quick Commands

```bash
# Fresh start (drop all, migrate, seed)
php artisan migrate:fresh --seed

# Seed only
php artisan db:seed

# Seed specific
php artisan db:seed --class=UserSeeder

# Check seeded data
php artisan tinker
>>> User::count()
>>> Dinas::count()
>>> \App\Models\CmsHero::count()
```

---

## 🔄 Update Existing Data

Seeders use `updateOrCreate()`, so you can re-run them to update data:

```bash
# Update users
php artisan db:seed --class=UserSeeder

# Update CMS
php artisan db:seed --class=CmsSeeder
```

This will:
- Create new records if they don't exist
- Update existing records if they do exist

---

## 📚 Next Steps

After seeding:
1. ✅ Start Laravel: `php artisan serve`
2. ✅ Start Next.js: `cd ../dpmptsp-nextjs && npm run dev`
3. ✅ Test login at: `http://localhost:3000/login`
4. ✅ Use credentials from above

---

## 🎉 Summary

Seeder system sudah lengkap dengan:
- ✅ 19 Dinas
- ✅ 9 Users (berbagai role)
- ✅ CMS data lengkap
- ✅ Permit templates
- ✅ Easy to customize
- ✅ Safe to re-run (updateOrCreate)

**Ready to use! 🚀**
