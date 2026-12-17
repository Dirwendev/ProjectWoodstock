<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda | Data Kayu</title>
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 24px;
            background: #f3f4f6; color: #1f2937; font-family: system-ui, sans-serif;
        }
        .hero {
            width: min(760px, 100%); padding: 64px 32px; border-radius: 16px; background: #fff;
            box-shadow: 0 8px 28px rgba(0, 0, 0, .08); text-align: center;
        }
        .hero h1 { margin: 0 0 16px; color: #1f3727; font-size: clamp(2rem, 6vw, 3.25rem); }
        .hero p { max-width: 520px; margin: 0 auto 30px; color: #59645d; line-height: 1.7; }
        .button {
            display: inline-block; margin: 4px; padding: 12px 22px; border-radius: 8px; background: #1f3727;
            color: #fff; font-weight: 600; text-decoration: none;
        }
        .button:hover { background: #2d5039; }
        .tautan { padding: 0; border: 0; background: none; color: #1f3727; font: inherit; text-decoration: underline; cursor: pointer; }
    </style>
</head>
<body>
    <main class="hero">
        <h1>Data Hasil Tebangan Kayu</h1>
        <p>Kelola data jenis kayu, diameter rata-rata, panjang, dan volume hasil tebangan dengan mudah.</p>
        @auth
            <a class="button" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="button" href="{{ route('kayu.index') }}">Lihat Data Kayu</a>
            <form method="POST" action="{{ route('logout') }}" style="margin-top: 20px">
                @csrf
                {{ auth()->user()->name }} · <button class="tautan">Keluar</button>
            </form>
        @else
            <a class="button" href="{{ route('login') }}">Masuk</a>
            <a class="button" href="{{ route('daftar') }}">Daftar</a>
        @endauth
    </main>
</body>
</html>
