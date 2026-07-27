# Fresh — CI3 HMVC Starter Project

Starter project bersih berbasis **CodeIgniter 3** dengan **HMVC (Modular Extensions)** dan **JWT Authentication**.

---

## Tech Stack

| Komponen | Detail |
|---|---|
| Framework | CodeIgniter 3 |
| Architecture | HMVC (Modular Extensions / Wiredesignz) |
| Auth | JWT (Firebase JWT — HS256) |
| Database | MySQL (multi-connection) |
| Session | File-based CI Session |
| Environment | Laragon (tanpa Docker) |

---

## Struktur Folder

```
fresh/
├── application/
│   ├── config/
│   │   ├── config.php          — Konfigurasi utama CI3
│   │   ├── database.php        — Multi-connection: db_tds (MySQL) + hris (Oracle)
│   │   ├── routes.php          — Route definitions
│   │   ├── autoload.php        — Autoload libraries, helpers
│   │   └── jwt.php             — JWT secret key & config
│   │
│   ├── core/
│   │   ├── MY_Controller.php   — Base controller (JWT verify, session auth)
│   │   ├── API_Controller.php  — Base controller untuk API (wajib JWT)
│   │   ├── MY_Loader.php       — Extended loader untuk HMVC
│   │   └── MY_Router.php       — Extended router untuk HMVC
│   │
│   ├── controllers/
│   │   └── Welcome.php         — Default controller (redirect by session)
│   │
│   ├── helpers/
│   │   ├── jwt_helper.php      — generate_jwt() & validate_jwt()
│   │   ├── asset_helper.php    — asset_url() dengan cache busting
│   │   ├── view_helper.php     — View helper functions
│   │   └── config_route_helper.php
│   │
│   ├── libraries/              — JWT, FPDF, TCPDF, dll
│   │
│   └── modules/
│       └── api/                — Modul API (HMVC)
│           ├── controllers/
│           │   ├── Auth_controller.php   — POST /api/v1/auth/login
│           │   └── User_controller.php   — GET  /api/v1/auth/me
│           ├── models/
│           │   └── M_user.php            — CRUD user (soft delete)
│           └── libraries/
│               └── resources/
│                   ├── BaseResource.php  — Abstract base transformer
│                   └── UserResource.php  — User data transformer
│
├── assets/                     — CSS, JS, Images
├── system/                     — CI3 core (jangan diubah)
├── .htaccess
├── index.php
└── README.md
```

---

## Database Connections

| Key | Type | Host | Database |
|---|---|---|---|
| `db_tds` | MySQL (mysqli) | 192.168.0.150 | erpteknik |
| `hris` | Oracle (PDO) | 192.168.100.18/XE | HRIS |

**Active group**: `db_tds`

---

## API Endpoints

### Authentication
| Method | URL | Auth | Deskripsi |
|---|---|---|---|
| POST | `/api/v1/auth/login` | ❌ Public | Login, dapat JWT token |
| GET | `/api/v1/auth/me` | ✅ JWT | Info user dari token |

### Request Login
```json
POST /api/v1/auth/login
Content-Type: application/json

{
  "username": "admin"
}
```

### Response Login
```json
{
  "status": true,
  "message": "Login Successful",
  "data": {
    "token": "eyJ...",
    "user": {
      "id": 1,
      "username": "admin"
    }
  }
}
```

### Request Protected Endpoint
```
GET /api/v1/auth/me
Authorization: Bearer eyJ...
```

---

## Standard API Response

Semua endpoint API menggunakan format response standar:

```json
{
  "success": true,
  "message": "Success",
  "data": {}
}
```

Error response:
```json
{
  "success": false,
  "message": "Pesan error",
  "data": null
}
```

Validation error (HTTP 422):
```json
{
  "success": false,
  "message": "Validation Error",
  "errors": {
    "field": "Pesan error field"
  }
}
```

---

## Setup

### 1. Clone / Copy project ke Laragon
```
C:\laragon\www\fresh
```

### 2. Jalankan cleanup.php (hapus file lama)
Buka browser: `http://localhost/fresh/cleanup.php`
Atau via CLI: `php cleanup.php`
**Hapus `cleanup.php` setelah dijalankan!**

### 3. Sesuaikan konfigurasi database
Edit `application/config/database.php`:
```php
$db['db_tds']['hostname'] = 'your-host';
$db['db_tds']['database'] = 'your-db';
$db['db_tds']['username'] = 'your-user';
$db['db_tds']['password'] = 'your-pass';
```

### 4. Sesuaikan JWT config
Edit `application/config/jwt.php`:
```php
$config['jwt_key']    = 'your-secret-key';
$config['jwt_algo']   = 'HS256';
$config['jwt_expire'] = 86400; // 24 jam
```

### 5. Akses aplikasi
```
http://localhost/fresh
```

---

## Membuat Module/Feature Baru

### 1. Buat controller API baru
```
application/modules/api/controllers/YourFeature_controller.php
```

```php
class YourFeature_controller extends API_Controller
{
    public function index()
    {
        // $this->user sudah tersedia (dari JWT)
        return $this->json(true, 'Success', $data);
    }
}
```

### 2. Daftarkan route di routes.php
```php
$route['api/v1/your-feature']       = 'api/yourfeature_controller/index';
$route['api/v1/your-feature/store'] = 'api/yourfeature_controller/store';
```

### 3. Buat Model
```
application/modules/api/models/M_yourfeature.php
```

### 4. Buat Resource Transformer
```
application/modules/api/libraries/resources/YourFeatureResource.php
```

---

## Coding Conventions

- Ikuti **Clean Architecture**: Controller → Service/Model → Database
- Gunakan **Repository Pattern** untuk query database
- Semua response API via `$this->json()` (bukan `echo json_encode`)
- UUID untuk public identifier, BIGINT untuk internal DB
- Soft delete: gunakan kolom `deleted_at`
- Timestamps: `created_at`, `updated_at`, `deleted_at`

---

## Lisensi

Internal project.
