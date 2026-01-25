# Role-Based Admin Sidebar Configuration

## Setup yang Telah Dilakukan

### 1. Admin Roles
Terdapat 2 role admin:
- **superadmin**: Akses penuh ke semua menu
- **media**: Akses terbatas hanya ke menu "Media & Informasi"

### 2. Admin Accounts
Berikut mapping email ke role:
- `admin@balaiindustri.go.id` → Role: **superadmin** (akses penuh)
- `adminberitabbkkp@gmail.com` → Role: **media** (hanya Media & Informasi)

### 3. Sidebar Menu

#### Untuk Superadmin (admin@balaiindustri.go.id)
Menampilkan semua menu:
- Dashboard
- Pengaturan Menu
- Layanan (dengan submenu)
- Standar Pelayanan (dengan submenu)
- **Media & Informasi** (dengan submenu)
- Tentang Kami (dengan submenu)
- Halal Center (dengan submenu)
- Kunjungan / Pesan
- Testimoni
- Partner
- Rating Layanan
- Curve Rating
- Skor IPK
- Survey Layanan Pelanggan
- Slider Beranda

#### Untuk Media Admin (adminberitabbkkp@gmail.com)
Hanya menampilkan menu:
- **Media & Informasi**
  - Berita
  - Publikasi
  - Pengumuman
  - Keterbukaan Informasi Publik
  - Semua

### 4. File yang Dimodifikasi
- `resources/views/layouts/admin.blade.php` - Sidebar dengan conditional display berdasarkan role
- `app/Http/Controllers/Auth/AuthenticatedSessionController.php` - Menyimpan role ke session saat login
- `database/migrations/2026_01_25_000000_update_admin_roles.php` - Migration untuk update role admin

### 5. Cara Kerja
```php
// Di admin.blade.php
@php
    $adminRole = session('admin_role', 'superadmin');
    $isMediaAdmin = $adminRole === 'media';
@endphp

// Menu yang hanya untuk superadmin
@if(!$isMediaAdmin)
    <!-- Menu Dashboard, Layanan, dll -->
@endif

// Menu yang untuk semua role
<!-- Menu Media & Informasi (tanpa @if) -->
```

### 6. Menambah Admin Baru
Untuk menambah admin dengan role tertentu:
```sql
INSERT INTO admins (name, email, password, role, created_at, updated_at)
VALUES ('Nama Admin', 'email@example.com', '$2y$12$...', 'media', NOW(), NOW());
```

Atau via Laravel:
```php
\App\Models\Admin::create([
    'name' => 'Nama Admin',
    'email' => 'email@example.com',
    'password' => \Hash::make('password'),
    'role' => 'media', // atau 'superadmin'
]);
```
