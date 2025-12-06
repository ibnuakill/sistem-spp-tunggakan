# 💳 Sistem Pembayaran SPP - TADIKA MESRA

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

Sistem Pembayaran SPP Online yang modern, efisien, dan transparan untuk TADIKA MESRA. Aplikasi web ini dirancang untuk memudahkan pengelolaan pembayaran SPP (Sumbangan Pembinaan Pendidikan) dengan fitur-fitur lengkap dan antarmuka yang user-friendly.

## 📋 Deskripsi

Sistem Pembayaran SPP adalah solusi digital untuk manajemen pembayaran SPP sekolah yang menggantikan sistem manual. Aplikasi ini menyediakan dashboard admin yang komprehensif dengan visualisasi data, tracking pembayaran real-time, dan laporan yang akurat.

## ✨ Fitur Utama

### 🎯 Dashboard Admin
- **Statistik Real-time**: Monitoring total siswa, penerimaan semester, dan pembayaran harian
- **Visualisasi Data**: Grafik penerimaan 6 bulan terakhir menggunakan Chart.js
- **Status Pembayaran**: Pie chart untuk melihat perbandingan siswa lunas vs belum bayar
- **Alert Tunggakan**: Notifikasi siswa dengan tunggakan akumulatif (2+ bulan)

### 👥 Manajemen Data Siswa
- Tambah, edit, dan hapus data siswa
- Informasi lengkap: NIS, nama, kelas, tahun ajaran, alamat, nomor telepon
- Pencarian dan filter siswa berdasarkan kelas dan tahun ajaran
- Upload foto siswa

### 💰 Manajemen Pembayaran
- **Input Transaksi**: Form pembayaran dengan validasi
- **History Pembayaran**: Riwayat lengkap semua transaksi
- **Cetak Kwitansi**: Generate kwitansi pembayaran otomatis
- **Export Data**: Export laporan ke format CSV/Excel
- **Edit/Hapus Transaksi**: Koreksi data pembayaran dengan validasi

### 📊 Laporan & Monitoring
- **Detail Tunggakan**: Daftar siswa dengan tunggakan per bulan
- **Rekap Pembayaran**: Laporan pembayaran per periode
- **Filter Tahun Ajaran**: Filter data berdasarkan tahun ajaran akademik
- **Status Pembayaran**: Tracking status lunas/belum bayar per bulan

### 🎨 Fitur Tambahan
- **Gallery Upload**: Upload dan kelola dokumentasi kegiatan sekolah
- **Responsive Design**: Tampilan optimal di desktop, tablet, dan mobile
- **Landing Page**: Homepage informatif dengan informasi sekolah
- **Modal Kontak**: Form kontak email dan WhatsApp Business integration

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: 
  - HTML5, CSS3, JavaScript
  - Bootstrap 5.x
  - Font Awesome 6.5.1
  - Chart.js (untuk visualisasi data)
- **Server**: Apache (XAMPP/LAMP/WAMP)

## 📦 Instalasi

### Prasyarat
- XAMPP/LAMP/WAMP dengan PHP 7.4+ dan MySQL
- Web browser modern (Chrome, Firefox, Edge, Safari)

### Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/ibnuakill/sistem-spp-tunggakan.git
   cd sistem-spp-tunggakan
   ```

2. **Setup Database**
   - Buka phpMyAdmin (http://localhost/phpmyadmin)
   - Buat database baru dengan nama `sistem_spp_ta`
   - Import file database (jika tersedia) atau buat tabel sesuai struktur berikut:

   **Tabel yang diperlukan:**
   - `tabel_siswa` - Data siswa
   - `tabel_pembayaran` - Transaksi pembayaran
   - `tabel_biaya` - Master data biaya SPP
   - `tabel_admin` - Data administrator
   - `tabel_gallery` - Galeri foto

3. **Konfigurasi Koneksi Database**
   - Edit file `includes/koneksi.php`
   - Sesuaikan kredensial database:
   ```php
   $host = "localhost";
   $username = "root";
   $password = "";
   $database = "sistem_spp_ta";
   ```

4. **Copy ke Direktori Web Server**
   - Copy folder project ke `htdocs` (XAMPP) atau `www` (WAMP)
   ```bash
   cp -r sistem-spp-tunggakan /xampp/htdocs/
   ```

5. **Akses Aplikasi**
   - Buka browser dan akses: `http://localhost/sistem-spp-tunggakan`
   - Login admin: `http://localhost/sistem-spp-tunggakan/login_admin.php`

## 🔐 Login Admin

Default credentials (sesuaikan dengan data di database):
- **Username**: admin
- **Password**: admin123

> ⚠️ **Penting**: Segera ubah password default setelah login pertama kali!

## 📱 Struktur Folder

```
sistem-spp-tunggakan/
├── admin/                      # Panel administrator
│   ├── index.php              # Dashboard admin
│   ├── data_siswa.php         # Kelola data siswa
│   ├── status_pembayaran.php  # History pembayaran
│   ├── detail_tunggakan.php   # Detail tunggakan
│   ├── transaksi.php          # Input pembayaran
│   ├── data_biaya.php         # Kelola biaya SPP
│   ├── gallery_upload.php     # Upload galeri
│   └── ...
├── assets/                     # Asset statis
│   ├── css/                   # Stylesheet
│   ├── js/                    # JavaScript
│   └── img/                   # Gambar
├── includes/                   # File include
│   ├── koneksi.php            # Koneksi database
│   └── proteksi.php           # Session protection
├── index.php                   # Landing page
├── login_admin.php            # Halaman login
├── gallery.php                # Galeri publik
└── README.md                  # Dokumentasi
```

## 🎨 Screenshot

### Dashboard Admin
Dashboard menampilkan statistik lengkap dengan card metrics dan grafik interaktif menggunakan Chart.js.

### Form Pembayaran
Interface input pembayaran yang user-friendly dengan validasi real-time.

### Detail Tunggakan
Tabel detail tunggakan per siswa dengan informasi lengkap status pembayaran per bulan.

## 🚀 Penggunaan

### Untuk Administrator

1. **Login ke Panel Admin**
   - Akses `/login_admin.php`
   - Masukkan username dan password

2. **Kelola Data Siswa**
   - Tambah siswa baru melalui menu "Kelola Data Siswa"
   - Edit atau hapus data siswa yang sudah ada
   - Upload foto siswa

3. **Input Pembayaran**
   - Pilih menu "Input Transaksi Pembayaran"
   - Pilih siswa dan masukkan detail pembayaran
   - Sistem akan generate kwitansi otomatis

4. **Monitor Tunggakan**
   - Cek "Detail Tunggakan" untuk melihat siswa yang belum bayar
   - Export data untuk follow-up

5. **Generate Laporan**
   - Akses menu "History Pembayaran"
   - Filter berdasarkan periode atau tahun ajaran
   - Export ke CSV untuk analisis lebih lanjut

## 🔧 Konfigurasi

### WhatsApp Business Integration
Edit file `index.php` pada bagian JavaScript:
```javascript
const whatsappNumber = '6281234567890'; // Ganti dengan nomor WA sekolah
```

### Email Kontak
Edit file `index.php`:
```javascript
const emailTujuan = 'admin@sekolah.com'; // Ganti dengan email sekolah
```

### Tahun Ajaran
Sistem otomatis mendeteksi tahun ajaran berdasarkan bulan:
- Juli - Desember: Semester Ganjil
- Januari - Juni: Semester Genap

## 📊 Database Schema

### Tabel Siswa
```sql
CREATE TABLE tabel_siswa (
    nis VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100),
    kelas VARCHAR(20),
    tahun_ajaran VARCHAR(20),
    alamat TEXT,
    no_telp VARCHAR(20),
    foto VARCHAR(255)
);
```

### Tabel Pembayaran
```sql
CREATE TABLE tabel_pembayaran (
    id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20),
    tanggal_bayar DATETIME,
    jumlah_bayar DECIMAL(10,2),
    bulan_bayar VARCHAR(20),
    tahun_bayar VARCHAR(4),
    keterangan TEXT,
    FOREIGN KEY (nis) REFERENCES tabel_siswa(nis)
);
```

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan fork repository ini dan submit pull request untuk perbaikan atau penambahan fitur.

### Cara Berkontribusi
1. Fork repository
2. Buat branch fitur (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📝 Lisensi

Project ini dibuat untuk keperluan pendidikan dan dapat digunakan secara bebas.

## 👨‍💻 Developer

**Ibnu Akil**
- GitHub: [@ibnuakill](https://github.com/ibnuakill)

## 📞 Kontak & Support

Untuk pertanyaan, bug report, atau request fitur:
- **GitHub Issues**: [Create Issue](https://github.com/ibnuakill/sistem-spp-tunggakan/issues)
- **Email**: admin@sekolah.com
- **WhatsApp**: +62 812-3456-7890

## 🙏 Acknowledgments

- Bootstrap Team untuk framework CSS yang luar biasa
- Font Awesome untuk icon set yang lengkap
- Chart.js untuk library visualisasi data
- Komunitas PHP Indonesia

---

**⭐ Jika project ini membantu, jangan lupa berikan star!**

Dibuat dengan ❤️ untuk pendidikan Indonesia
