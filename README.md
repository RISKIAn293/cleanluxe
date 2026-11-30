<p align="center">
  <img src="layouts/assets/img/logo_transparent.png" alt="CleanLuxe Logo" width="120">
</p>

# 💧 CleanLuxe — Smart & Premium Laundry Management System

> **Aplikasi Sistem Informasi Manajemen dan Kasir Laundry Berbasis Web (PHP OOP Native MVC)**  
> Disusun sesuai standar kurikulum tugas perkuliahan **Pemrograman Berbasis Web Lanjutan (PBWL)** karya **Bapak Suendri** (UIN Sumatera Utara Medan).

---

## 📸 Tampilan UI/UX & Desain Sistem (Liquid Glass)
Sistem ini dirancang mengikuti panduan antarmuka modern liquid-glass:
1. **Official 3D Logo**: CleanLuxe Liquid 3D Brandmark (`layouts/assets/img/logo_transparent.png`).
2. **Halaman Login**: *Soft Neumorphic & Frosted Glass* dengan toggle password, remember me, dan tombol aksi melayang.
3. **Dashboard Utama**: *Deep Midnight Dark Glassmorphism* dengan floating sidebar, 4 metric cards ber-glow neon, visual grafik activity wave, dan tabel transaksi kasir.
4. **Komponen Antarmuka**: *Liquid Glass* buttons, pill search inputs, badge status, dan toggle switch tema Gelap/Terang.
5. **Cetak Nota Pembayaran**: Template struk siap cetak (`window.print()`) dengan barcode dan watermark resmi CleanLuxe.

---

## 🗄️ Struktur Basis Data (MySQL / phpMyAdmin)
Nama database: **`dbcleanluxe`** (Skema 100% identik dengan modul tugas PBWL):

1. **`tb_users`**: Master akun petugas & administrator (`user_id`, `user_name`, `user_password`, `user_namalengkap`, `user_aktif`).
2. **`tb_pelanggan`**: Master data konsumen laundry (`pel_id`, `pel_nama`, `pel_alamat`, `pel_hp`).
3. **`tb_layanan`**: Master paket cucian & tarif harga (`lay_id`, `lay_jenis`, `lay_harga`).
4. **`tb_transaksi`**: Transaksi kasir penerimaan cucian (`trans_id`, `trans_id_pelanggan`, `trans_id_layanan`, `trans_tgl_masuk`, `trans_tgl_selesai`, `trans_berat`, `trans_total`).
   * *Formula Otomatis*: `trans_total = trans_berat * lay_harga`.

---

## 🚀 Cara Menjalankan Aplikasi di XAMPP

1. **Nyalakan XAMPP**:
   * Buka aplikasi **XAMPP Control Panel**.
   * Klik tombol **Start** pada modul **Apache** dan **MySQL**.

2. **Inisialisasi Database (Sangat Mudah)**:
   * **Cara 1 (Otomatis)**: Buka browser dan akses URL:  
     `http://localhost/Cleanluxe/setup.php`  
     *(Script ini akan otomatis membuat database `dbcleanluxe`, mengimpor seluruh tabel, dan mengisi sample data dummy lengkap)*.
   * **Cara 2 (Manual)**: Buka `http://localhost/phpmyadmin`, buat database `dbcleanluxe`, lalu impor file `database.sql`.

3. **Buka Aplikasi CleanLuxe**:
   * Akses URL: **`http://localhost/Cleanluxe`**

4. **Kredensial Login Default Petugas**:
   * **Username**: `admin`
   * **Password**: `admin123`
   *(Atau kasir: `kasir` / `admin123`)*

---

## 📂 Struktur Direktori Proyek (PHP OOP Native MVC)
```
Cleanluxe/
├── app/
│   ├── controllers/
│   │   ├── Auth.php          # Login, verifikasi hash bcrypt, session, logout
│   │   ├── Dashboard.php     # Ringkasan statistik, omset, kapasitas, tren
│   │   ├── Pelanggan.php     # CRUD tb_pelanggan
│   │   ├── Layanan.php       # CRUD tb_layanan & tarif
│   │   ├── Transaksi.php     # Transaksi kasir, kalkulasi berat x tarif, cetak nota
│   │   └── Users.php         # CRUD tb_users (manajemen akun petugas & status aktif)
│   ├── core/
│   │   ├── Bootstrap.php     # Front controller URL routing
│   │   ├── Controller.php    # Base controller (dashboard vs guest layout)
│   │   ├── Model.php         # PDO abstraction layer & auto-migration
│   │   └── Error.php         # 404 handler
│   └── models/
│       ├── User.php
│       ├── Pelanggan.php
│       ├── Layanan.php
│       └── Transaksi.php
├── inc/
│   └── config.php            # Konfigurasi, helper rupiah & tanggal, autoloader
├── layouts/
│   ├── assets/
│   │   ├── css/liquid-glass.css # Custom styling glassmorphism & neumorphism
│   │   ├── js/app.js            # Realtime price calculator & dark mode
│   │   └── img/logo.jpg         # 3D CleanLuxe logo asset
│   ├── dashboard.php         # Master layout dashboard admin/kasir
│   └── guest.php             # Master layout autentikasi login
├── .htaccess                 # Clean URL rewrite engine
├── database.sql              # DDL skema & data seed
├── setup.php                 # Installer database 1-klik
├── index.php                 # Entry point aplikasi
└── README.md
```
