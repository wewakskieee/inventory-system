# Sistem Inventaris Barang - PHP OOP

## Deskripsi
Aplikasi Sistem Inventaris Barang berbasis web menggunakan PHP OOP dengan konsep clean code, arsitektur MVC, dan implementasi prinsip Object-Oriented Programming.

## Fitur Utama
- CRUD Barang (Create, Read, Update, Delete)
- Search barang berdasarkan nama, SKU, atau deskripsi
- Filter barang berdasarkan kategori
- Multi-role: Admin dan Staff
  - Admin: Full akses (tambah, edit, hapus)
  - Staff: View only
- Validasi input form
- Dark theme UI yang modern dan responsif
- Session management dan authentication

## Teknologi
- Backend: PHP 7.4+ (OOP)
- Database: MySQL dengan PDO
- Frontend: HTML5 + CSS3 (Dark Theme)
- Tanpa framework atau library eksternal

## Konsep OOP yang Diterapkan
1. **Encapsulation**: Private/protected properties dengan getter/setter
2. **Inheritance**: BaseModel sebagai parent class
3. **Polymorphism**: Interface implementation
4. **Abstraction**: Abstract class dan Interface
5. **Dependency Injection**: Constructor injection di Service dan Controller
6. **Design Patterns**:
   - Singleton (Database)
   - MVC Architecture
   - Service Layer Pattern

## Struktur Class
### 10+ Classes:
1. Database (Singleton)
2. BaseModel (Abstract)
3. User (Model)
4. Category (Model)
5. Product (Model)
6. Stock (Model)
7. AuthService (Service)
8. ProductService (Service)
9. AuthController (Controller)
10. ProductController (Controller)
11. Validator (Utility)
12. Session (Utility)
13. ValidationException (Exception)
14. DatabaseException (Exception)

### 2 Interfaces:
1. CRUDInterface
2. ValidationInterface

### 2 Custom Exceptions:
1. ValidationException
2. DatabaseException

## Instalasi

### Requirements
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Server (Apache/Nginx)

### Langkah Instalasi

1. **Extract File ZIP**
   ```
   Ekstrak file inventory-system.zip ke folder htdocs (XAMPP) atau www (WAMP)
   ```

2. **Import Database**
   - Buka phpMyAdmin
   - Buat database baru bernama `inventory_system`
   - Import file `database.sql`

3. **Konfigurasi Database**
   Edit file `config/Database.php` jika perlu:
   ```php
   private $host = 'localhost';
   private $dbname = 'inventory_system';
   private $username = 'root';
   private $password = '';
   ```

4. **Akses Aplikasi**
   ```
   http://localhost/inventory-system/login.php
   ```

## Akun Default

### Admin
- Username: `admin`
- Password: `password`
- Hak Akses: Full (Create, Read, Update, Delete)

### Staff
- Username: `staff`
- Password: `password`
- Hak Akses: Read Only (View)

## Struktur Folder
```
inventory-system/
├── config/              # Konfigurasi database
├── controllers/         # Controller layer (MVC)
├── models/             # Model layer (MVC)
├── views/              # View layer (MVC)
│   ├── products/       # Product views
│   └── layouts/        # Layout components
├── interfaces/         # Interface definitions
├── abstracts/          # Abstract classes
├── exceptions/         # Custom exceptions
├── services/           # Business logic layer
├── utils/              # Utility classes
├── assets/             # Static assets (CSS)
│   └── css/
├── index.php           # Main entry point
├── login.php           # Login page
├── logout.php          # Logout handler
└── database.sql        # Database schema
```

## Fitur Keamanan
- Password hashing menggunakan bcrypt
- Prepared statements untuk mencegah SQL Injection
- Session-based authentication
- Role-based access control
- Input validation dan sanitization

## Screenshot
Lihat folder screenshots/ untuk tampilan aplikasi

## Developer
Dibuat untuk memenuhi requirement:
- Minimal 10 Class
- Minimal 2 Inheritance
- Minimal 2 Interface/Abstract Class
- Minimal 2 Custom Exception
- Implementasi Encapsulation, Polymorphism, Dependency Injection
- Clean Code & Architecture

## Lisensi
Educational Purpose

## Kontak
Untuk pertanyaan atau saran, silakan hubungi developer.
