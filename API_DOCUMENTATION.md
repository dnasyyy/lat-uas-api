# CRUD API Data Diri Documentation

## Overview
API untuk mengelola data diri dengan field: nama, nobp, dan jurusan.

## Base URL
```
http://localhost:8000/api
```

## Endpoints

### 1. GET All Data - Mengambil semua data
```
GET /api/data-diri
```

**Response Success (200):**
```json
{
    "success": true,
    "message": "Data berhasil diambil",
    "data": [
        {
            "id": 1,
            "nama": "John Doe",
            "nobp": "1234567890",
            "jurusan": "Teknik Informatika",
            "created_at": "2024-08-04T02:04:32.000000Z",
            "updated_at": "2024-08-04T02:04:32.000000Z"
        }
    ]
}
```

### 2. POST - Menambah data baru
```
POST /api/data-diri
Content-Type: application/json
```

**Request Body:**
```json
{
    "nama": "John Doe",
    "nobp": "1234567890",
    "jurusan": "Teknik Informatika"
}
```

**Response Success (201):**
```json
{
    "success": true,
    "message": "Data berhasil ditambahkan",
    "data": {
        "id": 1,
        "nama": "John Doe",
        "nobp": "1234567890",
        "jurusan": "Teknik Informatika",
        "created_at": "2024-08-04T02:04:32.000000Z",
        "updated_at": "2024-08-04T02:04:32.000000Z"
    }
}
```

**Response Error (422) - Validation Failed:**
```json
{
    "success": false,
    "message": "Validasi gagal",
    "errors": {
        "nama": ["The nama field is required."],
        "nobp": ["The nobp has already been taken."]
    }
}
```

### 3. GET Single Data - Mengambil data berdasarkan ID
```
GET /api/data-diri/{id}
```

**Response Success (200):**
```json
{
    "success": true,
    "message": "Data berhasil diambil",
    "data": {
        "id": 1,
        "nama": "John Doe",
        "nobp": "1234567890",
        "jurusan": "Teknik Informatika",
        "created_at": "2024-08-04T02:04:32.000000Z",
        "updated_at": "2024-08-04T02:04:32.000000Z"
    }
}
```

**Response Error (404):**
```json
{
    "success": false,
    "message": "Data tidak ditemukan",
    "error": "No query results for model [App\\Models\\DataDiri] 1"
}
```

### 4. PUT - Update data berdasarkan ID
```
PUT /api/data-diri/{id}
Content-Type: application/json
```

**Request Body (semua field opsional):**
```json
{
    "nama": "Jane Doe",
    "nobp": "0987654321",
    "jurusan": "Sistem Informasi"
}
```

**Response Success (200):**
```json
{
    "success": true,
    "message": "Data berhasil diperbarui",
    "data": {
        "id": 1,
        "nama": "Jane Doe",
        "nobp": "0987654321",
        "jurusan": "Sistem Informasi",
        "created_at": "2024-08-04T02:04:32.000000Z",
        "updated_at": "2024-08-04T02:10:15.000000Z"
    }
}
```

### 5. DELETE - Hapus data berdasarkan ID
```
DELETE /api/data-diri/{id}
```

**Response Success (200):**
```json
{
    "success": true,
    "message": "Data berhasil dihapus"
}
```

## Validation Rules

### Field Requirements:
- **nama**: Required, string, maksimal 255 karakter
- **nobp**: Required, string, maksimal 255 karakter, harus unique
- **jurusan**: Required, string, maksimal 255 karakter

## Error Responses

### 422 - Validation Error
```json
{
    "success": false,
    "message": "Validasi gagal",
    "errors": {
        "field_name": ["Error message"]
    }
}
```

### 404 - Not Found
```json
{
    "success": false,
    "message": "Data tidak ditemukan",
    "error": "Error details"
}
```

### 500 - Server Error
```json
{
    "success": false,
    "message": "Error message",
    "error": "Error details"
}
```

## Testing dengan cURL

### 1. Tambah Data Baru
```bash
curl -X POST http://localhost:8000/api/data-diri \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "John Doe",
    "nobp": "1234567890",
    "jurusan": "Teknik Informatika"
  }'
```

### 2. Ambil Semua Data
```bash
curl -X GET http://localhost:8000/api/data-diri
```

### 3. Ambil Data Berdasarkan ID
```bash
curl -X GET http://localhost:8000/api/data-diri/1
```

### 4. Update Data
```bash
curl -X PUT http://localhost:8000/api/data-diri/1 \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "Jane Doe Updated"
  }'
```

### 5. Hapus Data
```bash
curl -X DELETE http://localhost:8000/api/data-diri/1
```

## Setup Database

1. Pastikan database server berjalan (MySQL/MariaDB)
2. Konfigurasi file `.env` dengan setting database yang benar
3. Jalankan migration:
```bash
php artisan migrate
```

## Testing dengan Postman

Import collection berikut atau buat request manual sesuai dokumentasi di atas:

1. **GET** `http://localhost:8000/api/data-diri` - Get all data
2. **POST** `http://localhost:8000/api/data-diri` - Create new data
3. **GET** `http://localhost:8000/api/data-diri/{id}` - Get single data
4. **PUT** `http://localhost:8000/api/data-diri/{id}` - Update data
5. **DELETE** `http://localhost:8000/api/data-diri/{id}` - Delete data
