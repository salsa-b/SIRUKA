<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Peminjam') — SIRUKA</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-8">
                    <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-600 text-white font-bold text-sm">
                            SR
                        </span>
                        <span class="font-bold text-slate-900 tracking-tight">SIRUKA</span>
                    </a>

                    <nav class="hidden md:flex items-center space-x-1 text-sm font-medium">
                        <a href="{{ route('peminjam.dashboard') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('peminjam.dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('peminjam.rooms.index') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('peminjam.rooms.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Daftar Ruangan
                        </a>
                        <a href="{{ route('peminjam.bookings.index') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('peminjam.bookings.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Peminjaman Saya
                        </a>
                        <a href="{{ route('peminjam.profile.edit') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('peminjam.profile.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Profil Saya
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline text-sm text-slate-600 font-medium">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="px-3.5 py-1.5 text-sm font-medium text-slate-700 bg-white border border-slate-300 rounded-lg hover:bg-slate-100 transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            {{-- Navigasi Mobile --}}
            <nav class="flex md:hidden items-center gap-2 pb-3 overflow-x-auto text-xs font-medium">
                <a href="{{ route('peminjam.dashboard') }}"
                   class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('peminjam.dashboard') ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                    Dashboard
                </a>
                <a href="{{ route('peminjam.rooms.index') }}"
                   class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('peminjam.rooms.*') ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                    Daftar Ruangan
                </a>
                <a href="{{ route('peminjam.bookings.index') }}"
                   class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('peminjam.bookings.*') ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                    Peminjaman Saya
                </a>
                <a href="{{ route('peminjam.profile.edit') }}"
                   class="px-3 py-1.5 rounded-lg whitespace-nowrap {{ request()->routeIs('peminjam.profile.*') ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                    Profil Saya
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>
</body>
</html>