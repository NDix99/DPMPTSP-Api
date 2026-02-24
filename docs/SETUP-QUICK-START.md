# 🚀 Quick Start - Setup DPMPTSP API

## 🎯 Cara Tercepat (One Command Setup)

```bash
# Setup lengkap dengan satu command
php artisan dpmptsp:setup --fresh
```

Command ini akan otomatis:
- ✅ Generate APP_KEY (jika belum ada)
- ✅ Run migrations
- ✅ Seed semua data (termasuk PKKPR)
- ✅ Create storage link
- ✅ Verify PKKPR templates

---

## Setup Lengkap (Manual - Recommended untuk Production)

Jalankan command ini untuk setup lengkap dengan data PKKPR:

```bash
# 1. Install dependencies
composer install

# 2. Copy environment file
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Setup database (edit .env sesuai konfigurasi database Anda)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=dpmptsp
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Run migration + seed (PENTING: Gunakan --seed untuk auto-seed data)
php artisan migrate:fresh --seed

# 6. Create storage link
php artisan storage:link

# 7. Start server
php artisan serve
```

## ✅ Data yang Akan Di-Seed Otomatis

Ketika menjalankan `php artisan migrate:fresh --seed`, data berikut akan otomatis dibuat:

### 1. Dinas (3 dinas)
- DPMPTSP - Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu
- PUPR - Dinas Pekerjaan Umum dan Penataan Ruang
- KESEHATAN - Dinas Kesehatan

### 2. Users
- **Superadmin**: superadmin@dpmptsp.go.id / password
- **Admin**: admin@dpmptsp.go.id / password
- **Verifikator PUPR**: verifikator.pupr@dpmptsp.go.id / password
- **Verifikator Kesehatan**: verifikator.kesehatan@dpmptsp.go.id / password
- **Demo User**: demo@example.com / password

### 3. Permit Templates (8 templates)
- ✅ **PKKPR Berusaha (UMK)** - ID: 1
- ✅ **PKKPR Non-Berusaha (Perumahan)** - ID: 2
- SIUP - ID: 3
- TDP - ID: 4
- IMB - ID: 5
- HO - ID: 6
- SITU - ID: 7
- SIUJK - ID: 8

### 4. Sample Submissions
- 10 dummy submissions dengan berbagai status
- ✅ **2 PKKPR sample submissions** (Berusaha & Non-Berusaha)

### 5. CMS Content
- Hero sections
- Features
- Services
- Statistics
- Testimonials
- News (12 items)
- Gallery
- Contact info

### 6. Activity Logs
- 30 hari login activities untuk demo

## ⚠️ PENTING: Jika Hanya Menjalankan `php artisan migrate`

Jika Anda hanya menjalankan:
```bash
php artisan migrate
```

**Data TIDAK akan otomatis di-seed!** Anda harus menjalankan seeder secara manual:

```bash
# Seed semua data
php artisan db:seed

# Atau seed spesifik untuk PKKPR saja
php artisan db:seed --class=CompletePermitSeeder
```

## 🔍 Verifikasi Data PKKPR

Setelah setup, verifikasi bahwa data PKKPR sudah ada:

```bash
# Check templates
php artisan tinker
>>> \App\Models\PermitTemplate::where('code', 'PKKPR-BERUSAHA')->first();
>>> \App\Models\PermitTemplate::where('code', 'PKKPR-NONBERUSAHA')->first();

# Check submissions
>>> \App\Models\PermitSubmission::whereHas('template', function($q) {
...     $q->where('code', 'like', 'PKKPR%');
... })->count();
```

Expected output:
- PKKPR-BERUSAHA template: ✅ Found
- PKKPR-NONBERUSAHA template: ✅ Found
- PKKPR submissions: 2 records

## 📝 Seeder Details

### DatabaseSeeder (Main Seeder)
Dipanggil otomatis saat `--seed` flag digunakan.

**Urutan Seeding:**
1. DinasSeeder
2. UserSeeder
3. ActivityLogSeeder
4. NewsSeeder
5. CmsSeederSimple
6. ServiceCategorySeeder
7. **CompletePermitSeeder** ← Ini yang seed PKKPR!

### CompletePermitSeeder
Seeder khusus untuk semua permit templates.

**Urutan:**
1. **PKKPRBerusahaSeeder** ← PKKPR Berusaha
2. **PKKPRNonBerusahaSeeder** ← PKKPR Non-Berusaha
3. OtherPermitsSeeder (SIUP, TDP, IMB, dll)
4. PermitSubmissionSeeder (dummy submissions)
5. **PKKPRSubmissionSeeder** ← Sample PKKPR submissions

## 🔧 Troubleshooting

### Problem: PKKPR templates tidak ada setelah migrate

**Solusi:**
```bash
# Jalankan seeder secara manual
php artisan db:seed --class=CompletePermitSeeder
```

### Problem: Ingin reset database dan seed ulang

**Solusi:**
```bash
# Fresh migration + seed
php artisan migrate:fresh --seed
```

### Problem: Hanya ingin seed PKKPR saja

**Solusi:**
```bash
# Seed PKKPR templates
php artisan db:seed --class=PKKPRBerusahaSeeder
php artisan db:seed --class=PKKPRNonBerusahaSeeder

# Seed PKKPR sample submissions
php artisan db:seed --class=PKKPRSubmissionSeeder
```

### Problem: Error "Class 'PKKPRBerusahaSeeder' not found"

**Solusi:**
```bash
# Regenerate autoload
composer dump-autoload
php artisan db:seed --class=PKKPRBerusahaSeeder
```

## 🎯 Best Practice

### Development
```bash
# Selalu gunakan --seed untuk development
php artisan migrate:fresh --seed
```

### Production
```bash
# Jangan gunakan fresh di production!
php artisan migrate
php artisan db:seed --class=DinasSeeder
php artisan db:seed --class=UserSeeder
# Seed data lain sesuai kebutuhan
```

## 📚 Related Documentation

- `database/seeders/README.md` - Seeder migration guide
- `docs/SEEDER-GUIDE.md` - Comprehensive seeder documentation
- `.kiro/steering/migrasi-dpmptsp-referensi-ke-api.md` - Migration notes

## 🚀 Next Steps

Setelah setup berhasil:

1. ✅ Verify API: `http://localhost:8000/api/health`
2. ✅ Login: `POST /api/login` dengan demo@example.com / password
3. ✅ Check PKKPR templates: `GET /api/permit-templates`
4. ✅ Test submission: `POST /api/permit-submissions`

## 📞 Support

Jika masih ada masalah dengan seeding PKKPR, cek:
- Log Laravel: `storage/logs/laravel.log`
- Database: Pastikan koneksi database benar di `.env`
- Permissions: Pastikan folder `storage/` dan `bootstrap/cache/` writable

---

**TL;DR**: Gunakan `php artisan migrate:fresh --seed` untuk setup lengkap dengan data PKKPR otomatis! 🎉
