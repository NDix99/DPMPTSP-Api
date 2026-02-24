# CMS Testing Guide

## Setup Testing Environment

### 1. Jalankan Migration dan Seeder
```bash
# Fresh migration dengan seeder
php artisan migrate:fresh --seed

# Atau hanya seeder CMS
php artisan db:seed --class=CmsSeeder
```

### 2. Jalankan Server
```bash
php artisan serve
```

---

## Testing Public Endpoints

### 1. Homepage Data
```bash
curl http://localhost:8000/api/cms/homepage
```

**Expected Response:**
- heroes: Array of hero banners
- features: Array of features
- services: Array of services
- stats: Array of statistics
- testimonials: Array of testimonials
- latest_news: Array of 3 latest news
- announcements: Array of active announcements

### 2. News List
```bash
# Get all news
curl http://localhost:8000/api/cms/news

# Get news with pagination
curl http://localhost:8000/api/cms/news?page=1&per_page=5
```

### 3. News Detail
```bash
curl http://localhost:8000/api/cms/news/peluncuran-sistem-perizinan-online-terbaru
```

### 4. Service Categories
```bash
curl http://localhost:8000/api/cms/service-categories-list
```

### 5. Service Category Details
```bash
curl http://localhost:8000/api/cms/service-category/perizinan-usaha
```

### 6. Service Detail
```bash
curl http://localhost:8000/api/cms/service/izin-usaha-mikro-kecil
```

### 7. Gallery
```bash
# All gallery
curl http://localhost:8000/api/cms/gallery-list

# Filter by category
curl http://localhost:8000/api/cms/gallery-list?category=Fasilitas

# Get categories
curl http://localhost:8000/api/cms/gallery/categories
```

### 8. Active Announcements
```bash
curl http://localhost:8000/api/cms/announcements/active
```

### 9. Search
```bash
# General search
curl "http://localhost:8000/api/cms/search?q=perizinan"

# Search news only
curl "http://localhost:8000/api/cms/search/news?q=sistem&category_id=1"
```

### 10. Submit Contact Message
```bash
curl -X POST http://localhost:8000/api/cms/contact-messages \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "08123456789",
    "subject": "Pertanyaan Perizinan",
    "message": "Saya ingin bertanya tentang perizinan usaha"
  }'
```

---

## Testing Admin Endpoints

### 1. Login sebagai Admin
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'
```

**Save the token from response!**

### 2. Get CMS Dashboard Statistics
```bash
curl http://localhost:8000/api/cms/admin/statistics/dashboard \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 3. Create Hero Banner
```bash
curl -X POST http://localhost:8000/api/cms/admin/heroes \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "New Hero Banner",
    "subtitle": "Subtitle here",
    "description": "Description here",
    "image": "/images/hero-new.jpg",
    "cta_text": "Learn More",
    "cta_link": "/services",
    "is_active": true,
    "order": 2
  }'
```

### 4. Update Hero Banner
```bash
curl -X PUT http://localhost:8000/api/cms/admin/heroes/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Updated Hero Title",
    "is_active": false
  }'
```

### 5. Delete Hero Banner
```bash
curl -X DELETE http://localhost:8000/api/cms/admin/heroes/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 6. Create News
```bash
curl -X POST http://localhost:8000/api/cms/admin/news \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "category_id": 1,
    "title": "Berita Terbaru",
    "excerpt": "Ringkasan berita",
    "content": "Konten lengkap berita...",
    "featured_image": "/images/news-new.jpg",
    "author": "Admin",
    "published_at": "2026-02-19 10:00:00",
    "is_published": true
  }'
```

### 7. Upload Image
```bash
curl -X POST http://localhost:8000/api/cms/admin/upload/image \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -F "image=@/path/to/image.jpg" \
  -F "folder=news"
```

### 8. Get Contact Messages
```bash
curl http://localhost:8000/api/cms/admin/contact-messages \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 9. Mark Message as Read
```bash
curl -X POST http://localhost:8000/api/cms/admin/contact-messages/1/read \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### 10. Reply to Message
```bash
curl -X POST http://localhost:8000/api/cms/admin/contact-messages/1/reply \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "reply_message": "Terima kasih atas pertanyaan Anda. Berikut penjelasannya..."
  }'
```

### 11. Create Service Category
```bash
curl -X POST http://localhost:8000/api/cms/admin/service-categories \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Perizinan Investasi",
    "description": "Layanan perizinan untuk investasi",
    "icon": "trending-up",
    "is_active": true,
    "order": 2
  }'
```

### 12. Create Service Detail
```bash
curl -X POST http://localhost:8000/api/cms/admin/service-details \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "category_id": 1,
    "title": "Izin Usaha Baru",
    "description": "Perizinan untuk usaha baru",
    "requirements": ["KTP", "NPWP", "Akta Perusahaan"],
    "process": ["Daftar", "Upload Dokumen", "Verifikasi", "Terbit"],
    "duration": "5 hari kerja",
    "cost": "Gratis",
    "contact_person": "Bagian Perizinan",
    "is_active": true,
    "order": 1
  }'
```

### 13. Create Announcement
```bash
curl -X POST http://localhost:8000/api/cms/admin/announcements \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Pengumuman Penting",
    "content": "Isi pengumuman...",
    "type": "warning",
    "priority": 5,
    "start_date": "2026-02-19",
    "end_date": "2026-03-19",
    "is_active": true
  }'
```

### 14. Get News Statistics
```bash
curl http://localhost:8000/api/cms/admin/statistics/news \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## Testing dengan Postman

### Import Collection
Buat collection baru di Postman dengan struktur:

```
DPMPTSP CMS API
├── Public
│   ├── Homepage
│   ├── News List
│   ├── News Detail
│   ├── Services
│   ├── Gallery
│   ├── Search
│   └── Contact Message
└── Admin
    ├── Auth
    │   └── Login
    ├── Heroes
    │   ├── List
    │   ├── Create
    │   ├── Update
    │   └── Delete
    ├── News
    │   ├── Create
    │   ├── Update
    │   └── Delete
    ├── Upload
    │   ├── Single Image
    │   └── Multiple Images
    └── Statistics
        ├── Dashboard
        └── News Stats
```

### Environment Variables
```
base_url: http://localhost:8000/api
token: (akan diisi setelah login)
```

---

## Common Issues & Solutions

### 1. 401 Unauthorized
**Problem:** Token tidak valid atau expired
**Solution:** Login ulang dan update token

### 2. 403 Forbidden
**Problem:** User tidak memiliki role yang sesuai
**Solution:** Pastikan user memiliki role SUPERADMIN atau ADMIN

### 3. 404 Not Found
**Problem:** Endpoint atau resource tidak ditemukan
**Solution:** Periksa URL dan pastikan resource exists

### 4. 422 Validation Error
**Problem:** Data yang dikirim tidak sesuai validasi
**Solution:** Periksa field yang required dan format data

### 5. 500 Internal Server Error
**Problem:** Error di server
**Solution:** Cek log Laravel di `storage/logs/laravel.log`

---

## Automated Testing

### Create Test File
```bash
php artisan make:test CmsTest
```

### Example Test
```php
public function test_can_get_homepage_data()
{
    $response = $this->get('/api/cms/homepage');
    
    $response->assertStatus(200)
        ->assertJsonStructure([
            'heroes',
            'features',
            'services',
            'stats',
            'testimonials',
            'latest_news',
            'announcements'
        ]);
}

public function test_admin_can_create_news()
{
    $admin = User::factory()->create(['role' => 'ADMIN']);
    
    $response = $this->actingAs($admin, 'sanctum')
        ->postJson('/api/cms/admin/news', [
            'category_id' => 1,
            'title' => 'Test News',
            'content' => 'Test content',
            'is_published' => true
        ]);
    
    $response->assertStatus(201);
}
```

### Run Tests
```bash
php artisan test
```

---

## Performance Testing

### Check Response Time
```bash
curl -w "@curl-format.txt" -o /dev/null -s http://localhost:8000/api/cms/homepage
```

### curl-format.txt
```
time_namelookup:  %{time_namelookup}\n
time_connect:  %{time_connect}\n
time_appconnect:  %{time_appconnect}\n
time_pretransfer:  %{time_pretransfer}\n
time_redirect:  %{time_redirect}\n
time_starttransfer:  %{time_starttransfer}\n
----------\n
time_total:  %{time_total}\n
```
