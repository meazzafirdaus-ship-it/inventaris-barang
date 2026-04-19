# 🚀 Quick Start Guide - Inventaris Barang

## Setup Cepat Aplikasi

### Step 1: Update Environment (.env)

Pastikan database configuration sudah benar di `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris
DB_USERNAME=root
DB_PASSWORD=
```

### Step 2: Install Dependencies

```bash
composer update
```

### Step 3: Generate App Key (jika belum ada)

```bash
php artisan key:generate
```

### Step 4: Buat Database

CREATE DATABASE jika belum ada:

```bash
# MySQL
mysql -u root -p -e "CREATE DATABASE inventaris;"
```

### Step 5: Jalankan Migrasi

```bash
php artisan migrate
```

### Step 6: Seed Data Contoh (Optional)

```bash
php artisan db:seed
```

### Step 7: Run Server

```bash
php artisan serve
```

## 🌐 Akses Aplikasi

- **URL Utama**: http://localhost:8000
- **Dashboard**: http://localhost:8000/dashboard
- **Daftar Barang**: http://localhost:8000/items
- **Tambah Barang**: http://localhost:8000/items/create

## 📝 Pertama Kali Membuka

1. Buka `http://localhost:8000/dashboard`
2. Anda akan melihat dashboard dengan statistik barang
3. Klik "Daftar Barang" untuk melihat semua barang
4. Klik "Tambah Barang" untuk menambah barang baru

## 💾 Database Migration Files

Database akan membuat 2 tabel otomatis:

1. **items** - Table utama untuk barang
2. **item_histories** - Table untuk riwayat perubahan

## 🔄 Reset Database

Jika ingin reset database (hapus semua data):

```bash
php artisan migrate:refresh --seed
```

## ⚠️ Common Issues

### "SQLSTATE[HY000]: General error: 1194"

Likely foreign key issue. Reset migrations:

```bash
php artisan migrate:reset
php artisan migrate
```

### "Class not found"

Update composer:

```bash
composer update
php artisan dump-autoload
```

---

**Aplikasi siap digunakan! 🎉**
