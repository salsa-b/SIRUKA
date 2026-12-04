<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — SIRUKA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">
    {{-- Sidebar Admin --}}
    <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col justify-between shrink-0 min-h-screen">
        <div>
            <div class="h-16 px-5 flex items-center gap-3 border-b border-slate-800">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-600 text-white font-bold text-sm">
                    SR
                </span>
                <span class="font-bold text-white tracking-tight">SIRUKA Admin</span>
            </div>

            <nav class="p-4 space-y-1 text-sm">
                <p class="px-3 pt-1 pb-1.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Utama</p>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Dashboard
                </a>

                <p class="px-3 pt-4 pb-1.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Transaksi & Laporan</p>
                <a href="{{ route('admin.bookings.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.bookings.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Persetujuan Peminjaman
                </a>
                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Laporan Peminjaman
                </a>

                <p class="px-3 pt-4 pb-1.5 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">Master Data</p>
                <a href="{{ route('admin.rooms.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.rooms.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Data Ruangan
                </a>
                <a href="{{ route('admin.facilities.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.facilities.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Fasilitas Ruangan
                </a>
                <a href="{{ route('admin.schedules.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.schedules.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Jadwal Rutin
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    Manajemen Pengguna
                </a>

                <div class="pt-4 mt-4 border-t border-slate-800">
                    <a href="{{ route('landing') }}"
                       class="flex items-center px-3 py-2.5 rounded-lg font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        Halaman Depan
                    </a>
                </div>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800 space-y-3">
            <div>
                <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full py-2 px-3 text-left text-xs font-medium text-slate-300 bg-slate-800/80 hover:bg-slate-800 hover:text-white rounded-lg transition">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
            <h2 class="font-semibold text-slate-800">@yield('title', 'Panel Admin')</h2>
            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                Role: Admin
            </span>
        </header>

        <main class="flex-1 p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>