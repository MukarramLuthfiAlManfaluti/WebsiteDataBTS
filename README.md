# 📡 Website Manajemen Data BTS (Base Transceiver Station)

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-11.x-red.svg" alt="Laravel Version">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue.svg" alt="PHP Version">
  <img src="https://img.shields.io/badge/License-MIT-green.svg" alt="License">
</p>

## 📋 Tentang Aplikasi

Website Manajemen Data BTS adalah sistem informasi berbasis web yang dirancang untuk mengelola dan memantau data Base Transceiver Station (BTS) atau menara telekomunikasi. Aplikasi ini membantu operator telekomunikasi dalam melakukan inventarisasi, pemantauan, dan manajemen infrastruktur BTS secara efisien.

### 🎯 Tujuan Aplikasi

- Mengelola data inventaris BTS secara terpusat
- Memudahkan pencarian dan filtering data BTS berdasarkan lokasi
- Menyediakan informasi detail mengenai status operasional BTS
- Menghasilkan laporan dan export data untuk keperluan analisis
- Memantau distribusi BTS berdasarkan wilayah administratif

---

## ✨ Fitur Utama

### 1. 🔐 Autentikasi & Manajemen User
- Login dan Register dengan validasi
- Manajemen sesi user
- Logout & Remember Me

### 2. 📊 Manajemen Data BTS (CRUD)
- **Create**: Menambah data BTS baru dengan validasi lengkap
- **Read**: Melihat daftar dan detail BTS
- **Update**: Memperbarui informasi BTS
- **Delete**: Menghapus data BTS dengan konfirmasi

### 3. 🗺️ Informasi Lokasi
- Input koordinat GPS (Latitude & Longitude)
- Pengelompokan berdasarkan Kecamatan dan Desa/Kelurahan
- Validasi koordinat geografis

### 4. 📈 Fitur Tambahan
- **Export Data**: Export data BTS ke format Excel
- **Filter & Search**: Pencarian berdasarkan Site ID, Nama, Lokasi
- **Status Monitoring**: Pemantauan status BTS (Aktif/Tidak Aktif)
- **Activity Log**: Pencatatan aktivitas perubahan data

### 5. 📱 User Interface
- Responsive design (desktop & mobile friendly)
- Interface yang intuitif dan mudah digunakan
- Bootstrap 5 untuk tampilan modern

---

## 🛠️ Teknologi yang Digunakan

### Backend
- **Laravel 11.x** - PHP Framework
- **PHP 8.2+** - Server-side scripting
- **MySQL/SQLite** - Database management

### Frontend
- **Blade Template Engine** - Laravel templating
- **Bootstrap 5** - CSS Framework
- **JavaScript/jQuery** - Client-side scripting
- **Livewire** - Dynamic UI components
- **Vite** - Asset bundler

### Libraries & Packages
- **Maatwebsite/Laravel-Excel** - Export data ke Excel
- **DOMPDF** - Generate PDF reports
- **Laravel Breeze** - Authentication scaffolding

---

## 📦 Instalasi

### Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/MariaDB atau SQLite

### Langkah-langkah Instalasi

1. **Clone Repository**
```bash
git clone https://github.com/MukarramLuthfiAlManfaluti/WebsiteDataBTS.git
cd WebsiteDataBTS
```

2. **Install Dependencies**
```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

3. **Konfigurasi Environment**
```bash
# Copy file .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

4. **Konfigurasi Database**

Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=website_bts
DB_USERNAME=root
DB_PASSWORD=
```

5. **Migrasi Database**
```bash
# Jalankan migrasi
php artisan migrate

# (Optional) Jalankan seeder untuk data dummy
php artisan db:seed
```

6. **Build Assets**
```bash
# Development
npm run dev

# Production
npm run build
```

7. **Jalankan Aplikasi**
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

---

## 📂 Struktur Database

### Tabel Utama

#### 1. **users** - Data pengguna
- id, name, email, password
- created_at, updated_at

#### 2. **transceivers** - Data BTS
- id, site_id, no, site_name
- pemilik_menara, alamat
- kecamatan_id, administrative_region_id
- latitude, longitude
- status (Aktif/Tidak Aktif)
- created_at, updated_at

#### 3. **kecamatans** - Data Kecamatan
- id, name, code
- created_at, updated_at

#### 4. **administrative_regions** - Data Desa/Kelurahan
- id, name, type, kecamatan_id
- created_at, updated_at

#### 5. **activity_logs** - Log aktivitas
- id, user_id, action, model_type, model_id
- old_data, new_data
- created_at, updated_at

---

## 🚀 Penggunaan

### 1. Login ke Sistem
- Akses halaman login di `/login`
- Gunakan kredensial yang telah terdaftar
- Atau register akun baru di `/register`

### 2. Menambah Data BTS
1. Klik menu "Tambah BTS" atau navigasi ke `/transceivers/create`
2. Isi form dengan data lengkap:
   - Site ID (unik, wajib)
   - Pemilik Menara (wajib)
   - Alamat (wajib)
   - Kecamatan & Desa/Kelurahan
   - Koordinat GPS
   - Status operasional
3. Klik "Simpan"

### 3. Melihat Daftar BTS
- Akses halaman `/transceivers`
- Gunakan fitur search dan filter
- Klik "Detail" untuk melihat informasi lengkap

### 4. Edit Data BTS
- Klik tombol "Edit" pada data yang ingin diubah
- Update informasi yang diperlukan
- Klik "Simpan Perubahan"

### 5. Hapus Data BTS
- Klik tombol "Hapus"
- Konfirmasi penghapusan
- Data akan terhapus dari sistem

### 6. Export Data
- Klik tombol "Export Excel" di halaman daftar BTS
- File Excel akan otomatis terdownload

---

## 🔒 Keamanan

Aplikasi ini dilengkapi dengan:
- ✅ Authentication & Authorization
- ✅ CSRF Protection
- ✅ SQL Injection Prevention (Eloquent ORM)
- ✅ XSS Protection
- ✅ Password Hashing (Bcrypt)
- ✅ Input Validation
- ✅ Secure Session Management

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Jika Anda ingin berkontribusi:

1. Fork repository ini
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

---

## 📝 Changelog

### Version 1.0.0 (2025-12-31)
- ✅ Implementasi CRUD BTS lengkap
- ✅ Autentikasi & manajemen user
- ✅ Fitur export data ke Excel
- ✅ Validasi data terintegrasi
- ✅ Responsive UI dengan Bootstrap 5
- ✅ Activity logging

---

## 📄 Lisensi

Project ini dilisensikan under [MIT License](LICENSE).

---

## 👨‍💻 Developer

**Mukarram Luthfi Al Manfaluti**

- GitHub: [@MukarramLuthfiAlManfaluti](https://github.com/MukarramLuthfiAlManfaluti)
- Email: mluthfi@gmail.com

---

## 🙏 Acknowledgments

- [Laravel](https://laravel.com) - The PHP Framework for Web Artisans
- [Bootstrap](https://getbootstrap.com) - CSS Framework
- [Maatwebsite Excel](https://laravel-excel.com) - Excel library for Laravel
- [DOMPDF](https://github.com/dompdf/dompdf) - PDF generation library

---

## 📞 Support

Jika Anda mengalami masalah atau memiliki pertanyaan, silakan:
- Buat [Issue](https://github.com/MukarramLuthfiAlManfaluti/WebsiteDataBTS/issues) di GitHub
- Kirim email ke: mluthfi@gmail.com

---

<p align="center">Made with ❤️ by Mukarram Luthfi Al Manfaluti</p>
<p align="center">© 2025 Website Manajemen Data BTS. All rights reserved.</p>
