# Perhutani Kayu (Android)

Aplikasi Android (Java) untuk data hasil tebangan kayu. Semua data berasal dari web service Laravel
ProjectWoodstock (folder induk, `routes/api.php`); aplikasi tidak menyimpan data kayu di HP.

Fitur: daftar dan masuk akun, dashboard per jenis kayu, daftar data dengan saringan jenis, serta tambah, edit, dan hapus.

## Menjalankan

1. Nyalakan MySQL di XAMPP, lalu di folder Laravel jalankan (tabel token hanya perlu dibuat sekali):

   ```
   php artisan migrate --path=database/migrations/2026_12_18_000007_create_personal_access_tokens_table.php
   php artisan serve
   ```
2. Di Android Studio pilih **File > Open**, buka folder `android` ini, tunggu Gradle Sync, lalu tekan **Run**.

Versi alat: Android Studio Dolphin (2021.3), Gradle 7.4, plugin Android 7.3.1, JDK 11 bawaan Android Studio.

## Alamat server

- **Emulator**: sudah terisi `10.0.2.2:8000`, yaitu laptop yang menjalankan emulator.
- **HP**: jalankan server dengan `php artisan serve --host=0.0.0.0`, sambungkan HP ke Wi-Fi yang sama, lalu isi alamat
  IP laptop (lihat `ipconfig`, baris IPv4) lewat tombol **Server** di layar masuk. Izinkan PHP bila Windows Firewall bertanya.

- **Hosting Vercel**: isi `nama-project.vercel.app`; aplikasi otomatis memakai https.

Untuk alamat lokal koneksi memakai http tanpa enkripsi, jadi hanya untuk jaringan sendiri. Untuk hosting lain, tulis lengkap dengan `https://`.

## Susunan kode

| Paket | Isi |
|---|---|
| `core` | Model, format angka, rumus volume, alamat server (tanpa Android, ada unit test) |
| `data` | `Api` (HTTP) dan `Repo` (pintu semua permintaan) |
| `ui` | Layar |

Unit test: `gradlew testDebugUnitTest`
