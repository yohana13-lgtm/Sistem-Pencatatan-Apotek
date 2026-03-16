# Sistem-Pencatatan-Apotek

## Disclaimer
Sistem **Sistem Pencatatan Apotek** ini merupakan **sistem CRUD pertama yang saya buat saat masa perkuliahan**.  
Proyek ini dibuat sebagai latihan dasar untuk memahami konsep pengembangan web dan pengelolaan database.

Struktur sistem masih menggunakan teknologi dasar seperti:

- PHP Native
- CSS
- Library Bootstrap
- MySQL

Karena ini merupakan proyek pembelajaran awal, beberapa implementasi seperti **struktur kode, keamanan, dan optimasi sistem** masih dapat ditingkatkan pada pengembangan selanjutnya.

---

## Overview
Sistem ini digunakan untuk membantu pencatatan operasional sederhana di sebuah apotek, seperti pengelolaan data obat, supplier, karyawan, serta transaksi penjualan obat.

Beberapa halaman utama pada sistem ini antara lain:

- Data Karyawan
- Data Obat
- Data Supplier
- Transaksi
- Profil User

---

## Fitur Sistem

### Manajemen User
- Registrasi user
- Login user
- Update profil

### Data Karyawan
- Tambah data karyawan
- Edit data karyawan
- Hapus data karyawan
- Upload foto karyawan

### Data Obat
- Tambah data obat
- Edit data obat
- Hapus data obat
- Pencarian data obat

### Data Supplier
- Tambah data supplier
- Edit data supplier
- Hapus data supplier

### Transaksi
- Tambah transaksi obat
- Perhitungan otomatis grand total
- Pencatatan tanggal transaksi

---

## Teknologi yang Digunakan

Backend
- PHP Native

Frontend
- HTML
- CSS
- Bootstrap

Database
- MySQL

---

## Login Simulation

Untuk mencoba sistem secara langsung, gunakan akun berikut:

```
Username : abi000
Password : 123
```

Catatan:

Password pada sistem ini **tidak menggunakan hashing** karena proyek ini dibuat untuk tujuan pembelajaran dasar.

Password juga dapat dilihat langsung pada **database tabel `users`**.

---

## Struktur Project (Sederhana)

```
assets/
    css/
    img/

pages/
    data_obat.php
    data_karyawan.php
    data_supplier.php
    transaksi.php

functions.php
login.php
index.php
logout.php
```

---

## Tujuan Pembuatan

Proyek ini dibuat untuk mempelajari:

- Konsep CRUD (Create, Read, Update, Delete)
- Penggunaan PHP Native
- Integrasi PHP dengan MySQL
- Pengelolaan data sederhana dalam sistem informasi

---

## Catatan Pengembangan

Beberapa hal yang dapat ditingkatkan pada versi selanjutnya:

- Implementasi password hashing
- Penggunaan prepared statements
- Refactoring struktur project menggunakan MVC
- Peningkatan keamanan sistem
- UI/UX yang lebih modern

---

## Author

Developed by:

**Abigael Sihite**
