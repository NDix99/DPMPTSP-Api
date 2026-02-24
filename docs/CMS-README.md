# CMS Backend - DPMPTSP API

## 📋 Overview

Backend CMS lengkap untuk website DPMPTSP dengan 23 modul konten yang dapat dikelola melalui API.

## 🎯 Fitur Utama

### Content Management
- ✅ Hero Banners - Slider homepage
- ✅ Features - Fitur unggulan
- ✅ Services - Layanan utama
- ✅ Statistics - Statistik & angka
- ✅ Testimonials - Testimoni pengguna
- ✅ News & Categories - Berita dengan kategori
- ✅ Announcements - Pengumuman dengan periode aktif
- ✅ Gallery - Galeri foto dengan kategori
- ✅ Facilities - Fasilitas kantor
- ✅ Organization Structure - Struktur organisasi hierarki
- ✅ About, Vision & Mission - Profil organisasi
- ✅ Service Categories & Details - Layanan detail dengan persyaratan
- ✅ Support Services - Layanan pendukung
- ✅ Contact Info & Contacts - Informasi kontak
- ✅ Office Locations - Lokasi kantor dengan maps
- ✅ Social Media - Link media sosial
- ✅ Achievements & Awards - Pencapaian dan penghargaan
- ✅ Contact Messages - Form kontak dengan reply

### Additional Features
- ✅ Search functionality (news & services)
- ✅ Image upload (single & multiple)
- ✅ Statistics dashboard
- ✅ News view counter
- ✅ Active announcements filter
- ✅ Gallery category filter
- ✅ Pagination support
- ✅ Role-based access (SUPERADMIN & ADMIN)

## 📁 Struktur File

```
app/
├── Models/
│   ├── CmsHero.php
│   ├── CmsFeature.php
│   ├── CmsService.php
│   ├── CmsStat.php
│   ├── CmsTestimonial.php
│   ├── CmsNews.php
│   ├── CmsNewsCategory.php
│   ├── CmsAnnouncement.php
│   ├── CmsGallery.php
│   ├── CmsFacility.php
│   ├── CmsOrganizationStructure.php
│   ├── CmsAboutVisionMission.php
│   ├── CmsServiceCategory.php
│   ├── CmsServiceDetail.php
│   ├── CmsSupportService.php
│   ├── CmsContactInfo.php
│   ├── CmsContact.php
│   ├── CmsOfficeLocation.php
│   ├── CmsSocialMedia.php
│   ├── CmsAchievement.php
│   ├── CmsAward.php
│   └── CmsContactMessage.php
│
├── Http/
│   ├── Controllers/Api/
│   │   ├── CmsController.php (Homepage aggregator)
│   │   ├── CmsHeroController.php
│   │   ├── CmsNewsController.php
│   │   ├── CmsServiceController.php
│   │   ├── CmsGalleryController.php
│   │   ├── CmsAnnouncementController.php
│   │   ├── CmsContactMessageController.php
│   │   ├── CmsSearchController.php
│   │   ├── CmsUploadController.php
│   │   ├── CmsStatisticsController.php
│   │   └── CmsGenericController.php (Generic CRUD)
│   │
│   ├── Requests/
│   │   ├── CmsNewsRequest.php
│   │   └── CmsContactMessageRequest.php
│   │
│   ├── Resources/
│   │   ├── CmsNewsResource.php
│   │   └── CmsServiceDetailResource.php
│   │
│   └── Middleware/
│       └── CmsPublicAccess.php
│
└── Helpers/
    └── CmsHelper.php

database/
├── migrations/
│   ├── 2026_02_18_174455_create_cms_hero_table.php
│   ├── 2026_02_18_174501_create_cms_features_table.php
│   ├── 2026_02_18_174501_create_cms_services_table.php
│   ├── 2026_02_18_174502_create_cms_stats_table.php
│   ├── 2026_02_18_174502_create_cms_testimonials_table.php
│   ├── 2026_02_18_174515_create_cms_achievements_table.php
│   ├── 2026_02_18_174515_create_cms_contacts_table.php
│   ├── 2026_02_18_174515_create_cms_gallery_table.php
│   ├── 2026_02_18_174515_create_cms_news_categories_table.php
│   ├── 2026_02_18_174515_create_cms_news_table.php
│   ├── 2026_02_18_174525_create_cms_announcements_table.php
│   ├── 2026_02_18_174525_create_cms_service_categories_table.php
│   ├── 2026_02_18_174525_create_cms_service_stats_table.php
│   ├── 2026_02_18_174526_create_cms_about_vision_mission_table.php
│   ├── 2026_02_18_174526_create_cms_service_details_table.php
│   ├── 2026_02_18_174527_create_cms_support_services_table.php
│   ├── 2026_02_18_174529_create_cms_contact_messages_table.php
│   ├── 2026_02_18_174529_create_cms_office_locations_table.php
│   ├── 2026_02_18_174530_create_cms_organization_structure_table.php
│   ├── 2026_02_18_174531_create_cms_facilities_table.php
│   ├── 2026_02_18_174532_create_cms_awards_table.php
│   ├── 2026_02_18_174533_create_cms_contact_info_table.php
│   └── 2026_02_18_174533_create_cms_social_media_table.php
│
└── seeders/
    └── CmsSeeder.php

docs/
├── 13-cms-api-documentation.md
└── 14-cms-testing-guide.md
```

## 🚀 Quick Start

### 1. Setup Database
```bash
# Run migrations
php artisan migrate

# Seed CMS data
php artisan db:seed --class=CmsSeeder
```

### 2. Start Server
```bash
php artisan serve
```

### 3. Test Public Endpoint
```bash
curl http://localhost:8000/api/cms/homepage
```

### 4. Login as Admin
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
```

### 5. Access Admin Endpoint
```bash
curl http://localhost:8000/api/cms/admin/statistics/dashboard \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## 📚 API Endpoints

### Public Endpoints (No Auth Required)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/cms/homepage` | Homepage aggregated data |
| GET | `/api/cms/about` | About page data |
| GET | `/api/cms/contact` | Contact page data |
| GET | `/api/cms/news` | News list with pagination |
| GET | `/api/cms/news/{slug}` | News detail |
| GET | `/api/cms/service-categories-list` | Service categories |
| GET | `/api/cms/service-category/{slug}` | Category with services |
| GET | `/api/cms/service/{slug}` | Service detail |
| GET | `/api/cms/gallery-list` | Gallery list |
| GET | `/api/cms/gallery/categories` | Gallery categories |
| GET | `/api/cms/announcements/active` | Active announcements |
| GET | `/api/cms/search?q=keyword` | Search news & services |
| POST | `/api/cms/contact-messages` | Submit contact form |
| GET | `/api/cms/heroes` | Hero banners |
| GET | `/api/cms/features` | Features |
| GET | `/api/cms/services` | Services |
| GET | `/api/cms/stats` | Statistics |
| GET | `/api/cms/testimonials` | Testimonials |
| GET | `/api/cms/achievements` | Achievements |
| GET | `/api/cms/facilities` | Facilities |
| GET | `/api/cms/organization` | Organization structure |
| GET | `/api/cms/social-media` | Social media links |
| GET | `/api/cms/office-locations` | Office locations |
| GET | `/api/cms/awards` | Awards |

### Admin Endpoints (Auth + Role Required)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/cms/admin/statistics/dashboard` | CMS dashboard stats |
| GET | `/api/cms/admin/statistics/news` | News statistics |
| POST | `/api/cms/admin/upload/image` | Upload single image |
| POST | `/api/cms/admin/upload/multiple` | Upload multiple images |
| DELETE | `/api/cms/admin/upload/image` | Delete image |

**CRUD Endpoints Pattern:**
- `GET /api/cms/admin/{model}` - List all
- `POST /api/cms/admin/{model}` - Create
- `GET /api/cms/admin/{model}/{id}` - Show
- `PUT /api/cms/admin/{model}/{id}` - Update
- `DELETE /api/cms/admin/{model}/{id}` - Delete

**Available Models:**
heroes, features, services, stats, testimonials, achievements, announcements, gallery, facilities, organization, news-categories, contact-info, contacts, support-services, social-media, service-stats, about-vision-mission, service-details, service-categories, office-locations, awards

## 🔐 Authentication & Authorization

### Roles
- **SUPERADMIN**: Full access to all CMS features
- **ADMIN**: Full access to all CMS features
- **USER**: No CMS access (read-only public endpoints)

### Headers Required for Admin Endpoints
```
Authorization: Bearer {token}
Content-Type: application/json
```

## 💾 Database Schema

### Common Fields
Hampir semua tabel memiliki field:
- `is_active` (boolean) - Status aktif/nonaktif
- `order` (integer) - Urutan tampilan
- `created_at`, `updated_at` - Timestamps

### Key Tables

**cms_news**
- Berita dengan kategori, slug, views counter
- Relasi: belongsTo CmsNewsCategory

**cms_service_details**
- Detail layanan dengan requirements & process (JSON)
- Relasi: belongsTo CmsServiceCategory

**cms_organization_structure**
- Struktur hierarki dengan parent-child
- Relasi: belongsTo parent, hasMany children

**cms_contact_messages**
- Form kontak dengan reply functionality
- Fields: is_read, replied_at, reply_message

**cms_announcements**
- Pengumuman dengan periode aktif
- Fields: start_date, end_date, priority, type

## 📝 Usage Examples

### Create News
```php
POST /api/cms/admin/news
{
  "category_id": 1,
  "title": "Judul Berita",
  "excerpt": "Ringkasan",
  "content": "Konten lengkap...",
  "featured_image": "/storage/cms/news/image.jpg",
  "author": "Admin",
  "published_at": "2026-02-19 10:00:00",
  "is_published": true
}
```

### Upload Image
```php
POST /api/cms/admin/upload/image
Content-Type: multipart/form-data

image: [file]
folder: "news"
```

### Search
```php
GET /api/cms/search?q=perizinan

Response:
{
  "news": [...],
  "services": [...]
}
```

### Submit Contact Form
```php
POST /api/cms/contact-messages
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "08123456789",
  "subject": "Pertanyaan",
  "message": "Isi pesan..."
}
```

## 🧪 Testing

Lihat dokumentasi lengkap di: `docs/14-cms-testing-guide.md`

### Quick Test
```bash
# Test public endpoint
curl http://localhost:8000/api/cms/homepage

# Test admin endpoint (after login)
curl http://localhost:8000/api/cms/admin/statistics/dashboard \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## 📊 Features Detail

### 1. Homepage Aggregator
Endpoint `/api/cms/homepage` mengembalikan semua data yang dibutuhkan homepage dalam 1 request:
- Heroes, Features, Services, Stats, Testimonials
- Latest 3 news
- Active announcements

### 2. Search Functionality
- Search across news (title, excerpt, content)
- Search across services (title, description)
- Filter by category
- Pagination support

### 3. Image Upload
- Single & multiple upload
- Organized by folder (news, gallery, heroes, etc)
- Auto-generate unique filename
- Delete functionality

### 4. Statistics Dashboard
- Total & published news
- Total & unread messages
- Active announcements count
- Recent news & messages
- News views statistics

### 5. Contact Messages
- Public submission
- Admin can mark as read
- Reply functionality
- Email notification (optional)

## 🔧 Customization

### Add New CMS Model

1. **Create Migration**
```bash
php artisan make:migration create_cms_custom_table
```

2. **Create Model**
```php
// app/Models/CmsCustom.php
class CmsCustom extends Model {
    protected $fillable = [...];
    protected $casts = ['is_active' => 'boolean'];
}
```

3. **Add to Routes**
```php
// routes/api.php
Route::get('/cms/custom', fn() => (new CmsGenericController(CmsCustom::class))->index());
```

4. **Add to Seeder**
```php
// database/seeders/CmsSeeder.php
CmsCustom::create([...]);
```

## 📖 Documentation

- [API Documentation](13-cms-api-documentation.md)
- [Testing Guide](14-cms-testing-guide.md)
- [Main README](README.md)

## 🎉 Summary

Backend CMS DPMPTSP sudah lengkap dengan:
- ✅ 23 Models
- ✅ 10+ Controllers
- ✅ 50+ API Endpoints
- ✅ Request Validation
- ✅ Resources
- ✅ Seeders
- ✅ Upload Handler
- ✅ Search Functionality
- ✅ Statistics Dashboard
- ✅ Complete Documentation

Siap digunakan untuk frontend integration! 🚀
