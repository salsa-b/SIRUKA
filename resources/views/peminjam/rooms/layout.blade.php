<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog Ruangan') - SIRUKA</title>
    <style>
        body{font-family:Arial,sans-serif;margin:0;background:#f4f6f8;color:#18212b}header{background:#123d63;color:#fff;padding:20px max(calc((100% - 1100px)/2),20px)}header a{color:#fff}main{max-width:1100px;margin:24px auto;padding:24px;background:#fff;border-radius:8px}a{color:#075ca8}input,select{padding:9px;border:1px solid #aeb8c2;border-radius:4px}button,.button{display:inline-block;border:0;border-radius:4px;background:#075ca8;color:#fff;padding:9px 13px;text-decoration:none;cursor:pointer}.filters,.actions{display:flex;gap:12px;align-items:end;flex-wrap:wrap}.filters label{display:grid;gap:5px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px}.card{border:1px solid #dfe4e8;border-radius:8px;padding:16px}.card img,.room-photo{width:100%;height:auto;max-height:380px;object-fit:cover}.muted{color:#606b75}.availability{display:flex;flex-wrap:wrap;gap:6px}.slot{background:#e4f4e9;color:#165329;border-radius:4px;padding:4px 7px;font-size:.9em}table{width:100%;border-collapse:collapse;margin:16px 0}th,td{text-align:left;padding:10px;border-bottom:1px solid #dfe4e8;vertical-align:top}
    </style>
</head>
<body>
<header><strong>SIRUKA · Katalog Ruangan</strong><p><a href="{{ route('peminjam.rooms.index') }}">Lihat semua ruangan</a></p></header>
<main>
    @yield('content')
</main>
</body>
</html>
