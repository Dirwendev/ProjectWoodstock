# Data Hasil Tebangan Kayu

Aplikasi CRUD data kayu berbasis Laravel 12 dan MySQL/MariaDB: login, dashboard per jenis kayu,
dropdown jenis kayu yang bisa dicari, serta hitung volume otomatis.

## Kebutuhan

- PHP 8.2 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`, `openssl`)
- MySQL atau MariaDB, misalnya dari XAMPP
- Composer, hanya jika folder `vendor` belum ada

## Cara menjalankan

1. Nyalakan MySQL, lalu buat database bernama `db_kayu` di phpMyAdmin.
2. Impor file `db_kayu.sql` (di dalam ZIP, di luar folder `perhutani`) ke database itu. Tanpa file tersebut, tabel dan data contoh
   dapat dibuat dengan `php artisan migrate --seed` setelah langkah 3.
3. Buka terminal di folder project, lalu jalankan:

   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan serve
   ```

   `composer install` boleh dilewati jika folder `vendor` sudah ada.
   Jika MySQL memakai kata sandi, isi `DB_PASSWORD` di file `.env`.
4. Buka terminal kedua di folder yang sama untuk antrean email (dipakai fitur lupa kata sandi):

   ```
   php artisan queue:work
   ```
5. Buka http://127.0.0.1:8000 dan pilih **Daftar** untuk membuat akun.

## Lupa kata sandi

Bawaannya `MAIL_MAILER=log`: email tidak dikirim, tautannya ditulis di `storage/logs/laravel.log`.
Untuk email sungguhan, isi `MAIL_MAILER=smtp` dan pengaturan `MAIL_*` lain di `.env`, lalu jalankan ulang
`queue:work`. Email yang gagal tercatat di tabel `failed_jobs` dan dapat diulang dengan `php artisan queue:retry all`.

## Tes otomatis

```
php artisan test
```

Tes memakai SQLite di memori (ekstensi `pdo_sqlite`), jadi data asli tidak berubah.

## Catatan

- Sesi, cache, dan antrean disimpan di database. Dashboard memakai cache: perubahan lewat aplikasi langsung
  tampil, sedangkan perubahan langsung di phpMyAdmin bisa terlambat sampai 5 menit
  (atau jalankan `php artisan cache:clear`).
- 500 baris dari `KayuSeeder` adalah data contoh acak, bukan hasil pengukuran.
- Rumus: volume (m³) = π / 4 × (diameter rata-rata cm / 100)² × panjang (m).
