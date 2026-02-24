# 1. Pengenalan dan Overview Laravel API Starter Kit

## Apa itu Laravel API Starter Kit?

Laravel API Starter Kit adalah sebuah backend API yang dibangun menggunakan framework Laravel yang menyediakan fitur-fitur dasar yang umum dibutuhkan dalam pengembangan aplikasi web modern. Starter kit ini dirancang untuk mempercepat proses development dengan menyediakan foundation yang solid dan siap pakai.

## Fitur Utama

### 1. Authentication System
- **User Registration**: Pendaftaran user baru dengan validasi
- **User Login**: Sistem login dengan token-based authentication
- **User Logout**: Logout dengan invalidasi token
- **Token Management**: Menggunakan Laravel Sanctum untuk API token

### 2. Profile Management
- **View Profile**: Melihat informasi profil user yang sedang login
- **Update Profile**: Mengubah informasi profil (nama, email)
- **Change Password**: Mengubah password dengan validasi password lama

### 3. User Management (Admin Only)
- **List Users**: Melihat daftar semua user dengan pagination
- **Create User**: Membuat user baru (admin dapat set role)
- **View User**: Melihat detail user tertentu
- **Update User**: Mengubah informasi user
- **Delete User**: Menghapus user dari sistem

## Teknologi yang Digunakan

### Backend Framework
- **Laravel 12**: Framework PHP modern dengan fitur lengkap
- **Laravel Sanctum**: Package untuk API authentication
- **SQLite**: Database ringan untuk development

### Security Features
- **Token-based Authentication**: Menggunakan Bearer token
- **Password Hashing**: Bcrypt untuk enkripsi password
- **Role-based Access Control**: Sistem role admin dan user
- **Input Validation**: Validasi ketat untuk semua input
- **CORS Support**: Cross-Origin Resource Sharing untuk frontend

### API Design
- **RESTful API**: Mengikuti standar REST API
- **JSON Response**: Semua response dalam format JSON
- **HTTP Status Codes**: Penggunaan status code yang tepat
- **Error Handling**: Penanganan error yang konsisten

## Arsitektur Aplikasi

### MVC Pattern
```
├── Models/
│   └── User.php (Data layer)
├── Controllers/
│   ├── AuthController.php (Authentication logic)
│   ├── ProfileController.php (Profile management)
│   └── UserController.php (User management)
├── Middleware/
│   ├── AdminMiddleware.php (Admin access control)
│   └── Cors.php (CORS handling)
└── Routes/
    └── api.php (API endpoints)
```

### Database Schema
```
Users Table:
├── id (Primary Key)
├── name (String)
├── email (String, Unique)
├── password (Hashed)
├── role (String: 'user'|'admin')
├── email_verified_at (Timestamp)
├── created_at (Timestamp)
└── updated_at (Timestamp)

Personal Access Tokens Table (Sanctum):
├── id (Primary Key)
├── tokenable_type (String)
├── tokenable_id (Integer)
├── name (String)
├── token (String, Hashed)
├── abilities (Text)
├── last_used_at (Timestamp)
├── expires_at (Timestamp)
├── created_at (Timestamp)
└── updated_at (Timestamp)
```

## Target Penggunaan

### Frontend Compatibility
Starter kit ini dirancang untuk dapat digunakan dengan berbagai jenis frontend:
- **React.js**: Single Page Application
- **Vue.js**: Progressive web framework
- **Next.js**: React framework dengan SSR
- **Svelte**: Compile-time framework
- **Mobile Apps**: React Native, Flutter, Native iOS/Android
- **Desktop Apps**: Electron, Tauri

### Use Cases
- **Web Applications**: Aplikasi web dengan autentikasi
- **Mobile Backend**: Backend untuk aplikasi mobile
- **Admin Dashboard**: Sistem admin dengan user management
- **Multi-tenant Applications**: Aplikasi dengan multiple user roles
- **API-first Applications**: Aplikasi yang mengutamakan API

## Keunggulan Starter Kit

### 1. Ready to Use
- Setup minimal, langsung bisa digunakan
- Konfigurasi default yang optimal
- Database seeder untuk admin user

### 2. Scalable Architecture
- Struktur kode yang terorganisir
- Separation of concerns yang jelas
- Mudah untuk ditambahkan fitur baru

### 3. Security First
- Token-based authentication
- Role-based access control
- Input validation dan sanitization
- Password hashing yang aman

### 4. Developer Friendly
- Dokumentasi lengkap
- Code yang mudah dibaca
- Error handling yang informatif
- API response yang konsisten

### 5. Production Ready
- CORS configuration
- Environment-based configuration
- Database migration system
- Proper error logging

## Struktur Dokumentasi

Dokumentasi ini terdiri dari beberapa bagian:

1. **Pengenalan dan Overview** (Dokumen ini)
2. **Setup dan Instalasi**
3. **Konfigurasi Database dan Migration**
4. **Authentication System**
5. **Profile Management**
6. **User Management**
7. **Middleware dan Security**
8. **API Endpoints dan Testing**
9. **Frontend Integration**
10. **Deployment dan Production**

Setiap bagian akan membahas secara detail implementasi, kode, dan cara penggunaan fitur-fitur yang tersedia dalam starter kit ini.