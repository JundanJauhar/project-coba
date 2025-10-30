# 🚀 Quick Start Guide - Metronic Template

## ⚡ Start Development (30 Detik)

```bash
# 1. Buka terminal di folder project
cd d:\PROJECT\project

# 2. Jalankan server Laravel
php artisan serve --no-reload

# 3. Buka browser
# http://127.0.0.1:8000
```

✅ **Done!** Template sudah berjalan dengan lengkap.

---

## 📝 Cheat Sheet Commands

### **Server Commands**
```bash
# Start server
php artisan serve

# Start server tanpa auto-reload (lebih stabil)
php artisan serve --no-reload

# Start server di port custom
php artisan serve --port=8080
```

### **Clear Cache Commands**
```bash
# Clear semua cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Clear semuanya sekaligus
php artisan optimize:clear
```

### **Development Commands**
```bash
# Install dependencies
composer install

# Update dependencies
composer update

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed
```

---

## 🎯 File Locations - Quick Reference

### **Sering Diedit:**
```
resources/views/
├── dashboard.blade.php              ← Dashboard page
└── layouts/
    ├── master.blade.php             ← Main layout
    └── partials/
        ├── sidebar.blade.php        ← Menu sidebar
        ├── navbar.blade.php         ← User menu
        └── header.blade.php         ← Top bar

routes/web.php                       ← URL routes
.env                                 ← Configuration
```

### **Asset Files:**
```
public/assets/
├── css/style.bundle.css             ← Main styles
├── js/scripts.bundle.js             ← Main scripts
└── media/                           ← Images
```

---

## 🎨 Common Tasks

### **1. Tambah Menu Baru**

**File:** `resources/views/layouts/partials/sidebar.blade.php`

```blade
<div class="menu-item">
    <a class="menu-link {{ request()->is('nama-menu') ? 'active' : '' }}" 
       href="{{ route('nama-menu') }}">
        <span class="menu-icon">
            <i class="ki-duotone ki-home fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </span>
        <span class="menu-title">Nama Menu</span>
    </a>
</div>
```

**Route:** `routes/web.php`
```php
Route::get('/nama-menu', function () {
    return view('nama-menu');
})->name('nama-menu');
```

---

### **2. Buat Halaman Baru**

**File:** `resources/views/halaman-baru.blade.php`

```blade
@extends('layouts.master')

@section('title', 'Judul Halaman')
@section('page-title', 'Judul Halaman')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">Halaman Baru</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Card Title</h3>
        </div>
        <div class="card-body">
            <p>Content di sini...</p>
        </div>
    </div>
@endsection
```

---

### **3. Tambah Widget ke Dashboard**

**File:** `resources/views/dashboard.blade.php`

```blade
<div class="col-md-6 col-lg-4">
    <div class="card h-100">
        <div class="card-header">
            <h3 class="card-title">Widget Baru</h3>
        </div>
        <div class="card-body">
            <!-- Isi widget -->
            <div class="d-flex align-items-center">
                <span class="fs-2hx fw-bold text-gray-900">1,234</span>
                <span class="badge badge-light-success ms-2">+12%</span>
            </div>
            <span class="text-gray-500 pt-1 fw-semibold fs-6">
                Deskripsi widget
            </span>
        </div>
    </div>
</div>
```

---

### **4. Ubah Logo**

**File:** `resources/views/layouts/partials/sidebar.blade.php`

```blade
<!-- Ganti path logo -->
<img alt="Logo" 
     src="{{ asset('assets/media/logos/logo-anda.svg') }}" 
     class="h-30px app-sidebar-logo-default" />
```

**Upload logo baru ke:** `public/assets/media/logos/`

---

### **5. Tambah Custom CSS**

**Option A - Global (di semua halaman):**

**File:** `resources/views/layouts/master.blade.php`

```blade
<style>
    .custom-class {
        color: red;
    }
</style>
```

**Option B - Per halaman:**

```blade
@extends('layouts.master')

@push('styles')
<style>
    .page-specific {
        background: blue;
    }
</style>
@endpush
```

---

### **6. Tambah Custom JavaScript**

**Option A - Global:**

**File:** `resources/views/layouts/master.blade.php`

```blade
<script>
    // Global JavaScript
    console.log('Loaded');
</script>
```

**Option B - Per halaman:**

```blade
@extends('layouts.master')

@push('scripts')
<script>
    // Page-specific JavaScript
    $(document).ready(function() {
        console.log('Page ready');
    });
</script>
@endpush
```

---

## 🔧 Configuration Quick Tips

### **Session & Cache (File .env)**
```env
# Development (Tanpa Database)
SESSION_DRIVER=file
CACHE_STORE=file

# Production (Dengan Database)
SESSION_DRIVER=database
CACHE_STORE=database
```

### **App Settings**
```env
APP_NAME="Nama Aplikasi Anda"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
```

### **Database (Jika diperlukan)**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

---

## 🎨 Bootstrap 5 Classes - Quick Reference

### **Layout Classes**
```html
<!-- Container -->
<div class="container">...</div>
<div class="container-fluid">...</div>

<!-- Row & Columns -->
<div class="row">
    <div class="col-md-6">Half width</div>
    <div class="col-md-6">Half width</div>
</div>

<!-- Responsive Columns -->
<div class="col-12 col-md-6 col-lg-4">
    <!-- 12 cols mobile, 6 tablet, 4 desktop -->
</div>
```

### **Spacing Classes**
```html
<!-- Margin -->
<div class="m-5">margin all sides</div>
<div class="mt-3">margin top</div>
<div class="mb-4">margin bottom</div>
<div class="ms-2">margin start (left)</div>
<div class="me-2">margin end (right)</div>

<!-- Padding -->
<div class="p-5">padding all sides</div>
<div class="pt-3 pb-3">padding top & bottom</div>

<!-- Gap -->
<div class="row g-5">gap between cols</div>
```

### **Display Classes**
```html
<div class="d-flex">Flexbox</div>
<div class="d-block">Block</div>
<div class="d-inline">Inline</div>
<div class="d-none">Hidden</div>

<!-- Responsive -->
<div class="d-none d-md-block">Hidden mobile, show tablet+</div>
```

### **Text Classes**
```html
<p class="fs-1">Font size 1 (largest)</p>
<p class="fs-6">Font size 6 (smallest)</p>
<p class="fw-bold">Bold text</p>
<p class="text-primary">Primary color</p>
<p class="text-center">Center aligned</p>
```

### **Colors**
```html
<!-- Background -->
<div class="bg-primary">Blue background</div>
<div class="bg-success">Green background</div>
<div class="bg-danger">Red background</div>

<!-- Text -->
<p class="text-primary">Blue text</p>
<p class="text-success">Green text</p>
<p class="text-danger">Red text</p>
```

---

## 🎯 Metronic Components - Quick Copy

### **Card Widget**
```html
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Title</h3>
        <div class="card-toolbar">
            <button class="btn btn-sm btn-primary">Action</button>
        </div>
    </div>
    <div class="card-body">
        Content here...
    </div>
    <div class="card-footer">
        Footer content...
    </div>
</div>
```

### **Badge**
```html
<span class="badge badge-primary">Primary</span>
<span class="badge badge-success">Success</span>
<span class="badge badge-danger">Danger</span>
<span class="badge badge-warning">Warning</span>
<span class="badge badge-light-primary">Light Primary</span>
```

### **Button**
```html
<button class="btn btn-primary">Primary</button>
<button class="btn btn-success">Success</button>
<button class="btn btn-sm btn-primary">Small</button>
<button class="btn btn-lg btn-primary">Large</button>
<a href="#" class="btn btn-primary">Link Button</a>
```

### **Icon (Keenicons)**
```html
<i class="ki-duotone ki-home fs-2">
    <span class="path1"></span>
    <span class="path2"></span>
</i>

<!-- Available icons: -->
<!-- ki-home, ki-user, ki-setting, ki-chart, -->
<!-- ki-file, ki-folder, ki-briefcase, dll -->
```

### **Table**
```html
<table class="table table-row-dashed table-hover">
    <thead>
        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase">
            <th>Column 1</th>
            <th>Column 2</th>
        </tr>
    </thead>
    <tbody class="fw-bold text-gray-600">
        <tr>
            <td>Data 1</td>
            <td>Data 2</td>
        </tr>
    </tbody>
</table>
```

### **Modal**
```html
<!-- Trigger Button -->
<button class="btn btn-primary" 
        data-bs-toggle="modal" 
        data-bs-target="#myModal">
    Open Modal
</button>

<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modal Title</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Modal content...</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>
```

---

## 🐛 Troubleshooting

### **Problem: Error 500**
```bash
# Solution:
php artisan optimize:clear
# Cek file .env: SESSION_DRIVER=file
```

### **Problem: Assets tidak muncul**
```bash
# Solution:
php artisan view:clear
# Pastikan folder public/assets/ ada
```

### **Problem: Perubahan tidak terlihat**
```bash
# Solution:
php artisan view:clear
php artisan cache:clear
# Refresh browser dengan Ctrl+F5 (hard refresh)
```

### **Problem: Chart tidak muncul**
```bash
# Solution:
# Buka browser console (F12)
# Cek error JavaScript
# Pastikan ApexCharts terload
```

### **Problem: Menu tidak active**
```blade
<!-- Solution: -->
<!-- Pastikan route name sama dengan request()->is() -->
{{ request()->is('dashboard') ? 'active' : '' }}
```

---

## 📚 Dokumentasi Lengkap

- 📘 **INTEGRATION_GUIDE.md** - Setup & installation guide
- 📗 **TEMPLATE_IMPROVEMENTS.md** - List of improvements made
- 📙 **TEMPLATE_STRUCTURE.md** - Complete structure explanation
- 📕 **QUICK_START.md** - This file (quick reference)

---

## 🔥 Hotkeys & Shortcuts

### **VS Code**
- `Ctrl + P` - Quick file open
- `Ctrl + Shift + F` - Search in all files
- `Ctrl + B` - Toggle sidebar
- `Ctrl + `` ` - Toggle terminal

### **Browser (Developer Tools)**
- `F12` - Open DevTools
- `Ctrl + Shift + C` - Inspect element
- `Ctrl + Shift + M` - Toggle device toolbar (mobile view)
- `Ctrl + F5` - Hard refresh (clear cache)

### **Laravel Artisan**
- `php artisan list` - List all commands
- `php artisan route:list` - Show all routes
- `php artisan tinker` - Laravel REPL

---

## ✅ Pre-Launch Checklist

Sebelum deploy production:

- [ ] Update `.env` dengan `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure database settings
- [ ] Run `php artisan optimize`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Test semua halaman
- [ ] Test responsiveness (mobile/tablet)
- [ ] Check browser console untuk errors
- [ ] Backup database
- [ ] Setup error monitoring

---

## 🎓 Next Steps

1. **Pelajari Laravel:**
   - https://laravel.com/docs
   - https://laracasts.com

2. **Pelajari Metronic:**
   - Review demo files di `public/assets/demo/`
   - Explore components

3. **Pelajari Bootstrap 5:**
   - https://getbootstrap.com/docs/5.3/

4. **Build Your App:**
   - Tambah fitur authentication
   - Buat CRUD operations
   - Integrate dengan database
   - Add API endpoints

---

## 💡 Pro Tips

1. **Gunakan Git** untuk version control
2. **Backup** code secara regular
3. **Test di multiple browsers** (Chrome, Firefox, Safari)
4. **Optimize images** sebelum upload
5. **Use browser DevTools** untuk debugging
6. **Keep dependencies updated**
7. **Follow Laravel best practices**
8. **Write clean, readable code**
9. **Comment your code**
10. **Document your changes**

---

## 🆘 Need Help?

- **Laravel Docs:** https://laravel.com/docs
- **Bootstrap Docs:** https://getbootstrap.com
- **Stack Overflow:** https://stackoverflow.com
- **Laravel Forum:** https://laracasts.com/discuss

---

**Created:** 2024  
**Version:** 1.0  
**Status:** ✅ Ready for Development

---

**Happy Coding! 🚀**
