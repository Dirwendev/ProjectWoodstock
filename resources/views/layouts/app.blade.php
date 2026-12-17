<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Data Kayu')</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; }
        .container { max-width: 900px; margin: 40px auto; background: #fff;
                     padding: 24px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .btn { padding: 6px 12px; border-radius: 6px; text-decoration: none;
               color: #fff; font-size: 14px; border: 0; cursor: pointer; }
        .btn-primary { background: #7c3003; }
        .btn-edit    { background: #f59e0b; }
        .btn-danger  { background: #dc2626; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #1f3727; color: #fff; text-align: left; padding: 10px; }
        table.data td { padding: 10px; border-bottom: 1px solid #e5e7eb; }
        table.data tr:nth-child(even) { background: #f9fafb; }
        table.data tr:hover { background: #eff6ff; }
        .error { color: #dc2626; font-size: 13px; }
        .bar { display: flex; flex-wrap: wrap; gap: 8px 16px; align-items: center; padding: 10px 16px; background: #fff; border-bottom: 1px solid #e5e7eb; }
        .bar a { margin-right: auto; color: #1f3727; font-weight: 600; text-decoration: none; }
        .bar button { padding: 6px 12px; border: 1px solid #1f3727; border-radius: 6px; background: #fff; color: #1f3727; font: inherit; font-size: 14px; cursor: pointer; }
        .akun { box-sizing: border-box; width: min(400px, calc(100% - 32px)); margin: 40px auto; padding: 28px; background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        .akun h1 { margin: 0 0 18px; color: #1f3727; font-size: 1.6rem; }
        .akun label { display: block; margin-bottom: 14px; font-size: 14px; font-weight: 600; }
        .akun input { display: block; box-sizing: border-box; width: 100%; margin-top: 4px; padding: 10px; border: 1px solid #9ca3af; border-radius: 6px; font: inherit; font-size: 16px; font-weight: 400; }
        .akun .btn { width: 100%; padding: 11px; font-size: 16px; }
        .akun p:last-child { margin: 16px 0 0; text-align: center; }
        .akun a { color: #1f3727; }
        .akun .pesan { padding: 10px; border-radius: 6px; background: #e3efd9; color: #1f3727; }
    </style>
</head>
<body>
    <header class="bar">
        <a href="@yield('kembali', route('home'))">← Kembali</a>
        @auth
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button>Keluar</button>
            </form>
        @endauth
    </header>
    @yield('content')
    <script>
        // Halaman yang dihidupkan lagi lewat tombol back dimuat ulang agar status login diperiksa.
        // Isinya disembunyikan saat ditinggalkan, jadi data lama tidak sempat terlihat.
        addEventListener('pagehide', () => { document.documentElement.style.visibility = 'hidden'; });
        addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
    </script>
</body>
</html>
