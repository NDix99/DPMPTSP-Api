# Backend API - DPMPTSP Kabupaten Madiun

Backend API Laravel untuk sistem perizinan dan penanaman modal DPMPTSP Kabupaten Madiun.

## 🚀 Fitur Utama

### Authentication & Authorization
- Register, Login, Logout dengan Laravel Sanctum
- Email verification
- Role-based access control (SUPERADMIN, ADMIN, VERIFICATOR, USER)
- Activity logging

### Content Management System (CMS)
- Hero carousel management
- News & announcements
- Gallery & media management
- Service categories & services
- Organization structure
- Contact information
- Social media links

### Permit Management
- Dynamic form builder untuk perizinan
- Template perizinan per dinas
- Submission workflow (submit → verify → approve)
- Document upload & management
- PDF generation untuk surat izin
- Notification system

### User Management
- User CRUD operations
- User statistics & reports
- Activity logs
- Blocked users management
- Email verification management

### Reporting & Analytics
- Dashboard statistics
- User growth reports
- Permit submission reports
- Export to Excel/PDF

## 📋 Requirements

- PHP >= 8.2
- Composer
- MySQL/PostgreSQL
- Node.js & NPM (untuk asset compilation)

## 🎯 Quick Setup (Recommended)

```bash
# Setup lengkap dengan satu command
php artisan dpmptsp:setup --fresh
```

Command ini akan otomatis:
- Generate APP_KEY
- Run migrations
- Seed semua data (termasuk demo data)
- Create storage link
- Verify setup berhasil

## 🔧 Manual Setup

```bash
# 1. Install dependencies
composer install

# 2. Copy dan konfigurasi environment
cp .env.example .env
# Edit .env untuk konfigurasi database dan mail

# 3. Generate application key
php artisan key:generate

# 4. Run migrations dengan seeders
php artisan migrate:fresh --seed

# 5. Create storage link
php artisan storage:link

# 6. Start development server
php artisan serve
```

## 👤 Default Users

### Super Admin
- Email: admin@example.com
- Password: password

### Admin
- Email: admin2@example.com
- Password: password

### Verificator (Dinas Kesehatan)
- Email: verificator@example.com
- Password: password

### Regular User
- Email: user@example.com
- Password: password

## 📚 Dokumentasi

Dokumentasi lengkap tersedia di folder [docs/](./docs/):

- [Setup Quick Start](./docs/SETUP-QUICK-START.md)
- [Scripts & Commands](./docs/SCRIPTS.md)
- [Activity Log Setup](./docs/ACTIVITY-LOG-SETUP.md)
- [User Management](./docs/ALL-USERS-SETUP.md)
- [Database Backup](./docs/DATABASE-BACKUP-SETUP.md)
- Dan lainnya...

## 🔐 Authentication

Gunakan Bearer token untuk authenticated endpoints:
```
Authorization: Bearer {token}
```

## 🌐 API Endpoints

### Public Endpoints
- `POST /api/register` - Register user baru
- `POST /api/login` - Login user
- `GET /api/cms/*` - CMS content (public)
- `GET /api/dinas` - Daftar dinas
- `POST /api/contact-messages` - Kirim pesan kontak

### Protected Endpoints
- `POST /api/logout` - Logout user
- `GET /api/user` - Get current user
- `GET /api/profile` - Get user profile
- `PUT /api/profile` - Update profile
- `GET /api/dashboard/*` - Dashboard data
- `POST /api/user/dynamic-submissions` - Submit perizinan

### Admin Endpoints
- `GET /api/admin/*` - Admin operations
- `GET /api/cms/admin/*` - CMS management
- `GET /api/manage/users` - User management

## 🔄 CORS Configuration

CORS sudah dikonfigurasi untuk frontend Next.js. Edit `config/cors.php` jika perlu menyesuaikan.

## 📧 Email Configuration

Untuk fitur email verification dan notifications, konfigurasi SMTP di `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@dpmptsp.madiunkab.go.id
MAIL_FROM_NAME="DPMPTSP Kab. Madiun"
```

## 🗄️ Database Seeding

Database seeder mencakup:
- Demo users (4 roles)
- 19 Dinas
- CMS content (heroes, news, services, dll)
- Permit templates (8 templates)
- Sample submissions

## 🛠️ Useful Commands

```bash
# Clear cache
php artisan optimize:clear

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Create storage link
php artisan storage:link

# Run tests
php artisan test

# Generate API documentation
php artisan l5-swagger:generate
```

## 📦 Tech Stack

- **Framework**: Laravel 11
- **Authentication**: Laravel Sanctum
- **Database**: MySQL/PostgreSQL
- **File Storage**: Local/S3
- **PDF Generation**: DomPDF
- **Excel Export**: Maatwebsite Excel
- **Email**: Laravel Mail

## 🔗 Related Projects

- Frontend: [../dpmptsp-nextjs](../dpmptsp-nextjs)
- Documentation: [./docs](./docs)

## 📄 License

Proprietary - DPMPTSP Kabupaten Madiun