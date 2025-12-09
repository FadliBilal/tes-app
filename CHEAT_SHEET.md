# 🎯 Items Manager - Quick Reference Cheat Sheet

Referensi cepat untuk live coding. Print atau bookmark file ini!

## 🚀 Startup Commands

```bash
# Jalankan server
php artisan serve

# Jalankan npm watch (opsional)
npm run dev

# Buka aplikasi
http://localhost:8000/items
```

## 📁 File Penting

```
ItemController.php          → app/Http/Controllers/
Item.php                    → app/Models/
web.php                     → routes/
index.blade.php             → resources/views/items/
edit.blade.php              → resources/views/items/
app.blade.php               → resources/views/layouts/
```

## 🔄 CRUD Operations

### CREATE (Tambah)
```
GET /items/create           → Tampilkan form (tidak diimplementasi, langsung di index)
POST /items                 → Simpan ke database
```

### READ (Lihat)
```
GET /items                  → Tampilkan semua items
GET /items/{id}             → Tampilkan detail item (tidak diimplementasi)
```

### UPDATE (Edit)
```
GET /items/{id}/edit        → Tampilkan form edit
PUT /items/{id}             → Update ke database
```

### DELETE (Hapus)
```
DELETE /items/{id}          → Hapus dari database
```

## 💻 Controller Methods

```php
// ItemController.php
class ItemController extends Controller
{
    public function index()              // GET /items - Tampilkan semua
    public function store($request)      // POST /items - Simpan baru
    public function edit($id)            // GET /items/{id}/edit - Form edit
    public function update($request, $id) // PUT /items/{id} - Update
    public function destroy($id)         // DELETE /items/{id} - Hapus
    
    // API Methods
    public function apiIndex()           // JSON: Ambil semua
    public function apiStore($request)   // JSON: Simpan baru
}
```

## 📝 Key Code Snippets

### Ambil Semua Data
```php
$items = Item::orderBy('id', 'desc')->get();
```

### Ambil Berdasarkan ID
```php
$item = Item::find($id);
$item = Item::findOrFail($id);  // Dengan error handling
```

### Simpan Data Baru
```php
Item::create([
    'name' => 'Nama Item',
    'price' => 50000
]);
```

### Update Data
```php
$item = Item::find($id);
$item->update([
    'name' => 'Nama Baru',
    'price' => 75000
]);
```

### Hapus Data
```php
Item::destroy($id);
// atau
Item::find($id)->delete();
```

### Validasi Input
```php
$request->validate([
    'name' => 'required|string|max:255',
    'price' => 'nullable|numeric|min:0'
]);
```

### Error Handling di View
```blade
@if ($errors->any())
    @foreach ($errors->all() as $error)
        {{ $error }}
    @endforeach
@endif

@error('name')
    {{ $message }}
@enderror
```

### Loop di View
```blade
@foreach($items as $item)
    <tr>
        <td>{{ $item->id }}</td>
        <td>{{ $item->name }}</td>
        <td>{{ $item->price }}</td>
    </tr>
@endforeach
```

## 🔗 Route References

### Generate Route URL di View
```blade
{{ route('items.index') }}          → /items
{{ route('items.edit', $item->id) }} → /items/{id}/edit
{{ route('items.store') }}           → /items (POST)
{{ route('items.update', $item->id) }} → /items/{id} (PUT)
{{ route('items.destroy', $item->id) }} → /items/{id} (DELETE)
```

### Form Method
```blade
<form method="POST" action="{{ route('items.store') }}">
    @csrf
    ...
</form>

<!-- Untuk PUT/DELETE, gunakan @method() -->
<form method="POST" action="{{ route('items.destroy', $item->id) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Hapus</button>
</form>
```

## 🧪 Debugging Commands

```bash
# Lihat semua routes
php artisan route:list

# Buka Tinker (REPL)
php artisan tinker
> Item::all();
> Item::create(['name' => 'Test']);
> exit;

# Clear cache
php artisan cache:clear
php artisan config:clear

# Database refresh
php artisan migrate:refresh
```

## 📊 Database Structure

```
TABLE: items
┌─────────────┬──────────────┬──────────────┐
│ id (PK)     │ name         │ price        │
├─────────────┼──────────────┼──────────────┤
│ BIGINT      │ VARCHAR(255) │ DECIMAL(10,2)│
│ Auto Inc    │ NOT NULL     │ NULLABLE     │
└─────────────┴──────────────┴──────────────┘

+ created_at (TIMESTAMP)
+ updated_at (TIMESTAMP)
```

## ✅ Validation Rules

| Rule | Fungsi |
|------|--------|
| `required` | Wajib diisi |
| `string` | Harus text/string |
| `max:255` | Maksimal 255 karakter |
| `numeric` | Harus angka |
| `min:0` | Minimal nilai 0 |
| `nullable` | Boleh kosong |
| `unique:table` | Unique di database |
| `email` | Format email |
| `date` | Format tanggal |

## 🎨 Bootstrap Classes Quick Reference

```blade
<!-- Grid -->
<div class="container">
    <div class="row">
        <div class="col-md-8">Konten</div>
    </div>
</div>

<!-- Buttons -->
<button class="btn btn-primary">Primary</button>
<button class="btn btn-danger">Danger</button>
<button class="btn btn-warning">Warning</button>

<!-- Alerts -->
<div class="alert alert-success">Success message</div>
<div class="alert alert-danger">Error message</div>

<!-- Table -->
<table class="table table-striped">
    <thead>
        <tr><th>Header</th></tr>
    </thead>
    <tbody>
        <tr><td>Data</td></tr>
    </tbody>
</table>

<!-- Form -->
<input type="text" class="form-control">
<label class="form-label">Label</label>
```

## 🚨 Common Errors & Solutions

| Error | Solusi |
|-------|--------|
| "Table not found" | `php artisan migrate` |
| "View not found" | Cek path folder views |
| "Column not found" | `php artisan migrate:fresh` |
| "Class not found" | Cek namespace & import |
| "CSRF token mismatch" | Tambahkan `@csrf` di form |
| "Method not allowed" | Gunakan `@method('PUT')` atau `@method('DELETE')` |

## 🔐 Security Tips

✓ Selalu validasi input: `$request->validate()`  
✓ Gunakan `@csrf` di setiap form  
✓ Gunakan `findOrFail()` untuk mencegah akses tidak sah  
✓ Set `$fillable` di model untuk mass assignment  
✓ Escape output: `{{ $variable }}` (Blade auto-escape)  

## 📱 Blade Syntax Cheat Sheet

```blade
{{ $variable }}                      → Echo (escape)
{!! $variable !!}                   → Echo (no escape)
{{ $variable ?? 'default' }}         → Default value
@if ($condition) @endif             → If statement
@foreach ($items as $item) @endforeach → Loop
@forelse ($items as $item) @empty @endforelse → Loop with empty
@csrf                               → CSRF token
@method('PUT')                      → HTTP method spoofing
@error('field') {{ $message }} @enderror → Show error
@section('content') @endsection     → Template section
@include('partial')                 → Include partial
@auth @endauth                      → Check auth
@guest @endguest                    → Check guest
```

---

**Tips untuk Live Coding:**
1. Copy-paste code snippets dari cheat sheet ini
2. Modify sesuai kebutuhan
3. Test langsung di browser
4. Gunakan Tinker untuk quick testing
5. Check errors di Laravel logs (`storage/logs/`)

Happy coding! 🎉
