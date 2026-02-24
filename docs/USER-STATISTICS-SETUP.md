# User Statistics Setup Guide

## Overview
Halaman `/admin/users` dan `/admin/users/statistics` sudah diupdate untuk menggunakan data real dari backend API.

## Backend API Endpoints

### User Statistics Controller
File: `app/Http/Controllers/Api/UserStatisticsController.php`

#### Endpoints:

1. **GET /api/users/statistics**
   - Statistik umum user (total, aktif, tidak aktif, per role, growth rate)

2. **GET /api/users/statistics/growth**
   - Data pertumbuhan user 6 bulan terakhir

3. **GET /api/users/statistics/weekly-activity**
   - Aktivitas mingguan (login & registrasi)

4. **GET /api/users/statistics/quick-stats**
   - Statistik cepat (rata-rata login, user online, 2FA)

5. **GET /api/users/statistics/monthly-growth-by-role**
   - Pertumbuhan bulanan per role (User, Verifikator, Admin)

6. **GET /api/users/statistics/monthly-summary**
   - Ringkasan pertumbuhan bulan ini

7. **GET /api/users/statistics/detailed-weekly-activity**
   - Aktivitas mingguan detail (login, registrasi, active users)

8. **GET /api/users/statistics/hourly-activity**
   - Distribusi aktivitas per jam

9. **GET /api/users/statistics/performance-metrics**
   - Metrik performa (login rate, engagement, retention, dll)

## Frontend Integration

### API Service
File: `src/lib/user.ts`

Fungsi yang tersedia:
- `getUserStatistics()`
- `getUserGrowth()`
- `getWeeklyActivity()`
- `getQuickStats()`
- `getMonthlyGrowthByRole()`
- `getMonthlySummary()`
- `getDetailedWeeklyActivity()`
- `getHourlyActivity()`
- `getPerformanceMetrics()`

### Pages Updated

1. **`/admin/users`** - Dashboard utama user
   - Total users & growth rate
   - Active/inactive users
   - Role distribution
   - Growth chart 6 bulan
   - Weekly activity chart
   - Quick stats

2. **`/admin/users/statistics`** - Statistik detail
   - Tab Bulanan: Pertumbuhan per role
   - Tab Mingguan: Aktivitas harian & per jam
   - Tab Performa: Radar chart & metrik

## Setup & Testing

### 1. Seed Database dengan Activity Logs

```bash
cd dpmptsp-api

# Seed semua data termasuk activity logs
php artisan db:seed

# Atau seed hanya activity logs
php artisan db:seed --class=ActivityLogSeeder
```

### 2. Jalankan Backend

```bash
cd dpmptsp-api
php artisan serve
```

### 3. Jalankan Frontend

```bash
cd dpmptsp-nextjs
npm run dev
```

### 4. Testing

1. Login sebagai Admin/Superadmin
2. Akses halaman:
   - http://localhost:3000/admin/users
   - http://localhost:3000/admin/users/statistics

## Activity Log Seeder

File: `database/seeders/ActivityLogSeeder.php`

Seeder ini akan generate:
- Activity logs untuk 30 hari terakhir
- Login activities dengan distribusi realistis:
  - Lebih banyak aktivitas di hari kerja (15-50 per hari)
  - Lebih sedikit di weekend (5-20 per hari)
  - Lebih banyak aktivitas di jam kerja (9-17)
- Random IP, user agent, device type, browser, platform
- 5% suspicious activities

## Database Compatibility

Controller sudah disesuaikan untuk SQLite:
- Menggunakan `strftime('%H', created_at)` untuk hourly activity
- Compatible dengan MySQL/PostgreSQL juga

## Authorization

Semua endpoint statistics memerlukan:
- Authentication: `auth:sanctum`
- Role: `SUPERADMIN` atau `ADMIN`

## Notes

- Data real-time tergantung pada activity logs yang ada
- Jika tidak ada activity logs, beberapa chart akan kosong
- Jalankan seeder untuk mendapatkan data dummy yang realistis
- Performance metrics dihitung berdasarkan aktivitas 7-14 hari terakhir
