# 📦 Sistem Manajemen Inventaris + Monitoring Kondisi Barang

Aplikasi web berbasis **Laravel 11** untuk mengelola inventaris barang dengan fitur tracking kondisi, monitoring stok, dan riwayat perubahan otomatis.

![Laravel](https://img.shields.io/badge/Laravel-11.x-red?logo=laravel) ![PHP](https://img.shields.io/badge/PHP-8.2+-blue?logo=php) ![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple?logo=bootstrap) ![License](https://img.shields.io/badge/License-MIT-green)

## ✨ Fitur Utama

### 📊 Dashboard Statistik

- Overview total barang dalam sistem
- Visualisasi statistik kondisi barang
- Notifikasi barang dengan stok hampir habis
- Riwayat perubahan terbaru (timeline)

### 📦 Manajemen Barang (CRUD)

- Input/edit data barang lengkap
- Kategori barang untuk organisasi
- Tracking lokasi penyimpanan
- Daftar barang dengan filter dan search

### 🔔 Monitoring Stok

- Pengaturan stok minimal per barang
- Notifikasi otomatis ketika stok rendah
- Alert visual pada dashboard dan daftar barang

### 🎯 Status Kondisi Barang

- Tracking kondisi barang: **Baik** | **Rusak** | **Perlu Servis**
- Update status dengan catatan
- Label visual berbeda untuk setiap status

### 📜 Riwayat Perubahan Otomatis

- Log otomatis setiap perubahan data barang
- Timeline riwayat dengan timestamp
- Tracking perubahan kondisi, stok, dan lokasi
- Catatan/keterangan untuk setiap perubahan

## 🚀 Instalasi Cepat

### Prerequisite

```
- PHP 8.2+
- MySQL/MariaDB
- Composer
```

### Setup Langkah demi Langkah

```bash
# 1. Konfigurasi Database (.env)
DB_DATABASE=inventaris
DB_USERNAME=root
DB_PASSWORD=

# 2. Install Dependencies
composer update

# 3. Generate Key
php artisan key:generate

# 4. Jalankan Migrasi
php artisan migrate

# 5. Seed Data Contoh (optional)
php artisan db:seed

# 6. Run Server
php artisan serve
```

Buka `http://localhost:8000/dashboard` di browser Anda.

**Untuk panduan detail, lihat [QUICK_START.md](./QUICK_START.md)**

## 📂 Struktur Project

```
inventaris/
├── app/
│   ├── Http/Controllers/
│   │   ├── ItemController.php           # CRUD barang
│   │   └── DashboardController.php      # Dashboard & statistik
│   └── Models/
│       ├── Item.php                     # Model barang
│       └── ItemHistory.php              # Model riwayat
├── database/
│   ├── migrations/
│   │   ├── *_create_items_table.php
│   │   └── *_create_item_histories_table.php
│   └── seeders/
│       └── ItemSeeder.php
├── resources/views/
│   ├── dashboard.blade.php              # Dashboard utama
│   └── items/
│       ├── index.blade.php              # Daftar barang
│       ├── create.blade.php             # Form tambah
│       ├── edit.blade.php               # Form edit
│       └── show.blade.php               # Detail barang
├── routes/
│   └── web.php                          # Route aplikasi
├── DOKUMENTASI.md                       # Dokumentasi lengkap
└── QUICK_START.md                       # Panduan cepat
```

## 🌐 Route/URL

| Method | Route              | Deskripsi               |
| ------ | ------------------ | ----------------------- |
| GET    | `/dashboard`       | Dashboard statistik     |
| GET    | `/items`           | Daftar semua barang     |
| GET    | `/items/create`    | Form tambah barang      |
| POST   | `/items`           | Simpan barang baru      |
| GET    | `/items/{id}`      | Detail barang & riwayat |
| GET    | `/items/{id}/edit` | Form edit barang        |
| PUT    | `/items/{id}`      | Update barang           |
| DELETE | `/items/{id}`      | Hapus barang            |

## 🗄️ Database Schema

### Tabel: items

```
id (PK)
nama_barang VARCHAR
deskripsi TEXT
lokasi VARCHAR
kondisi ENUM (baik, rusak, perlu_servis)
stok INT
stok_minimal INT
kategori VARCHAR
created_at TIMESTAMP
updated_at TIMESTAMP
```

### Tabel: item_histories

```
id (PK)
item_id (FK)
tipe_perubahan VARCHAR (kondisi, stok, lokasi)
nilai_lama TEXT
nilai_baru TEXT
keterangan TEXT
created_at TIMESTAMP
```

## 🛠️ Fitur Teknis

### Automatic History Tracking

```php
// Method helper untuk tracking otomatis
$item->updateKondisi('rusak', 'Goresan pada layar');
$item->updateStok(10, 'Restock dari supplier');
$item->updateLokasi('Gudang B', 'Dipindahkan');
```

### Stok Monitoring

```php
// Cek apakah stok rendah
if ($item->isStokLow()) {
    // Notifikasi stok rendah
}
```

### Relationship

```php
// Item memiliki banyak history
$item->histories()->get();

// History milik satu item
$history->item()->get();
```

## 🎨 Design & UI

- **Framework**: Bootstrap 5.3 - Responsive & Modern
- **Icons**: Font Awesome 6.4
- **Color Coding**:
    - 🟢 Baik (Green) - Normal
    - 🔴 Rusak (Red) - Alert
    - 🟡 Perlu Servis (Yellow) - Warning
- **Mobile Responsive**: Fully optimized untuk mobile

## 📸 Screenshot Fitur

### Dashboard

- Statistics cards (Total, Stok Rendah, Rusak, Perlu Servis)
- Notifikasi barang dengan stok hampir habis
- Statistik kondisi barang
- Riwayat perubahan terbaru

### Daftar Barang

- Tabel lengkap dengan sort & filter
- Status stok dan kondisi
- Quick action buttons (View, Edit, Delete)

### Detail Barang

- Info lengkap barang
- Progress bar stok vs minimal
- Timeline riwayat perubahan
- Edit/Hapus quick access

## 💡 Tips Penggunaan

1. **Atur Stok Minimal**: Sesuaikan dengan kebutuhan bisnis untuk notifikasi akurat
2. **Update Berkelanjutan**: Monitor dan update kondisi barang secara rutin
3. **Catatan Penting**: Selalu tambah keterangan saat ada perubahan
4. **Backup Regular**: Backup database secara berkala
5. **Review Dashboard**: Periksa dashboard minimal setiap hari

## 🔒 Security Notes

- Input validation pada semua form
- Mass assignment protection di Models
- CSRF token protection
- SQL injection prevention via Eloquent ORM

## 📖 Dokumentasi

- **[DOKUMENTASI.md](./DOKUMENTASI.md)** - Dokumentasi lengkap & detail
- **[QUICK_START.md](./QUICK_START.md)** - Panduan setup cepat

## ⚙️ Development

### Testing Database Reset

```bash
php artisan migrate:refresh --seed
```

### Cache Clearing

```bash
php artisan cache:clear
php artisan config:clear
```

### Database Seeding

```bash
php artisan db:seed --class=ItemSeeder
```

## 🐛 Troubleshooting

| Issue                    | Solution                                              |
| ------------------------ | ----------------------------------------------------- |
| Database migration error | `php artisan migrate:refresh`                         |
| Data seeder not working  | `php artisan db:seed --class=ItemSeeder`              |
| Port 8000 already in use | `php artisan serve --port=8001`                       |
| Cache/config error       | `php artisan cache:clear && php artisan config:clear` |

## 📦 Technology Stack

- **Backend**: Laravel 11
- **Database**: MySQL/MariaDB
- **Frontend**: Blade Templates, Bootstrap 5, HTML/CSS
- **Icons**: Font Awesome 6
- **ORM**: Eloquent

## 📝 License

MIT License - Bebas digunakan dan dimodifikasi untuk keperluan pribadi maupun komersial.

## 👤 Author

Dibuat dengan ❤️ menggunakan Laravel Framework

---

**Untuk pertanyaan lebih lanjut, lihat [DOKUMENTASI.md](./DOKUMENTASI.md)**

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
