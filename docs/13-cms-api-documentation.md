# Dokumentasi API CMS DPMPTSP

## Overview
API CMS menyediakan endpoint untuk mengelola konten website DPMPTSP, termasuk berita, layanan, galeri, dan informasi lainnya.

## Base URL
```
http://localhost:8000/api/cms
```

## Authentication
- Public endpoints: Tidak memerlukan autentikasi
- Admin endpoints: Memerlukan token Bearer dan role SUPERADMIN/ADMIN

---

## Public Endpoints

### 1. Homepage Data
Mendapatkan semua data untuk homepage (heroes, features, services, stats, testimonials, news, announcements)

**Endpoint:** `GET /cms/homepage`

**Response:**
```json
{
  "heroes": [...],
  "features": [...],
  "services": [...],
  "stats": [...],
  "testimonials": [...],
  "latest_news": [...],
  "announcements": [...]
}
```

### 2. About Page Data
**Endpoint:** `GET /cms/about`

**Response:**
```json
{
  "about": {
    "about_title": "Tentang DPMPTSP",
    "about_content": "...",
    "vision_content": "...",
    "mission_content": "..."
  },
  "stats": [...]
}
```

### 3. Contact Page Data
**Endpoint:** `GET /cms/contact`

**Response:**
```json
{
  "contact_info": {
    "address": "...",
    "phone": "...",
    "email": "...",
    "working_hours": "..."
  }
}
```

### 4. News List
**Endpoint:** `GET /cms/news`

**Query Parameters:**
- `page` (optional): Nomor halaman (default: 1)
- `per_page` (optional): Jumlah item per halaman (default: 10)

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "category": {
        "id": 1,
        "name": "Berita Umum",
        "slug": "berita-umum"
      },
      "title": "Judul Berita",
      "slug": "judul-berita",
      "excerpt": "Ringkasan berita...",
      "featured_image": "/images/news-1.jpg",
      "author": "Admin",
      "published_at": "2026-02-19 10:00:00",
      "views": 150
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 50,
    "per_page": 10
  }
}
```

### 5. News Detail
**Endpoint:** `GET /cms/news/{slug}`

**Response:**
```json
{
  "id": 1,
  "category": {...},
  "title": "Judul Berita",
  "slug": "judul-berita",
  "content": "Konten lengkap berita...",
  "featured_image": "/images/news-1.jpg",
  "author": "Admin",
  "published_at": "2026-02-19 10:00:00",
  "views": 151
}
```

### 6. Submit Contact Message
**Endpoint:** `POST /cms/contact-messages`

**Request Body:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "08123456789",
  "subject": "Pertanyaan tentang perizinan",
  "message": "Saya ingin bertanya..."
}
```

**Response:**
```json
{
  "message": "Message sent successfully",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2026-02-19 10:00:00"
  }
}
```

### 7. Public Read-Only Endpoints
Semua endpoint berikut mengembalikan data yang aktif (is_active = true):

- `GET /cms/heroes` - Daftar hero banners
- `GET /cms/features` - Daftar fitur unggulan
- `GET /cms/services` - Daftar layanan
- `GET /cms/stats` - Statistik
- `GET /cms/testimonials` - Testimoni
- `GET /cms/achievements` - Pencapaian
- `GET /cms/announcements` - Pengumuman
- `GET /cms/gallery` - Galeri foto
- `GET /cms/facilities` - Fasilitas
- `GET /cms/organization` - Struktur organisasi
- `GET /cms/news-categories` - Kategori berita
- `GET /cms/contact-info` - Informasi kontak
- `GET /cms/contacts` - Kontak detail
- `GET /cms/support-services` - Layanan pendukung
- `GET /cms/social-media` - Media sosial
- `GET /cms/service-stats` - Statistik layanan
- `GET /cms/about-vision-mission` - Visi misi
- `GET /cms/service-details` - Detail layanan
- `GET /cms/service-categories` - Kategori layanan
- `GET /cms/office-locations` - Lokasi kantor
- `GET /cms/awards` - Penghargaan

---

## Admin Endpoints

**Base URL:** `/api/cms/admin`

**Headers Required:**
```
Authorization: Bearer {token}
Content-Type: application/json
```

### 1. Heroes Management

**List All Heroes**
```
GET /cms/admin/heroes
```

**Create Hero**
```
POST /cms/admin/heroes
```
Body:
```json
{
  "title": "Hero Title",
  "subtitle": "Subtitle",
  "description": "Description",
  "image": "/images/hero.jpg",
  "cta_text": "Learn More",
  "cta_link": "/services",
  "is_active": true,
  "order": 1
}
```

**Update Hero**
```
PUT /cms/admin/heroes/{id}
```

**Delete Hero**
```
DELETE /cms/admin/heroes/{id}
```

### 2. News Management

**Create News**
```
POST /cms/admin/news
```
Body:
```json
{
  "category_id": 1,
  "title": "News Title",
  "excerpt": "Short description",
  "content": "Full content...",
  "featured_image": "/images/news.jpg",
  "author": "Admin Name",
  "published_at": "2026-02-19 10:00:00",
  "is_published": true
}
```

**Update News**
```
PUT /cms/admin/news/{id}
```

**Delete News**
```
DELETE /cms/admin/news/{id}
```

### 3. Contact Messages Management

**List Messages**
```
GET /cms/admin/contact-messages
```

**Mark as Read**
```
POST /cms/admin/contact-messages/{id}/read
```

**Reply to Message**
```
POST /cms/admin/contact-messages/{id}/reply
```
Body:
```json
{
  "reply_message": "Terima kasih atas pertanyaan Anda..."
}
```

### 4. Generic CRUD Operations

Semua model CMS memiliki endpoint CRUD standar:

**Pattern:**
- `GET /cms/admin/{model}` - List all (termasuk yang tidak aktif)
- `POST /cms/admin/{model}` - Create new
- `GET /cms/admin/{model}/{id}` - Get by ID
- `PUT /cms/admin/{model}/{id}` - Update
- `DELETE /cms/admin/{model}/{id}` - Delete

**Available Models:**
- features
- services
- stats
- testimonials
- achievements
- announcements
- gallery
- facilities
- organization
- news-categories
- contact-info
- contacts
- support-services
- social-media
- service-stats
- about-vision-mission
- service-details
- service-categories
- office-locations
- awards

**Example - Create Feature:**
```
POST /cms/admin/features
```
Body:
```json
{
  "title": "Feature Title",
  "description": "Feature description",
  "icon": "icon-name",
  "is_active": true,
  "order": 1
}
```

---

## Common Response Codes

- `200 OK` - Request berhasil
- `201 Created` - Resource berhasil dibuat
- `400 Bad Request` - Validasi gagal
- `401 Unauthorized` - Token tidak valid atau tidak ada
- `403 Forbidden` - Tidak memiliki akses
- `404 Not Found` - Resource tidak ditemukan
- `500 Internal Server Error` - Error server

---

## Testing dengan Postman/Thunder Client

### 1. Public Endpoint Test
```bash
GET http://localhost:8000/api/cms/homepage
```

### 2. Admin Endpoint Test
```bash
# Login terlebih dahulu
POST http://localhost:8000/api/login
Body: {
  "email": "admin@example.com",
  "password": "password"
}

# Gunakan token dari response
GET http://localhost:8000/api/cms/admin/heroes
Headers: {
  "Authorization": "Bearer {your_token}"
}
```

---

## Migration & Seeding

Jalankan perintah berikut untuk setup database CMS:

```bash
# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed --class=CmsSeeder

# Atau seed semua
php artisan db:seed
```

---

## Notes

1. Semua endpoint public hanya menampilkan data dengan `is_active = true`
2. Admin endpoint menampilkan semua data termasuk yang tidak aktif
3. Field `order` digunakan untuk mengurutkan tampilan
4. Slug otomatis dibuat dari title untuk News dan Service Details
5. Views pada News otomatis bertambah saat detail dibuka
6. Contact messages tidak bisa dihapus, hanya bisa ditandai sebagai read
