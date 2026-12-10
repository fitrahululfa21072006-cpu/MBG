# Sistem Informasi Makan Bergizi Gratis (MBG)

## Menjalankan proyek di Windows (XAMPP)

1. Ekstrak folder proyek ke `C:\xampp\htdocs\MBG`.
2. Salin `.env.example` menjadi `.env`.
3. Pastikan Apache dan MySQL aktif di XAMPP.
4. Buat database bernama `mbg` melalui phpMyAdmin.
5. Buka terminal pada folder proyek, lalu jalankan satu per satu:

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan optimize:clear
php artisan serve
```

6. Buka `http://127.0.0.1:8000`.

Sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` dengan pengaturan MySQL lokal.

## Modul
- Dashboard
- Data Sekolah
- Data Penerima
- Menu Makanan
- Jadwal Distribusi
- Penyaluran
- Laporan
- Pusat Manajemen MBG
- Login dan Logout

Catatan: folder `vendor` disertakan pada arsip jika tersedia. Jangan menghapus file migration karena dibutuhkan untuk membuat struktur database.
