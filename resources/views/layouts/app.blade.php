<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PADU — Satu Lemari, Banyak Gaya')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-stone-200 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="bg-stone-900 text-white font-bold px-2.5 py-1 rounded-lg tracking-wider text-sm">PADU</span>
                <span class="hidden sm:inline text-xs text-stone-500 font-medium">Satu Lemari, Banyak Gaya</span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5 text-sm font-medium">
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-stone-700 hover:text-stone-900 {{ request()->routeIs('admin.dashboard') ? 'font-bold text-stone-900' : '' }}">Admin Panel</a>
                        <a href="{{ route('admin.categories.index') }}" class="text-stone-700 hover:text-stone-900 {{ request()->routeIs('admin.categories.*') ? 'font-bold text-stone-900' : '' }}">Kategori</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="text-stone-700 hover:text-stone-900 {{ request()->routeIs('user.dashboard') ? 'font-bold text-stone-900' : '' }}">Dashboard</a>
                        <a href="{{ route('wardrobe.index') }}" class="text-stone-700 hover:text-stone-900 {{ request()->routeIs('wardrobe.*') ? 'font-bold text-stone-900' : '' }}">Lemari</a>
                        <a href="{{ route('body-profile.edit') }}" class="text-stone-700 hover:text-stone-900 {{ request()->routeIs('body-profile.*') ? 'font-bold text-stone-900' : '' }}">Profil Tubuh</a>
                        <a href="{{ route('stylist.index') }}" class="text-stone-700 hover:text-stone-900 {{ request()->routeIs('stylist.index') ? 'font-bold text-stone-900' : '' }}">AI Stylist</a>
                        <a href="{{ route('stylist.history') }}" class="text-stone-700 hover:text-stone-900 {{ request()->routeIs('stylist.history') ? 'font-bold text-stone-900' : '' }}">Riwayat</a>
                    @endif

                    <div class="flex items-center gap-3 pl-3 border-l border-stone-200">
                        <span class="text-xs text-stone-500 hidden md:inline">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-700 text-xs font-semibold px-3 py-1.5 rounded-lg border border-red-200 hover:bg-red-50 transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-stone-600 hover:text-stone-900">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-stone-900 text-white px-4 py-2 rounded-lg hover:bg-stone-800 transition">
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash Notification -->
    @if(session('success'))
        <div class="max-w-6xl mx-auto px-4 sm:px-6 mt-4 w-full">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm flex justify-between items-center">
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl mx-auto px-4 sm:px-6 py-8 w-full">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-stone-200 py-6 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row justify-between items-center gap-2 text-xs text-stone-500">
            <p class="font-semibold text-stone-700">PADU — Smart Wardrobe & AI Outfit Recommendation System</p>
            <p>Tugas Besar Pemrograman Web &bull; {{ date('Y') }}</p>
        </div>
    </footer>

</body>
</html>
