<?php

return [
    // Isi "*" hanya jika semua permintaan masuk lewat proxy hosting (misalnya Vercel).
    // Di komputer sendiri biarkan kosong, supaya alamat IP tidak bisa dipalsukan untuk melewati batas login.
    'proxies' => env('TRUSTED_PROXIES'),
];
