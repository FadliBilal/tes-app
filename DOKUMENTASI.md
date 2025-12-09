# 📚 Dokumentasi Items Manager - Laravel CRUD

Dokumentasi lengkap untuk project Items Manager yang dijadikan acuan live coding.

## 🎯 Struktur Project

```
tes-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ItemController.php       ← Controller utama CRUD
│   └── Models/
│       └── Item.php                     ← Model untuk tabel items
├── database/
│   └── migrations/
│       └── 2025_12_09_063157_create_items_table.php ← Migration
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php            ← Template utama
│       └── items/
│           ├── index.blade.php          ← Halaman list & create
│           └── edit.blade.php           ← Halaman edit
└── routes/
    └── web.php                          ← Definisi routes
```

## 🔄 Alur Aplikasi (Flow)

### 1. **READ - Lihat Semua Items**
```
User akses /items
    ↓
Route memanggil ItemController@index()
    ↓
Controller mengambil data dari database
    ↓
Tampilkan ke view (index.blade.php)
```

### 2. **CREATE - Tambah Item Baru**
```
User isi form & klik "Tambah Item"
    ↓
Form POST ke /items
    ↓
Route memanggil ItemController@store()
    ↓
Controller validasi data
    ↓
Controller simpan ke database
    ↓
Redirect ke /items dengan pesan sukses
```

### 3. **UPDATE - Edit Item**
```
User klik tombol "Edit"
    ↓
Route memanggil ItemController@edit($id)
    ↓
Controller ambil data item dari database
    ↓
Tampilkan form edit dengan data lama
    ↓
User ubah data & klik "Simpan Perubahan"
    ↓
Form PUT ke /items/{id}
    ↓
Route memanggil ItemController@update($id)
    ↓
Controller validasi & update database
    ↓
Redirect ke /items dengan pesan sukses
```

### 4. **DELETE - Hapus Item**
```
User klik tombol "Hapus"
    ↓
Form DELETE ke /items/{id}
    ↓
Route memanggil ItemController@destroy($id)
    ↓
Controller hapus dari database
    ↓
Redirect ke /items dengan pesan sukses
```

## 📋 Routes yang Tersedia

| Method | URL | Controller Method | Fungsi |
|--------|-----|------------------|--------|
| GET | `/items` | index() | Tampilkan semua items |
| POST | `/items` | store() | Simpan item baru |
| GET | `/items/{id}/edit` | edit() | Form edit item |
| PUT | `/items/{id}` | update() | Update item ke database |
| DELETE | `/items/{id}` | destroy() | Hapus item |

## 🗂️ Database Structure

### Tabel: `items`

```sql
CREATE TABLE items (
    id              BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name            VARCHAR(255) NOT NULL,
    price           DECIMAL(10, 2) NULLABLE,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL
);
```

| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | BIGINT | Primary key, auto increment |
| name | VARCHAR(255) | Nama item (wajib diisi) |
| price | DECIMAL(10, 2) | Harga item (opsional) |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

## 🛠️ Setup & Running

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Migration
```bash
php artisan migrate
```

### 4. Jalankan Server
```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000/items`

## 🎨 Component Utama

### ItemController Methods

```php
public function index()           // Tampilkan semua items
public function store()           // Simpan item baru
public function edit($id)         // Form edit item
public function update()          // Update item
public function destroy($id)      // Hapus item
public function apiIndex()        // API: Ambil semua items (JSON)
public function apiStore()        // API: Simpan item (JSON)
```

### Item Model

```php
class Item extends Model {
    protected $fillable = ['name', 'price'];
    protected $casts = [
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
```

## ✅ Validation Rules

### Untuk Create & Update:

```php
$validated = $request->validate([
    'name' => 'required|string|max:255',      // Wajib isi, string, max 255 karakter
    'price' => 'nullable|numeric|min:0'       // Opsional, harus angka, minimum 0
]);
```

## 📝 HTTP Response

### Success Response (Create/Update)
```json
Status: 302 Redirect
Header: Location: /items
Session: success => "Item berhasil ditambahkan"
```

### Success Response (Delete)
```json
Status: 302 Redirect
Header: Location: /items
Session: success => "Item berhasil dihapus"
```

### Error Response (Validation Failed)
```json
Status: 302 Redirect
Header: Location: /items
Session: errors => [
    "name" => "The name field is required."
]
```

## 🔍 Debugging Tips

### 1. Lihat semua routes
```bash
php artisan route:list
```

### 2. Buka Laravel Tinker (REPL)
```bash
php artisan tinker
>>> Item::all();
>>> Item::find(1);
>>> Item::create(['name' => 'Test', 'price' => 50000]);
```

### 3. Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
```

## 💡 Key Concepts untuk Live Coding

1. **Resource Controller**: Menggunakan `Route::resource()` untuk auto-generate CRUD routes
2. **Mass Assignment**: `$fillable` di model untuk keamanan
3. **Validation**: Validasi input di controller sebelum simpan
4. **Blade Template**: Untuk render dynamic HTML
5. **Eloquent ORM**: Query builder untuk database operations
6. **HTTP Methods**: GET (read), POST (create), PUT (update), DELETE (delete)
7. **Error Handling**: Gunakan `@error()` di view untuk tampilkan error validasi

---

**Last Updated**: December 9, 2025  
**Framework**: Laravel 11  
**PHP Version**: 8.2+
