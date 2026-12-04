<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Master Ruangan') - SIRUKA</title>
    <style>
        body{font-family:Arial,sans-serif;margin:0;background:#f4f6f8;color:#18212b}header,main{max-width:1100px;margin:auto;padding:20px}header{background:#123d63;color:#fff;max-width:none}header nav,header nav a{color:#fff}header nav{display:flex;gap:18px;flex-wrap:wrap;margin-top:12px}main{background:#fff;margin-top:24px;border-radius:8px}a{color:#075ca8}table{width:100%;border-collapse:collapse;margin:16px 0}th,td{text-align:left;padding:10px;border-bottom:1px solid #dfe4e8;vertical-align:top}label{display:block;margin:12px 0 5px}input,textarea,select{box-sizing:border-box;max-width:100%;padding:8px;border:1px solid #aeb8c2;border-radius:4px}input[type=text],input[type=number],input[type=file],textarea,select{width:100%}button,.button{display:inline-block;border:0;border-radius:4px;background:#075ca8;color:#fff;padding:9px 13px;text-decoration:none;cursor:pointer}button.danger{background:#a22828}.notice{padding:10px;background:#e4f4e9;color:#165329}.errors{padding:10px;background:#fff0f0;color:#8a1f1f}.actions{display:flex;gap:8px;align-items:center}.inline{display:inline}.facility-row{display:grid;grid-template-columns:2fr 1fr 2fr;gap:10px;align-items:center;border-bottom:1px solid #eee;padding:8px 0}img.room-photo{max-width:480px;width:100%;height:auto}.muted{color:#606b75}
    </style>
</head>
<body>
<header>
    <strong>SIRUKA · Administrasi</strong>
    <nav>
        <a href="{{ route('admin.rooms.index') }}">Ruangan</a>
        <a href="{{ route('admin.facilities.index') }}">Fasilitas</a>
        @if(Route::has('admin.schedules.index'))
            <a href="{{ route('admin.schedules.index') }}">Jadwal rutin</a>
        @endif
    </nav>
</header>
<main>
    @if (session('status'))
        <p class="notice">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
        <div class="errors">
            <strong>Periksa kembali data berikut:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
