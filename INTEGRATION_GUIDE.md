# Panduan Integrasi Template Metronic ke Laravel

Dokumentasi lengkap cara mengintegrasikan template Metronic ke dalam project Laravel Anda.

---

## 📋 Daftar Isi

1. [Struktur File yang Dibuat](#struktur-file-yang-dibuat)
2. [Penjelasan Setiap File](#penjelasan-setiap-file)
3. [Cara Menggunakan Template](#cara-menggunakan-template)
4. [Membuat Halaman Baru](#membuat-halaman-baru)
5. [Customisasi Template](#customisasi-template)
6. [Tips & Best Practices](#tips--best-practices)
7. [Troubleshooting](#troubleshooting)

---

## 1. Struktur File yang Dibuat

```
project/
├── public/
│   └── assets/                          # Assets dari template Metronic
│       ├── css/
│       │   └── style.bundle.css         # CSS utama template
│       ├── js/
│       │   └── scripts.bundle.js        # JavaScript utama template
│       ├── media/                       # Gambar, icons, dll
│       └── plugins/                     # Plugin-plugin pihak ketiga
│           └── global/
│               └── plugins.bundle.css   # CSS plugin global
│               └── plugins.bundle.js    # JS plugin global
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── master.blade.php         # Layout utama
│       │   └── partials/                # Komponen-komponen reusable
│       │       ├── header.blade.php     # Header/top navigation
│       │       ├── sidebar.blade.php    # Sidebar menu
│       │       ├── toolbar.blade.php    # Breadcrumb & page title
│       │       ├── navbar.blade.php     # User menu & notifications
│       │       └── footer.blade.php     # Footer
│       │
│       └── dashboard.blade.php          # Contoh halaman dashboard
│
└── routes/
    └── web.php                          # Route definition
```

---

## 2. Penjelasan Setiap File

### 2.1. Master Layout (`resources/views/layouts/master.blade.php`)

**Fungsi**: Template dasar yang digunakan oleh semua halaman.

**Komponen Utama**:
- `<head>`: Berisi meta tags, CSS, dan fonts
- `@yield('title')`: Placeholder untuk title halaman
- `@stack('styles')`: Tempat untuk menambahkan CSS custom per halaman
- `@include('layouts.partials.xxx')`: Memanggil komponen partial
- `@yield('content')`: Tempat konten utama halaman
- `@stack('scripts')`: Tempat untuk menambahkan JS custom per halaman

**Contoh Penggunaan**:
```blade
@extends('layouts.master')

@section('title', 'Halaman Saya')

@section('content')
    <h1>Ini konten halaman</h1>
@endsection
```

---

### 2.2. Header (`resources/views/layouts/partials/header.blade.php`)

**Fungsi**: Bagian header/top bar yang berisi:
- Toggle button untuk sidebar di mobile
- Logo untuk tampilan mobile
- Menu wrapper untuk header menu

**Customisasi**:
- Ubah logo di `<img src="{{ asset('assets/media/logos/default-small.svg') }}">`
- Tambahkan menu horizontal di dalam `#kt_app_header_menu`

---

### 2.3. Sidebar (`resources/views/layouts/partials/sidebar.blade.php`)

**Fungsi**: Menu navigasi vertikal di sisi kiri.

**Komponen**:
- **Logo Section**: Logo aplikasi dengan tombol minimize
- **Menu Items**: Daftar menu navigasi
- **Active State**: Menggunakan `{{ request()->is('/') ? 'active' : '' }}`

**Cara Menambah Menu**:
```blade
<!--begin:Menu item-->
<div class="menu-item">
    <a class="menu-link {{ request()->is('products') ? 'active' : '' }}" href="{{ route('products.index') }}">
        <span class="menu-icon">
            <i class="ki-duotone ki-element-11 fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
                <span class="path3"></span>
                <span class="path4"></span>
            </i>
        </span>
        <span class="menu-title">Products</span>
    </a>
</div>
<!--end:Menu item-->
```

**Cara Menambah Sub-Menu**:
```blade
<!--begin:Menu item-->
<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
    <span class="menu-link">
        <span class="menu-icon">
            <i class="ki-duotone ki-address-book fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
                <span class="path3"></span>
            </i>
        </span>
        <span class="menu-title">Products</span>
        <span class="menu-arrow"></span>
    </span>
    <div class="menu-sub menu-sub-accordion">
        <div class="menu-item">
            <a class="menu-link" href="{{ route('products.list') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Product List</span>
            </a>
        </div>
        <div class="menu-item">
            <a class="menu-link" href="{{ route('products.create') }}">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Add Product</span>
            </a>
        </div>
    </div>
</div>
<!--end:Menu item-->
```

---

### 2.4. Toolbar (`resources/views/layouts/partials/toolbar.blade.php`)

**Fungsi**: Menampilkan page title dan breadcrumb navigation.

**Section yang Tersedia**:
- `@yield('page-title')`: Judul halaman
- `@yield('breadcrumb')`: Breadcrumb items
- `@yield('toolbar-actions')`: Tombol aksi (Create, Export, dll)

**Contoh Penggunaan di Halaman**:
```blade
@section('page-title', 'Products')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <span class="bullet bg-gray-500 w-5px h-2px"></span>
    </li>
    <li class="breadcrumb-item text-muted">Products</li>
@endsection

@section('toolbar-actions')
    <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">
        Add Product
    </a>
@endsection
```

---

### 2.5. Navbar (`resources/views/layouts/partials/navbar.blade.php`)

**Fungsi**: Menu user di kanan atas yang berisi:
- Search toggle
- Notifications
- User dropdown menu dengan profile info

**Fitur**:
- Menampilkan nama user jika authenticated (`@auth` / `@guest`)
- Link ke profile, projects, dan logout

**Customisasi**:
- Ubah avatar: `<img src="{{ asset('assets/media/avatars/blank.svg') }}">`
- Tambah menu items di user dropdown
- Tambah notification logic

---

### 2.6. Footer (`resources/views/layouts/partials/footer.blade.php`)

**Fungsi**: Footer aplikasi dengan copyright dan menu links.

**Customisasi**:
- Ubah copyright text
- Tambah atau kurangi menu links

---

### 2.7. Dashboard (`resources/views/dashboard.blade.php`)

**Fungsi**: Contoh halaman yang menggunakan master layout.

**Struktur**:
- Extends dari `layouts.master`
- Menggunakan card widgets dari Metronic
- Menampilkan statistik dan tabel

---

## 3. Cara Menggunakan Template

### 3.1. Konsep Blade Templating

Laravel menggunakan Blade sebagai template engine dengan directive berikut:

#### **@extends**
Menentukan layout parent yang akan digunakan.
```blade
@extends('layouts.master')
```

#### **@section & @yield**
Mendefinisikan area konten yang bisa diisi.
```blade
{{-- Di master.blade.php --}}
@yield('content')

{{-- Di halaman --}}
@section('content')
    <h1>Konten saya</h1>
@endsection
```

#### **@include**
Memasukkan partial view.
```blade
@include('layouts.partials.header')
```

#### **@push & @stack**
Untuk menambahkan CSS/JS custom per halaman.
```blade
{{-- Di master.blade.php --}}
@stack('scripts')

{{-- Di halaman --}}
@push('scripts')
<script>
    console.log('Custom script');
</script>
@endpush
```

### 3.2. Asset Helper

Laravel menyediakan helper `asset()` untuk mengakses file di folder `public/`:
```blade
<link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet">
<img src="{{ asset('assets/media/logos/logo.png') }}">
```

### 3.3. Route Helper

Menggunakan named routes untuk navigasi:
```blade
<a href="{{ route('dashboard') }}">Dashboard</a>
<a href="{{ route('products.show', $product->id) }}">View Product</a>
```

---

## 4. Membuat Halaman Baru

### Langkah-langkah:

#### **1. Buat File Blade**
Buat file baru di `resources/views/`, misalnya `products.blade.php`:

```blade
@extends('layouts.master')

@section('title', 'Products - ' . config('app.name'))

@section('page-title', 'Products')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <span class="bullet bg-gray-500 w-5px h-2px"></span>
    </li>
    <li class="breadcrumb-item text-muted">Products</li>
@endsection

@section('toolbar-actions')
    <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">
        Add New Product
    </a>
@endsection

@section('content')
    <!--begin::Card-->
    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <div class="card-title">
                <h3>Product List</h3>
            </div>
        </div>
        <!--end::Card header-->
        
        <!--begin::Card body-->
        <div class="card-body pt-0">
            <p>Your product content here...</p>
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Card-->
@endsection

@push('scripts')
<script>
    // Custom JavaScript untuk halaman ini
    console.log('Products page loaded');
</script>
@endpush
```

#### **2. Tambahkan Route**
Di `routes/web.php`:
```php
Route::get('/products', function () {
    return view('products');
})->name('products.index');
```

#### **3. Tambahkan Menu di Sidebar**
Edit `resources/views/layouts/partials/sidebar.blade.php`:
```blade
<div class="menu-item">
    <a class="menu-link {{ request()->is('products') ? 'active' : '' }}" href="{{ route('products.index') }}">
        <span class="menu-icon">
            <i class="ki-duotone ki-basket fs-2">
                <span class="path1"></span>
                <span class="path2"></span>
                <span class="path3"></span>
            </i>
        </span>
        <span class="menu-title">Products</span>
    </a>
</div>
```

---

## 5. Customisasi Template

### 5.1. Mengubah Logo

1. Upload logo Anda ke `public/assets/media/logos/`
2. Edit di `sidebar.blade.php`:
```blade
<img alt="Logo" src="{{ asset('assets/media/logos/your-logo.svg') }}" />
```

### 5.2. Mengubah Warna Theme

Edit file `public/assets/css/style.bundle.css` atau tambahkan custom CSS:
```blade
@push('styles')
<style>
    :root {
        --bs-primary: #your-color;
    }
</style>
@endpush
```

### 5.3. Menambahkan Font Custom

Di `master.blade.php`:
```blade
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Your+Font:300,400,500,600,700" />
```

---

## 6. Tips & Best Practices

### ✅ DO's:

1. **Gunakan Named Routes**
   ```blade
   <a href="{{ route('dashboard') }}">Dashboard</a>
   ```

2. **Gunakan Asset Helper**
   ```blade
   <img src="{{ asset('path/to/image.jpg') }}">
   ```

3. **Pisahkan Logika dari View**
   - Controller untuk logic
   - View hanya untuk display

4. **Gunakan Components untuk Reusable Elements**
   ```blade
   @include('components.alert', ['message' => 'Success!'])
   ```

5. **Aktifkan Menu Berdasarkan Route**
   ```blade
   {{ request()->is('products*') ? 'active' : '' }}
   ```

### ❌ DON'Ts:

1. **Jangan Hardcode URL**
   ```blade
   <!-- ❌ Bad -->
   <a href="/products">Products</a>
   
   <!-- ✅ Good -->
   <a href="{{ route('products.index') }}">Products</a>
   ```

2. **Jangan Menaruh CSS/JS Inline di Banyak Tempat**
   - Gunakan `@push('styles')` dan `@push('scripts')`

3. **Jangan Ubah File di Folder `vendor/`**
   - File akan hilang saat update package

---

## 7. Troubleshooting

### Problem: Asset tidak muncul (CSS/JS/Images)

**Solusi**:
1. Pastikan file ada di `public/assets/`
2. Gunakan `asset()` helper:
   ```blade
   {{ asset('assets/css/style.bundle.css') }}
   ```
3. Clear cache:
   ```bash
   php artisan cache:clear
   php artisan view:clear
   ```

### Problem: Menu tidak active

**Solusi**:
Gunakan `request()->is()` untuk cek route:
```blade
{{ request()->is('products*') ? 'active' : '' }}
```

### Problem: Layout tidak muncul

**Solusi**:
1. Pastikan menggunakan `@extends('layouts.master')`
2. Pastikan ada `@section('content')` ... `@endsection`
3. Clear view cache: `php artisan view:clear`

### Problem: Error 404 saat akses halaman

**Solusi**:
1. Cek route di `routes/web.php`
2. Pastikan view file ada di `resources/views/`
3. Restart server: `php artisan serve`

---

## 📚 Referensi Tambahan

- **Laravel Blade Documentation**: https://laravel.com/docs/blade
- **Metronic Documentation**: Check `documentation.html` di folder template
- **Bootstrap 5 Docs**: https://getbootstrap.com/docs/5.0/

---

## 🎯 Langkah Selanjutnya

Setelah memahami integrasi ini, Anda bisa:

1. **Implementasi Authentication**
   - Laravel Breeze
   - Laravel Fortify
   - Laravel Jetstream

2. **Buat CRUD Operations**
   - Products
   - Users
   - Categories
   - dll

3. **Tambahkan Fitur Advanced**
   - DataTables
   - Charts
   - File Upload
   - Export Excel/PDF

4. **Deploy ke Production**
   - Konfigurasi `.env`
   - Setup database
   - Upload ke hosting

---

## 💡 Prinsip Integrasi Template ke Laravel (General)

Untuk mengintegrasikan template HTML apapun ke Laravel, ikuti langkah umum ini:

### **1. Copy Assets**
- Copy semua folder `css`, `js`, `images`, `fonts`, dll ke `public/assets/`

### **2. Buat Master Layout**
- Buat `resources/views/layouts/master.blade.php`
- Copy struktur HTML dari template
- Ganti path CSS/JS dengan `{{ asset() }}`
- Tambahkan `@yield('content')` di area konten
- Tambahkan `@stack('styles')` dan `@stack('scripts')`

### **3. Pecah Menjadi Partials**
- Header → `layouts/partials/header.blade.php`
- Sidebar → `layouts/partials/sidebar.blade.php`
- Footer → `layouts/partials/footer.blade.php`
- Include menggunakan `@include('layouts.partials.header')`

### **4. Buat Halaman Contoh**
- Buat file blade baru
- Gunakan `@extends('layouts.master')`
- Copy HTML content dari template
- Sesuaikan dengan data dynamic

### **5. Setup Routes**
- Tambahkan route di `routes/web.php`
- Gunakan named routes

### **6. Update Menu**
- Tambahkan menu items di sidebar
- Gunakan `{{ request()->is() }}` untuk active state

### **7. Testing**
- Test di berbagai ukuran layar
- Test semua menu links
- Test responsive behavior

### **8. Cleanup**
- Hapus kode yang tidak digunakan
- Optimize assets
- Document changes

---

**Selamat! Template Metronic sudah berhasil diintegrasikan ke Laravel Anda!** 🎉

Jika ada pertanyaan atau butuh bantuan lebih lanjut, silakan dokumentasikan issue yang Anda hadapi.
