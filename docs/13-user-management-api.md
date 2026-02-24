# User Management API

## Overview
API untuk mengelola user dengan role-based access control (RBAC). Hanya SUPERADMIN dan ADMIN yang dapat mengakses endpoint ini.

## Authentication
Semua endpoint memerlukan authentication menggunakan Laravel Sanctum token.

Header yang diperlukan:
```
Authorization: Bearer {token}
Accept: application/json
```

## Endpoints

### 1. List Users
**GET** `/api/manage/users`

Query Parameters:
- `role` (optional): Filter by role (SUPERADMIN, ADMIN, VERIFIKATOR, USER)
- `dinas_id` (optional): Filter by dinas ID
- `search` (optional): Search by name or email
- `per_page` (optional): Items per page (default: 15)
- `page` (optional): Page number

Response:
```json
{
  "data": [
    {
      "id": 1,
      "name": "Super Admin",
      "email": "superadmin@example.com",
      "role": "SUPERADMIN",
      "dinas_id": null,
      "dinas": null,
      "email_verified_at": "2026-02-19T10:00:00.000000Z",
      "created_at": "2026-02-19T10:00:00.000000Z",
      "updated_at": "2026-02-19T10:00:00.000000Z"
    }
  ],
  "links": {...},
  "meta": {...}
}
```

### 2. Create User
**POST** `/api/manage/users`

Request Body:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "USER",
  "dinas_id": 1
}
```

Validation Rules:
- `name`: required, string, max 255
- `email`: required, email, unique
- `password`: required, min 8, confirmed
- `role`: required, in (SUPERADMIN, ADMIN, VERIFIKATOR, USER)
- `dinas_id`: nullable, exists in dinas table

Response: (201 Created)
```json
{
  "data": {
    "id": 5,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "USER",
    "dinas_id": 1,
    "dinas": {
      "id": 1,
      "code": "DPMPTSP",
      "name": "Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu",
      "description": "Dinas utama"
    },
    "email_verified_at": null,
    "created_at": "2026-02-19T10:00:00.000000Z",
    "updated_at": "2026-02-19T10:00:00.000000Z"
  }
}
```

### 3. Show User
**GET** `/api/manage/users/{id}`

Response:
```json
{
  "data": {
    "id": 1,
    "name": "Super Admin",
    "email": "superadmin@example.com",
    "role": "SUPERADMIN",
    "dinas_id": null,
    "dinas": null,
    "email_verified_at": "2026-02-19T10:00:00.000000Z",
    "created_at": "2026-02-19T10:00:00.000000Z",
    "updated_at": "2026-02-19T10:00:00.000000Z"
  }
}
```

### 4. Update User
**PUT** `/api/manage/users/{id}`

Request Body (all fields optional):
```json
{
  "name": "John Doe Updated",
  "email": "john.updated@example.com",
  "password": "newpassword123",
  "password_confirmation": "newpassword123",
  "role": "ADMIN",
  "dinas_id": 2
}
```

Response:
```json
{
  "data": {
    "id": 5,
    "name": "John Doe Updated",
    "email": "john.updated@example.com",
    "role": "ADMIN",
    "dinas_id": 2,
    "dinas": {...},
    "email_verified_at": null,
    "created_at": "2026-02-19T10:00:00.000000Z",
    "updated_at": "2026-02-19T10:30:00.000000Z"
  }
}
```

### 5. Delete User
**DELETE** `/api/manage/users/{id}`

Response:
```json
{
  "message": "User berhasil dihapus."
}
```

Note: User tidak dapat menghapus akun sendiri.

## Dinas Endpoints

### 1. List Dinas
**GET** `/api/dinas`

Response:
```json
{
  "data": [
    {
      "id": 1,
      "code": "DPMPTSP",
      "name": "Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu",
      "description": "Dinas utama",
      "users_count": 2,
      "created_at": "2026-02-19T10:00:00.000000Z",
      "updated_at": "2026-02-19T10:00:00.000000Z"
    }
  ]
}
```

### 2. Show Dinas
**GET** `/api/dinas/{id}`

Response:
```json
{
  "data": {
    "id": 1,
    "code": "DPMPTSP",
    "name": "Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu",
    "description": "Dinas utama",
    "users_count": 2,
    "created_at": "2026-02-19T10:00:00.000000Z",
    "updated_at": "2026-02-19T10:00:00.000000Z"
  }
}
```

## Error Responses

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
  "message": "Forbidden. Insufficient permissions."
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["Email sudah terdaftar."],
    "password": ["Password minimal 8 karakter."]
  }
}
```

### 404 Not Found
```json
{
  "message": "User not found."
}
```

## Role Hierarchy
- **SUPERADMIN**: Full access to all features
- **ADMIN**: Can manage users and content
- **VERIFIKATOR**: Can verify submissions
- **USER**: Regular user with limited access

## Testing dengan cURL

### Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "superadmin@example.com",
    "password": "password"
  }'
```

### List Users
```bash
curl -X GET http://localhost:8000/api/manage/users \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

### Create User
```bash
curl -X POST http://localhost:8000/api/manage/users \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "USER",
    "dinas_id": 1
  }'
```

### Update User
```bash
curl -X PUT http://localhost:8000/api/manage/users/5 \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated Name",
    "role": "ADMIN"
  }'
```

### Delete User
```bash
curl -X DELETE http://localhost:8000/api/manage/users/5 \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```
