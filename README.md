# Aplikasi Pengaduan Bully

Aplikasi web berbasis PHP untuk sistem pelaporan dan penanganan kasus bullying di sekolah.

## Fitur

### Admin
- Dashboard dengan statistik lengkap
- Kelola user (admin, guru, siswa, kesiswaan)
- Laporan bulanan dengan grafik dan statistik
- Monitoring semua pengaduan
- Export laporan (PDF/Excel)

### Guru
- Dashboard monitoring pengaduan
- Melihat pengaduan per kelas
- Statistik pengaduan
- Detail informasi kasus

### Siswa
- Dashboard personal
- Buat pengaduan baru
- Riwayat pengaduan dengan filter
- Chat privasi dengan kesiswaan
- Tracking status pengaduan

### Kesiswaan
- Dashboard dengan quick actions
- Kelola semua pengaduan
- Chat privasi dengan siswa
- Update status pengaduan
- Laporan dan statistik lengkap

## Instalasi

### Persyaratan
- PHP 7.4 atau lebih tinggi
- MySQL/MariaDB
- Web server (Apache/Nginx)

### Langkah-langkah

1. Clone atau download repository ini
2. Buat database baru di MySQL
3. Import file `database.sql` ke database Anda
4. Konfigurasi koneksi database di `config.php`
5. Letakkan folder ini di document root web server
6. Akses aplikasi melalui browser

### Konfigurasi Database

Edit file `config.php` sesuai dengan konfigurasi database Anda:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'username_database');
define('DB_PASS', 'password_database');
define('DB_NAME', 'nama_database');
```

## Akun Default

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | password |
| Siswa | siswa1 | password |
| Guru | guru1 | password |
| Kesiswaan | kesiswaan1 | password |

## Struktur Folder

```
aplikasi-pengaduan-bully/
├── admin/                  # Halaman admin
│   ├── dashboard.php
│   ├── laporan.php
│   └── ...
├── guru/                   # Halaman guru
│   ├── dashboard.php
│   ├── pengaduan_kelas.php
│   └── ...
├── siswa/                  # Halaman siswa
│   ├── dashboard.php
│   ├── buat_pengaduan.php
│   ├── riwayat_pengaduan.php
│   └── ...
├── kesiswaan/             # Halaman kesiswaan
│   ├── dashboard.php
│   ├── chat.php
│   └── ...
├── assets/                # File static (CSS, JS, images)
├── config.php             # Konfigurasi database
├── database.sql           # File database SQL
├── index.php              # Halaman utama
├── login.php              # Halaman login
├── logout.php             # Proses logout
└── README.md              # Dokumentasi
```

## Fitur Utama

### 1. Sistem Pengaduan
- Form pengaduan lengkap dengan kategori
- Upload bukti (jika diperlukan)
- Tracking status real-time
- History lengkap dengan tanggal

### 2. Chat Privasi
- Sistem chat antara siswa dan kesiswaan
- Real-time messaging
- Notifikasi pesan baru
- History percakapan

### 3. Laporan dan Statistik
- Grafik pengaduan per bulan
- Statistik per kategori
- Rekap per kelas
- Export laporan

### 4. Manajemen User
- Multi-level authentication
- Role-based access control
- Profil user lengkap

## Security Features

- Password hashing dengan bcrypt
- SQL injection prevention
- Session management
- Role-based access control
- Input sanitization

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Tailwind CSS
- **Charts**: Chart.js
- **Icons**: Heroicons

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Kontribusi

1. Fork repository ini
2. Buat branch baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buka Pull Request

## License

Project ini dilisensikan under MIT License - lihat file [LICENSE](LICENSE) untuk detail.

## Support

Jika Anda menemukan bug atau memiliki pertanyaan, silakan:
1. Cek issues yang sudah ada
2. Buat issue baru dengan detail yang jelas
3. Hubungi tim development

## Changelog

### v1.0.0 (2024-01-20)
- Initial release
- Fitur lengkap pengaduan bullying
- Sistem chat privasi
- Laporan dan statistik
- Multi-role authentication

---

**Note**: Aplikasi ini dikembangkan untuk tujuan edukasi dan penanganan kasus bullying di lingkungan sekolah. Penggunaan harus sesuai dengan regulasi dan etika yang berlaku.
