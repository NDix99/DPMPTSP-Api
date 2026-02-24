# 🚀 Quick Start - CMS Backend DPMPTSP

## Setup dalam 3 Langkah

### 1️⃣ Setup Database
```bash
php artisan migrate:fresh --seed
```

### 2️⃣ Start Server
```bash
php artisan serve
```

### 3️⃣ Test API
```bash
curl http://localhost:8000/api/cms/homepage
```

---

## 🔑 Default Credentials

**Admin:**
- Email: `admin@example.com`
- Password: `password`

**Login:**
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
```

---

## 📌 Most Used Endpoints

### Public (No Auth)
```bash
# Homepage dengan semua data
GET /api/cms/homepage

# Berita
GET /api/cms/news
GET /api/cms/news/{slug}

# Layanan
GET /api/cms/service-categories-list
GET /api/cms/service/{slug}

# Search
GET /api/cms/search?q=keyword

# Submit Contact
POST /api/cms/contact-messages
```

### Admin (Auth Required)
```bash
# Dashboard Stats
GET /api/cms/admin/statistics/dashboard

# Upload Image
POST /api/cms/admin/upload/image

# Create News
POST /api/cms/admin/news

# Manage Heroes
GET /api/cms/admin/heroes
POST /api/cms/admin/heroes
PUT /api/cms/admin/heroes/{id}
DELETE /api/cms/admin/heroes/{id}
```

---

## 📚 Documentation

1. **API Documentation**: `docs/13-cms-api-documentation.md`
2. **Testing Guide**: `docs/14-cms-testing-guide.md`
3. **Complete README**: `docs/CMS-README.md`
4. **Summary**: `CMS-COMPLETE-SUMMARY.md`

---

## 🧪 Quick Test

```bash
# Run test script
bash cms-test.sh

# Or import Postman collection
# File: postman-collection.json
```

---

## 💡 Common Tasks

### Create News
```json
POST /api/cms/admin/news
{
  "category_id": 1,
  "title": "Judul Berita",
  "content": "Konten...",
  "is_published": true
}
```

### Upload Image
```bash
POST /api/cms/admin/upload/image
Content-Type: multipart/form-data

image: [file]
folder: "news"
```

### Search
```bash
GET /api/cms/search?q=perizinan
```

---

## ✅ What's Included

- ✅ 23 CMS Models
- ✅ 11 Controllers
- ✅ 50+ API Endpoints
- ✅ Image Upload
- ✅ Search Feature
- ✅ Statistics Dashboard
- ✅ Complete Documentation
- ✅ Sample Data

---

## 🎯 Ready to Use!

Backend CMS sudah lengkap dan siap diintegrasikan dengan frontend.

**Happy Coding! 🚀**
