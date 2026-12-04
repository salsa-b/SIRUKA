<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIRUKA — Sistem Informasi Peminjaman Ruangan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 font-bold text-lg text-slate-900">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-600 text-white text-sm font-extrabold">
                    SR
                </span>
                <span>SIRUKA</span>
            </a>

            <nav class="flex items-center gap-3 sm:gap-5 text-sm font-medium">
                <a href="{{ route('landing') }}#fitur" class="text-slate-600 hover:text-indigo-600 hidden sm:inline">Fitur</a>
                <a href="{{ route('landing') }}#ruangan" class="text-slate-600 hover:text-indigo-600 hidden sm:inline">Ruangan</a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.users.index') }}" class="px-3.5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition">
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ route('peminjam.profile.edit') }}" class="px-3.5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition">
                            Profil Saya
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-700 hover:text-indigo-600 px-2.5 py-1.5">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition">
                        Daftar
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @if (session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <span>SIRUKA — Sistem Informasi Peminjaman Ruangan</span>
            <span>Multi-Role Access • Laravel & OpenStack Cloud</span>
        </div>
    </footer>
</body>
</html>