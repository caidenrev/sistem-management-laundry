# Cara Menjalankan Aplikasi di Local

## 1. Persiapan Database
1.  Pastikan XAMPP (Apache & MySQL) sudah menyala.
2.  Buka **phpMyAdmin** (biasanya `http://localhost/phpmyadmin`).
3.  Buat database baru dengan nama: `laundry_berkah`.
4.  Import file `laundry_berkah.sql` ke dalam database tersebut.
    *   *Catatan: Jika kamu baru saja mendapatkan update SQL dari saya, pastikan pakai file SQL yang terbaru/sudah diupdate.*

## 2. Konfigurasi Koneksi
Cek file `config/database.php`. Pastikan settingannya sesuai dengan XAMPP kamu (biasanya default sudah benar):
```php
define('DB_HOST', '127.0.0.1');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Kosongkan jika default XAMPP
define('DB_NAME', 'laundry_berkah');
```

## 3. Menjalankan Server
Buka terminal di folder proyek `laundry-berkah`, lalu jalankan perintah ini:

```bash
php -S localhost:8000 -t public
```

## 4. Akses Aplikasi
Buka browser dan kunjungi:
*   **Halaman Utama (Customer)**: [http://localhost:8000](http://localhost:8000)
*   **Halaman Login (Admin)**: [http://localhost:8000/login.php](http://localhost:8000/login.php)

**Akun Login Admin:**
*   Email: `admin@laundryberkah.com`
*   Password: `admin123`
