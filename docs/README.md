# Dokumentasi Backend API - DPMPTSP Kabupaten Madiun

Dokumentasi lengkap untuk backend API Laravel.

## 📚 Daftar Dokumentasi

### Setup & Konfigurasi
- [SETUP-QUICK-START.md](./SETUP-QUICK-START.md) - Panduan cepat instalasi dan setup project
- [SCRIPTS.md](./SCRIPTS.md) - Daftar script dan command yang tersedia

### Fitur User Management
- [ALL-USERS-SETUP.md](./ALL-USERS-SETUP.md) - Setup dan pengelolaan semua user
- [UNVERIFIED-USERS-SETUP.md](./UNVERIFIED-USERS-SETUP.md) - Pengelolaan user yang belum terverifikasi
- [BLOCKED-USERS-SETUP.md](./BLOCKED-USERS-SETUP.md) - Pengelolaan user yang diblokir
- [USER-STATISTICS-SETUP.md](./USER-STATISTICS-SETUP.md) - Setup statistik pengguna
- [USER-REPORTS-SETUP.md](./USER-REPORTS-SETUP.md) - Setup laporan pengguna

### Fitur Sistem
- [ACTIVITY-LOG-SETUP.md](./ACTIVITY-LOG-SETUP.md) - Setup logging aktivitas sistem
- [DATABASE-BACKUP-SETUP.md](./DATABASE-BACKUP-SETUP.md) - Setup backup database otomatis

### Summary & Changelog
- [BACKUP-IMPLEMENTATION-SUMMARY.md](./BACKUP-IMPLEMENTATION-SUMMARY.md) - Ringkasan implementasi backup
- [REPORTS-IMPLEMENTATION-SUMMARY.md](./REPORTS-IMPLEMENTATION-SUMMARY.md) - Ringkasan implementasi reports

## 🚀 Quick Start

```bash
# Install dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate --seed

# Run development server
php artisan serve
```

## 📖 Dokumentasi Utama

Lihat [README.md](../README.md) di root project untuk informasi lebih lengkap.

## 🔗 Link Terkait

- API Documentation: http://localhost:8000/api/documentation
- Frontend Repository: ../dpmptsp-nextjs
