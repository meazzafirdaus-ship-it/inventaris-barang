# 🔧 Panduan Instalasi Lengkap - Sistem Inventaris Barang

Panduan step-by-step untuk setup aplikasi Sistem Manajemen Inventaris di komputer Anda.

## 📋 Persyaratan Sistem

Sebelum memulai, pastikan sistem Anda memiliki:

- **PHP**: 8.2 atau lebih baru
- **MySQL/MariaDB**: Versi 5.7+ atau 8.0
- **Composer**: Latest version (dependency manager PHP)
- **Text Editor**: VS Code, Sublime, PhpStorm, atau sejenis
- **Terminal/Command Prompt**: Untuk menjalankan command

### Check Versi Installed

```bash
# Cek versi PHP
php --version

# Cek Composer
composer --version

# Cek MySQL
mysql --version
```

## 🚀 Step-by-Step Installation

### Step 1: Konfigurasi File .env

1. Buka file `.env` di root project
2. Update konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris
DB_USERNAME=root
DB_PASSWORD=
```

**Penjelasan:**

- `DB_HOST`: Lokasi database (localhost = 127.0.0.1)
- `DB_DATABASE`: Nama database yang akan dibuat
- `DB_USERNAME`: Username MySQL (default: root)
- `DB_PASSWORD`: Password MySQL (kosong jika tidak ada password)

### Step 2: Update Dependencies dengan Composer

Buka terminal di folder project dan jalankan:

```bash
composer update
```

Ini akan download semua library yang diperlukan Laravel. Tunggu sampai selesai (bisa 5-10 menit tergantung internet).

### Step 3: Generate Application Key

Jalankan command:

```bash
php artisan key:generate
```

Ini akan generate `APP_KEY` di file `.env` yang penting untuk enkripsi aplikasi.

### Step 4: Buat Database MySQL

Open MySQL Command Line atau MySQL Workbench dan jalankan:

```sql
CREATE DATABASE inventaris;
```

Atau via terminal:

```bash
mysql -u root -p -e "CREATE DATABASE inventaris;"
```

### Step 5: Jalankan Database Migration

Migration akan membuat tabel-tabel yang diperlukan:

```bash
php artisan migrate
```

Output yang benar:

```
Migration table created successfully.
Migrated: 0001_01_01_000000_create_users_table
Migrated: 0001_01_01_000001_create_cache_table
Migrated: 0001_01_01_000002_create_jobs_table
Migrated: 2026_03_05_000001_create_items_table
Migrated: 2026_03_05_000002_create_item_histories_table
```

✅ Jika tidak ada error, database sudah siap!

### Step 6: Seed Data Contoh (Opsional)

Untuk populate database dengan 8 barang contoh:

```bash
php artisan db:seed
```

Atau hanya seeder items:

```bash
php artisan db:seed --class=ItemSeeder
```

### Step 7: Jalankan Development Server

```bash
php artisan serve
```

Output akan menampilkan:

```
Laravel development server started: http://127.0.0.1:8000
```

## 🌐 Akses Aplikasi

Buka browser dan akses URL:

### Halaman Utama

- **Dashboard**: http://localhost:8000/dashboard
- **Daftar Barang**: http://localhost:8000/items
- **Tambah Barang**: http://localhost:8000/items/create

## 📚 File Struktur Database

### Items Table

Menyimpan data barang:

- `id` - ID unik
- `nama_barang` - Nama barang
- `deskripsi` - Detail barang
- `lokasi` - Lokasi penyimpanan
- `kondisi` - Status (baik/rusak/perlu_servis)
- `stok` - Jumlah stok
- `stok_minimal` - Batas notifikasi
- `kategori` - Kategori barang

### Item_Histories Table

Menyimpan riwayat perubahan:

- `id` - ID unik
- `item_id` - Referensi ke items
- `tipe_perubahan` - Jenis (kondisi/stok/lokasi)
- `nilai_lama` - Nilai sebelumnya
- `nilai_baru` - Nilai sekarang
- `keterangan` - Catatan

## ⚠️ Troubleshooting

### Problem: "SQLSTATE[HY000]: General error: 1194"

**Solusi:**

```bash
php artisan migrate:refresh
php artisan migrate
```

### Problem: "Class 'App\Models\Item' not found"

**Solusi:**

```bash
composer dump-autoload
php artisan cache:clear
```

### Problem: Port 8000 Sudah Terpakai

Gunakan port lain:

```bash
php artisan serve --port=8001
```

Lalu buka: http://localhost:8001

### Problem: "No application encryption key has been set"

**Solusi:**

```bash
php artisan key:generate
```

### Problem: "Access denied for user 'root'@'localhost'"

Database password salah atau user tidak ada. Update `.env`:

```env
DB_USERNAME=nama_user
DB_PASSWORD=password_anda
```

### Problem: "Cannot drop database 'inventaris'; database doesn't exist"

Database belum dibuat. Buat terlebih dahulu di MySQL:

```sql
CREATE DATABASE inventaris;
```

## 🔄 Perintah Penting

### Reset Database Completely

```bash
php artisan migrate:reset
php artisan migrate
php artisan db:seed
```

### Clear Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Check Database Connection

```bash
php artisan tinker
DB::connection()->getPDO();
# Jika berhasil, tidak ada error
exit
```

### List Routes

```bash
php artisan route:list
```

## 📱 Test Data

Setelah seed, database sudah berisi 8 barang contoh:

- Laptop Dell XPS 13 (Baik) - 5 unit
- Monitor LG 24 Inch (Baik) - 8 unit
- Printer HP LaserJet (Rusak) - 2 unit
- Meja Kerja Kayu (Baik) - 3 unit
- Kursi Kantor Executive (Perlu Servis) - 1 unit
- Keyboard Mekanik RGB (Baik) - 2 unit
- Mouse Wireless Logitech (Baik) - 15 unit
- UPS Stabilizer 2000VA (Baik) - 4 unit

## 🎯 Next Steps

Setelah instalasi selesai:

1. **Buka Dashboard**: http://localhost:8000/dashboard
2. **Lihat statistik** - Cek total barang, stok, kondisi
3. **Jelajahi daftar barang** - Lihat semua barang dari data seeder
4. **Coba tambah barang** - Klik "Tambah Barang" dan isi form
5. **Update kondisi** - Edit barang untuk perubahan data dan lihat riwayat

## 📖 Dokumentasi Lanjut

- **README.md** - Informasi umum project
- **DOKUMENTASI.md** - Dokumentasi lengkap fitur
- **QUICK_START.md** - Panduan cepat

## ✅ Checklist Setup

- [ ] PHP 8.2+ installed
- [ ] MySQL/MariaDB running
- [ ] Composer updated
- [ ] `.env` database configured
- [ ] `composer update` completed
- [ ] `php artisan key:generate` executed
- [ ] Database `inventaris` created
- [ ] `php artisan migrate` successful
- [ ] `php artisan db:seed` completed (optional)
- [ ] `php artisan serve` running
- [ ] Browser dapat akses http://localhost:8000/dashboard
- [ ] Test data visible di halaman

---

**Aplikasi siap digunakan! Selamat menggunakan Sistem Inventaris Barang. 🎉**

Untuk bantuan lebih lanjut, baca dokumentasi lengkap di **DOKUMENTASI.md**
