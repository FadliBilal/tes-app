# 📦 Items Manager - Laravel CRUD Application

Aplikasi web sederhana untuk mengelola daftar item dengan fitur CRUD (Create, Read, Update, Delete) menggunakan Laravel. Project ini dirancang sebagai **referensi live coding** dengan kode yang clean, terstruktur, dan mudah dipahami.

![Laravel](https://img.shields.io/badge/Laravel-11.x-red?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue?style=flat-square)
![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-orange?style=flat-square)

## ✨ Fitur Utama

✅ **Create** - Tambah item baru dengan nama dan harga  
✅ **Read** - Tampilkan daftar semua item dalam tabel  
✅ **Update** - Edit data item yang sudah ada  
✅ **Delete** - Hapus item dari database  
✅ **Validasi** - Input validation untuk data yang akurat  
✅ **UI/UX** - Interface yang user-friendly dengan Bootstrap 5  
✅ **API Endpoint** - JSON response untuk integration dengan frontend  

## 🚀 Quick Start

### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- MySQL/MariaDB
- Node.js & npm

### Instalasi

```bash
# 1. Clone atau download project
cd tes-app

# 2. Install dependencies PHP
composer install

# 3. Install dependencies JavaScript
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Setup database di .env
# DB_HOST=localhost
# DB_DATABASE=tes_app
# DB_USERNAME=root
# DB_PASSWORD=

# 7. Jalankan migration
php artisan migrate

# 8. Jalankan development server
php artisan serve

# 9. (Optional) Jalankan npm watch
npm run dev
```

Aplikasi siap di: **http://localhost:8000/items**

## 📂 File Structure

```
app/
├── Http/Controllers/
│   └── ItemController.php          ← Logika CRUD
├── Models/
│   └── Item.php                    ← Model database
└── Providers/

database/
├── migrations/
│   └── 2025_12_09_063157_create_items_table.php
└── seeders/

resources/
├── css/
├── js/
└── views/
    ├── layouts/
    │   └── app.blade.php           ← Template utama
    ├── items/
    │   ├── index.blade.php         ← List & Create
    │   └── edit.blade.php          ← Edit form
    └── welcome.blade.php

routes/
└── web.php                         ← Route definitions

DOKUMENTASI.md                      ← Full documentation
```

## 🔄 Request Flow

```
User Input
    ↓
Routes (web.php)
    ↓
Controller (ItemController.php)
    ↓
Model (Item.php) ↔ Database
    ↓
View (index.blade.php / edit.blade.php)
    ↓
Response (HTML/JSON)
```

## 📋 API Routes

| Method | Endpoint | Controller | Deskripsi |
|--------|----------|-----------|-----------|
| GET | `/items` | index() | Tampilkan semua items |
| POST | `/items` | store() | Simpan item baru |
| GET | `/items/{id}/edit` | edit() | Form edit item |
| PUT | `/items/{id}` | update() | Update item |
| DELETE | `/items/{id}` | destroy() | Hapus item |

## 💾 Database Schema

### Table: `items`

```sql
CREATE TABLE items (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NULLABLE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

## 📝 Validation Rules

```php
'name' => 'required|string|max:255'      // Wajib, string, max 255 char
'price' => 'nullable|numeric|min:0'      // Optional, numeric, minimum 0
```

## 🛠️ Useful Commands

```bash
# Lihat semua routes
php artisan route:list

# Buat migration baru
php artisan make:migration create_table_name

# Jalankan migration
php artisan migrate

# Rollback migration terakhir
php artisan migrate:rollback

# Tinker (REPL)
php artisan tinker

# Clear cache
php artisan cache:clear
php artisan config:clear
```

## 🎓 Learning Points untuk Live Coding

### 1. Resource Controller
```php
Route::resource('items', ItemController::class);
// Auto-generate 7 routes CRUD
```

### 2. Form Method Spoofing
```blade
@method('PUT')      <!-- Override POST ke PUT -->
@method('DELETE')   <!-- Override POST ke DELETE -->
```

### 3. Data Validation
```php
$request->validate([
    'name' => 'required|string|max:255',
    'price' => 'nullable|numeric|min:0'
]);
```

### 4. Blade Template
```blade
@foreach($items as $item)
    {{ $item->name }}
@endforeach

@if($errors->any())
    @foreach($errors->all() as $error)
        {{ $error }}
    @endforeach
@endif
```

### 5. Eloquent ORM
```php
Item::all();                           // Get all
Item::find($id);                       // Get by ID
Item::findOrFail($id);                 // Get or 404
Item::create($data);                   // Create new
Item::where('name', 'test')->get();    // Query
$item->update($data);                  // Update
Item::destroy($id);                    // Delete
```

## 📚 Dokumentasi Lengkap

Baca file `DOKUMENTASI.md` untuk penjelasan detail:
- Alur aplikasi step-by-step
- Explanation setiap method
- Debugging tips
- Best practices

## 🐛 Troubleshooting

### Error: "Base table or view not found"
```bash
php artisan migrate
```

### Error: "View not found"
Pastikan file view ada di folder yang benar

### Error: "Column not found"
Jalankan migration dan pastikan struktur database sesuai

## 📞 Support

Untuk pertanyaan atau masalah, bisa langsung check:
- `DOKUMENTASI.md` - Full documentation
- `app/Http/Controllers/ItemController.php` - Controller logic
- `resources/views/items/` - View files

## 📄 License

Open source - Silakan dimodifikasi dan dijadikan referensi.

---

**Created**: December 9, 2025  
**Framework**: Laravel 11  
**PHP**: 8.2+  
**Database**: MySQL  
**Frontend**: Bootstrap 5 + Blade Template  

Happy Coding! 🚀

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
