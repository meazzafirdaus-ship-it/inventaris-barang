# Sistem Manajemen Inventaris + Monitoring Kondisi Barang

Aplikasi web-based untuk mengelola dan memonitor inventaris barang dengan fitur tracking kondisi, notifikasi stok, dan riwayat perubahan.

## 📋 Fitur Utama

✅ **Data Barang + Lokasi**

- Input dan kelola data barang dengan detail lengkap
- Tracking lokasi penyimpanan barang
- Kategori barang untuk organisasi lebih baik

✅ **Status Kondisi Barang**

- Monitoring kondisi barang (Baik, Rusak, Perlu Servis)
- Update status kondisi dengan catatan
- Tracking riwayat perubahan kondisi

✅ **Riwayat Perubahan Barang**

- Log otomatis setiap perubahan data barang
- Tracking perubahan kondisi, stok, dan lokasi
- Timeline riwayat dengan timestamp

✅ **Notifikasi Stok Hampir Habis**

- Pengaturan stok minimal untuk setiap barang
- Notifikasi otomatis ketika stok di bawah batas minimal
- Alert visual di dashboard dan daftar barang

✅ **Dashboard Statistik Barang**

- Overview total barang dalam sistem
- Statistik kondisi barang (pie chart data)
- Monitoring barang rusak dan perlu servis
- List barang dengan stok hampir habis
- Riwayat perubahan terbaru

## 🗂️ Struktur Project

```
├── app/
│   ├── Http/Controllers/
│   │   ├── ItemController.php          # CRUD barang
│   │   └── DashboardController.php     # Dashboard statistik
│   └── Models/
│       ├── Item.php                    # Model barang
│       └── ItemHistory.php             # Model riwayat perubahan
├── database/
│   ├── migrations/
│   │   ├── *_create_items_table.php
│   │   └── *_create_item_histories_table.php
│   └── seeders/
│       └── ItemSeeder.php              # Data contoh
├── resources/views/
│   ├── dashboard.blade.php             # Dashboard utama
│   └── items/
│       ├── index.blade.php             # Daftar barang
│       ├── create.blade.php            # Form tambah barang
│       ├── edit.blade.php              # Form edit barang
│       └── show.blade.php              # Detail barang
└── routes/
    └── web.php                         # Route aplikasi
```

## 🚀 Instalasi & Setup

### 1. Prerequisite

- PHP 8.2 atau lebih baru
- Laravel 11
- MySQL atau database lain
- Composer

### 2. Instalasi Database

Jalankan migrasi untuk membuat tabel:

```bash
php artisan migrate
```

Tabel yang akan dibuat:

- `items` - Data barang
- `item_histories` - Riwayat perubahan

### 3. Seed Data Contoh (Opsional)

Untuk populate database dengan data contoh:

```bash
php artisan db:seed --class=ItemSeeder
```

Atau seed semua:

```bash
php artisan db:seed
```

Ini akan membuat 8 barang contoh dengan berbagai kategori dan kondisi.

### 4. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

## 📖 Panduan Penggunaan

### Dashboard (`/dashboard`)

Halaman utama yang menampilkan:

- Total jumlah barang
- Jumlah barang dengan stok hampir habis
- Jumlah barang rusak
- Jumlah barang perlu servis
- Statistik kondisi barang
- Notifikasi barang dengan stok rendah
- Riwayat perubahan terbaru

### Daftar Barang (`/items`)

Menampilkan tabel lengkap semua barang dengan:

- Nama barang
- Kategori
- Lokasi penyimpanan
- Status stok (normal/rendah)
- Status kondisi
- Tombol aksi (Lihat, Edit, Hapus)

### Tambah Barang (`/items/create`)

Form untuk menambah barang baru dengan input:

- **Informasi Dasar**: Nama, Kategori, Deskripsi
- **Lokasi & Kondisi**: Lokasi penyimpanan, Status kondisi
- **Manajemen Stok**: Jumlah stok, Stok minimal

### Edit Barang (`/items/{id}/edit`)

Form untuk memperbarui barang dengan input sama seperti tambah + field catatan perubahan

### Detail Barang (`/items/{id}`)

Halaman detail barang yang menampilkan:

- Informasi lengkap barang
- Status kondisi dan stok
- Progress bar stok vs minimal
- **Riwayat Perubahan**: Timeline lengkap semua perubahan barang

## 📊 Database Schema

### Tabel: items

| Kolom        | Tipe      | Deskripsi                        |
| ------------ | --------- | -------------------------------- |
| id           | BIGINT    | Primary Key                      |
| nama_barang  | VARCHAR   | Nama barang                      |
| deskripsi    | TEXT      | Deskripsi detail                 |
| lokasi       | VARCHAR   | Lokasi penyimpanan               |
| kondisi      | ENUM      | Status: baik/rusak/perlu_servis  |
| stok         | INT       | Jumlah stok saat ini             |
| stok_minimal | INT       | Notifikasi jika stok ≤ nilai ini |
| kategori     | VARCHAR   | Kategori barang                  |
| created_at   | TIMESTAMP | Tanggal dibuat                   |
| updated_at   | TIMESTAMP | Tanggal diperbarui               |

### Tabel: item_histories

| Kolom          | Tipe      | Deskripsi                  |
| -------------- | --------- | -------------------------- |
| id             | BIGINT    | Primary Key                |
| item_id        | BIGINT    | Foreign Key ke items       |
| tipe_perubahan | VARCHAR   | Jenis: kondisi/stok/lokasi |
| nilai_lama     | TEXT      | Nilai sebelumnya           |
| nilai_baru     | TEXT      | Nilai sesudahnya           |
| keterangan     | TEXT      | Catatan perubahan          |
| created_at     | TIMESTAMP | Tanggal perubahan          |

## 🛠️ Fitur Teknis

### Automatic History Tracking

Setiap perubahan data barang otomatis dicatat:

```php
$item->updateKondisi('rusak', 'Goresan pada layar');
$item->updateStok(10, 'Restock barang');
$item->updateLokasi('Gudang B', 'Dipindahkan');
```

### Stok Monitoring

Aplikasi otomatis mendeteksi stok rendah:

```php
$item->isStokLow() // true jika stok <= stok_minimal
```

### Relationship

- Item → memiliki banyak ItemHistory
- ItemHistory → dimiliki oleh satu Item

## 🎨 UI/UX

- **Design**: Bootstrap 5.3 modern & responsive
- **Icons**: Font Awesome 6.4
- **Color Scheme**: Purple gradient navbar, badge color coding
- **Mobile Friendly**: Fully responsive design
- **Dark/Alert Colors**:
    - Green (✓ Baik) - `bg-success`
    - Red (✗ Rusak/Alert) - `bg-danger`
    - Yellow (⚙ Perlu Servis) - `bg-warning`

## 📱 Routes

| Method | Route              | Controller          | Function |
| ------ | ------------------ | ------------------- | -------- |
| GET    | `/dashboard`       | DashboardController | index    |
| GET    | `/items`           | ItemController      | index    |
| GET    | `/items/create`    | ItemController      | create   |
| POST   | `/items`           | ItemController      | store    |
| GET    | `/items/{id}`      | ItemController      | show     |
| GET    | `/items/{id}/edit` | ItemController      | edit     |
| PUT    | `/items/{id}`      | ItemController      | update   |
| DELETE | `/items/{id}`      | ItemController      | destroy  |

## 🔍 Tips Penggunaan

1. **Setup Stok Minimal**: Atur stok minimal sesuai kebutuhan untuk notifikasi yang tepat
2. **Monitoring Kondisi**: Update status kondisi secara berkala untuk tracking yang akurat
3. **Catatan Perubahan**: Selalu tambahkan keterangan saat ada perubahan untuk dokumentasi
4. **Backup Data**: Lakukan backup database secara berkala
5. **Verifikasi Import**: Jika import bulk, verifikasi sebelum save

## 🚨 Troubleshooting

### Database tidak terbuat

```bash
php artisan migrate:refresh
```

### Data seeder tidak terisi

```bash
php artisan db:seed --class=ItemSeeder
```

### Cache gagal

```bash
php artisan cache:clear
php artisan config:clear
```

## 📝 Lisensi

MIT License - Bebas digunakan dan dimodifikasi

## 📧 Support

Untuk pertanyaan atau issue, silakan buat issue di repository atau hubungi tim development.

---

**Dibuat dengan Laravel 11 & Bootstrap 5**
