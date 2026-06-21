# MAGER - Manajemen Gudang Efektif & Rapi

Aplikasi web manajemen gudang berbasis **PHP CodeIgniter 4** dengan tampilan yang ramah dan mudah digunakan.

## Fitur Utama

- **Dashboard Visual** — Ringkasan data gudang dengan grafik dan statistik
- **Manajemen Barang & Kategori** — CRUD data master barang
- **Barang Masuk (Inbound)** — PO Tracking, Penerimaan Barang, Quality Control
- **Barang Keluar (Outbound)** — Sales Order, Picking & Packing, Konfirmasi Pengiriman
- **Laporan Otomatis** — Mutasi Barang & Stok Kritis
- **Manajemen Pengguna** — Role Admin & Operator dengan hak akses berbeda
- **Export Excel (.xlsx)** & **Export PDF (.pdf)**

## Akun Demo

| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin123` |
| Operator (Staf Gudang) | `operator` | `operator123` |

## Hak Akses

| Fitur | Admin | Operator |
|-------|-------|----------|
| Dashboard, Lihat Barang & Rak | ✅ | ✅ |
| CRUD Barang, Kategori | ✅ | ❌ |
| Buat PO & SO | ✅ | ❌ |
| Terima Barang (Inbound) | ✅ | ✅ |
| Picking, Packing, Pengiriman | ✅ | ✅ |
| Laporan Stok Kritis | ✅ | ✅ |
| Laporan Mutasi | ✅ | ❌ |
| Export Excel/PDF | ✅ | ❌ |
| Kelola Pengguna | ✅ | ❌ |

## Persyaratan

- PHP 8.1 atau lebih baru
- MySQL / MariaDB
- Composer
- XAMPP / Laragon / WAMP (disarankan)

## Instalasi

### 1. Clone / Copy Project

Letakkan folder project di direktori web server, contoh:
```
C:\xampp_new\htdocs\MAGER
```

### 2. Install Dependencies

```bash
cd MAGER
composer install
```

### 3. Setup Database

**Opsi A — Import SQL (paling mudah):**
1. Buka phpMyAdmin (`http://localhost/phpmyadmin`)
2. Import file `database/mager_db.sql`

**Opsi B — Migration:**
```bash
php spark migrate
php spark db:seed DatabaseSeeder
```

### 4. Konfigurasi Environment

File `.env` sudah disiapkan. Sesuaikan jika perlu:
```
database.default.hostname = localhost
database.default.database = mager_db
database.default.username = root
database.default.password =
app.baseURL = 'http://localhost/MAGER/public/'
```

### 5. Jalankan Aplikasi

**Via XAMPP:**
Akses `http://localhost/MAGER/public/`

**Via PHP Built-in Server:**
```bash
php spark serve
```
Akses `http://localhost:8080/`

## Struktur Menu

| Menu | Fungsi |
|------|--------|
| Dashboard | Ringkasan visual data gudang |
| Data Barang | Kelola semua barang di gudang |
| Kategori | Kelola kategori barang |
| Export Excel | Download data ke .xlsx |
| Export PDF | Download laporan ke .pdf |

## Teknologi

- **Framework:** CodeIgniter 4
- **Database:** MySQL
- **UI:** Bootstrap 5, Bootstrap Icons
- **Chart:** Chart.js
- **Excel:** PhpSpreadsheet
- **PDF:** TCPDF

## Lisensi

Project ini dibuat untuk keperluan edukasi dan pembelajaran.
