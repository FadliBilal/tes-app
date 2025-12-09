# 🚀 Quick Start Guide - 5 Menit Setup

Setup dan run aplikasi Items Manager dalam 5 menit!

## ⏱️ Step 1: Database Setup (1 menit)

### Buat Database di MySQL
```bash
# Login ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE tes_app;

# Keluar
exit
```

### Update .env
Edit file `.env`:
```env
DB_DATABASE=tes_app
DB_USERNAME=root
DB_PASSWORD=        # Kosongkan jika tidak ada password
```

## ⏱️ Step 2: Install & Migrate (2 menit)

```bash
# Pindah ke folder project
cd "e:\Fadli\6 Projek\tes-app"

# Install dependencies
composer install

# Generate key
php artisan key:generate

# Run migrations
php artisan migrate
```

## ⏱️ Step 3: Run Server (1 menit)

```bash
# Start development server
php artisan serve

# Server akan berjalan di:
http://localhost:8000/items
```

## ⏱️ Step 4: Test Aplikasi (1 menit)

Buka browser dan akses:
```
http://localhost:8000/items
```

### Test CRUD:
1. ✅ **CREATE** - Isi form dan klik "Tambah Item"
2. ✅ **READ** - Lihat item di tabel
3. ✅ **UPDATE** - Klik tombol Edit dan ubah data
4. ✅ **DELETE** - Klik tombol Hapus dan konfirmasi

---

## 🎯 5 Menit Checklist

- [ ] Database `tes_app` sudah dibuat
- [ ] File `.env` sudah dikonfigurasi
- [ ] `php artisan migrate` sudah dijalankan
- [ ] `php artisan serve` running
- [ ] Browser bisa akses `/items`
- [ ] Form create bisa menambah item
- [ ] Edit tombol bisa edit item
- [ ] Delete tombol bisa hapus item

---

## 🚨 Troubleshooting Quick Fix

### ❌ Error: "Base table not found"
```bash
php artisan migrate
```

### ❌ Error: "Connection refused"
```bash
# Pastikan MySQL running, kemudian:
php artisan serve
```

### ❌ Error: ".env file not found"
```bash
cp .env.example .env
php artisan key:generate
```

### ❌ Error: "Class not found"
```bash
composer install
```

---

## 📚 Next Steps

Setelah aplikasi running:

1. **Buka CHEAT_SHEET.md** - Untuk quick reference
2. **Pelajari ItemController.php** - Pahami logic
3. **Lihat views** - Understand UI
4. **Baca DOKUMENTASI.md** - Deep dive
5. **Modify code** - Practice & experiment

---

## 💡 Tips

- Buka 2 terminal: 1 untuk `php artisan serve`, 1 untuk commands
- Gunakan Browser Developer Tools (F12) untuk debug
- Check `storage/logs/laravel.log` jika ada error
- Gunakan `php artisan tinker` untuk query database

---

**Estimated Time**: ⏱️ 5 minutes  
**Difficulty**: ⭐ Easy  
**Prerequisites**: PHP 8.2+, MySQL, Composer

Happy coding! 🎉
