<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — SIRUKA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <aside class="w-full lg:w-64 bg-slate-900 text-slate-200 flex-shrink-0">
            <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 font-bold text-white">
                    <span class="w-8 h-8 rounded-lg bg-indigo-500 flex items-center justify-center text-sm">SR</span>
                    <span>SIRUKA Admin</span>
                </a>
            </div>

            <div class="p-4 space-y-1 text-sm">
                <p class="px-3 pt-2 pb-1 text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Manajemen
                </p>
                <a href="{{ route('admin.users.index') }}"
                   class="block px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white font-medium' : 'text-slate-300 hover:bg-slate-800' }}">
                    Manajemen Pengguna
                </a>
                <a href="{{ route('landing') }}"
                   class="block px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-800">
                    Halaman Depan
                </a>

                <div class="pt-4 mt-4 border-t border-slate-800">
                    <div class="px-3 py-2 text-xs text-slate-400">
                        <div class="font-medium text-slate-200">{{ auth()->user()->name }}</div>
                        <div>{{ auth()->user()->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2 px-3">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-200 hover:text-white transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
                <h1 class="text-lg font-semibold text-slate-900">@yield('header', 'Dashboard Admin')</h1>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                    Role: Admin
                </span>
            </header>

            <main class="flex-1 p-6">
                @if (session('status'))
                    <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>