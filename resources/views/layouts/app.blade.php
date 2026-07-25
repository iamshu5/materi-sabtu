<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRUD Cabang')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    @auth
    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-800 text-white flex-shrink-0">
            <div class="p-4 text-lg font-bold border-b border-slate-700">CRUD Cabang</div>
            <nav class="p-4 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('dashboard') ? 'bg-slate-700' : '' }}">Dashboard</a>

                @if (auth()->user()->hasPermission('produk.view'))
                    <a href="{{ route('produk.index') }}" class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('produk.*') ? 'bg-slate-700' : '' }}">Data Produk</a>
                @endif

                @if (auth()->user()->hasPermission('cabang.manage'))
                    <a href="{{ route('cabang.index') }}" class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('cabang.*') ? 'bg-slate-700' : '' }}">Cabang</a>
                @endif

                @if (auth()->user()->hasPermission('user.manage'))
                    <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('users.*') ? 'bg-slate-700' : '' }}">User</a>
                @endif

                @if (auth()->user()->hasPermission('log.view'))
                    <a href="{{ route('logs.index') }}" class="block px-3 py-2 rounded hover:bg-slate-700 {{ request()->routeIs('logs.*') ? 'bg-slate-700' : '' }}">Activity Log</a>
                @endif
            </nav>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white border-b px-6 py-3 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Selamat Datang! <span class="font-semibold">{{ auth()->user()->name }}</span>
                    <span class="ml-2 px-2 py-0.5 bg-white-100 text-white-700 rounded text-xs">{{ auth()->user()->role->label ?? auth()->user()->role->name }}</span>
                    @if(auth()->user()->cabang)
                        <span class="ml-1 px-2 py-0.5 bg-white-100 text-white-700 rounded text-xs">{{ auth()->user()->cabang->nama }}</span>
                    @else
                        <span class="ml-1 px-2 py-0.5 bg-white-100 text-white-700 rounded text-xs">Semua Cabang</span>
                    @endif
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    {{-- @csrf --}}
                    <button class="text-sm text-red-600 hover:underline">Logout</button>
                </form>
            </header>

            <main class="flex-1 p-6">
                @if (session('success'))
                    <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-4 px-4 py-2 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    @else
        @yield('content')
    @endauth
</body>
</html>
