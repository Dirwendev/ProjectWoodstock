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

## Web service dan aplikasi Android

Aplikasi Android ada di folder `android` (lihat `android/README.md`) dan memakai web service JSON ini.
Jika database dibuat dari file SQL lama, tambahkan tabel tokennya sekali dengan:

```
php artisan migrate --path=database/migrations/2026_12_18_000007_create_personal_access_tokens_table.php
```

| Metode | Alamat | Isi permintaan |
|---|---|---|
| POST | `/api/daftar` | `name`, `email`, `password`, `password_confirmation` |
| POST | `/api/login` | `email`, `password` |
| POST | `/api/logout` | |
| GET | `/api/dashboard` | |
| GET | `/api/jenis` | |
| GET | `/api/kayu` | pilihan: `?jenis=Jati&page=2` |
| GET | `/api/kayu/{id}` | |
| POST | `/api/kayu` | `jeniskayu`, `diameter_pangkal`, `diameter_ujung`, `panjang` |
| PUT | `/api/kayu/{id}` | sama dengan POST |
| DELETE | `/api/kayu/{id}` | |

Login dan daftar menjawab `token`. Alamat lainnya wajib memakai header `Authorization: Bearer <token>`.
Token berlaku 30 hari dan dicabut saat keluar atau saat kata sandi diganti. Isian yang salah dijawab 422 dengan `errors` per kolom.

## Hosting di Vercel

Vercel membangun aplikasi dari `Dockerfile`. Database harus berada di internet, karena Vercel tidak bisa memakai MySQL di laptop.

1. Buat database online yang kompatibel dengan MySQL dan mendukung TLS (misalnya TiDB Cloud Starter), beri nama `db_kayu`,
   lalu impor file SQL-nya. Jika memakai migration, arahkan `DB_*` ke database itu dan jalankan
   `php artisan migrate --force` dari laptop, bukan dari Vercel.
2. Push project ke GitHub, buka https://vercel.com/new, lalu impor repositorinya. Pakai branch yang berisi `Dockerfile`.
3. Isi **Settings > Environment Variables**, lalu deploy ulang:

   | Nama | Isi |
   |---|---|
   | `APP_KEY` | hasil `php artisan key:generate --show` |
   | `APP_URL` | alamat Vercel, misalnya `https://nama-project.vercel.app` |
   | `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | dari penyedia database |

   Pengaturan lain sudah ada di `Dockerfile`. Jangan menulis `APP_KEY` atau kata sandi database di GitHub.
4. Periksa `https://nama-project.vercel.app/up` (harus tampil normal), lalu coba daftar dan masuk.
5. Di aplikasi Android, tekan **Server** di layar masuk dan isi `nama-project.vercel.app`.

Di Vercel, email dikirim langsung tanpa `queue:work`. Selama `MAIL_*` belum diisi, tautan lupa kata sandi hanya muncul di log Vercel.
Pendaftaran terbuka dan setiap akun bisa mengubah atau menghapus semua data, jadi pakai data contoh saja.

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
