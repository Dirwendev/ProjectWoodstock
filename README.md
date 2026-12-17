# Data Hasil Tebangan Kayu

Aplikasi CRUD data kayu berbasis Laravel 12 dan MySQL/MariaDB: login, dashboard per jenis kayu,
dropdown jenis kayu yang bisa dicari, serta hitung volume otomatis.

## Kebutuhan

- PHP 8.2 atau lebih baru (ekstensi `pdo_mysql`, `mbstring`, `openssl`)
- MySQL atau MariaDB, misalnya dari XAMPP
- Composer, hanya jika folder `vendor` belum ada

## Cara menjalankan

1. Nyalakan MySQL, lalu buat database bernama `db_kayu` di phpMyAdmin.
2. Impor file `db_kayu.sql` ke database itu. Tanpa file tersebut, tabel dan data contoh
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
4. Buka http://127.0.0.1:8000 dan pilih **Daftar** untuk membuat akun.

## Tes otomatis

```
php artisan test
```

Tes memakai SQLite di memori (ekstensi `pdo_sqlite`), jadi data asli tidak berubah.

## Catatan

- 500 baris dari `KayuSeeder` adalah data contoh acak, bukan hasil pengukuran.
- Rumus: volume (m³) = π / 4 × (diameter rata-rata cm / 100)² × panjang (m).
