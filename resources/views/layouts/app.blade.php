<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
   <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        
        {{-- Mixed Content hatalarını önleyen o sihirli satır --}}
        @if(!App::environment('local'))
            <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
        @endif

        <title>{{ config('app.name', 'Aslan Oba İlaç Dünyası') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgdmlld0JveD0iMCAwIDgwIDgwIj48ZyBmaWxsPSJub25lIj48cGF0aCBmaWxsPSIjMDU5NjY5IiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00MCAyMnY0NGwyNi04VjMzLjg2N0w0Ny44NjQgMzh6IiBjbGlwLXJ1bGU9ImV2ZW5vZGQiLz48cGF0aCBmaWxsPSIjMDQ3ODU3IiBkPSJtNjYgMThsLTI2IDRsNy44NjQgMTZMNzIgMzIuNXoiLz48cGF0aCBmaWxsPSIjMGFhNDc1IiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik00MCAyMnY0NGwtMjYtOFYzMy44NjdMMzIuMTM2IDM4eiIgY2xpcC1ydWxlPSJldmVub2RkIi8+PHBhdGggZmlsbD0iIzA1OTY2OSIgZD0ibTE0IDE4bDI2IDRsLTcuODY0IDE2TDggMzIuNXoiLz48cGF0aCBmaWxsPSIjYTdmM2QwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Im0xNCAxOGwyNiA0bDI2LTRsLTI2LTR6IiBjbGlwLXJ1bGU9ImV2ZW5vZGQiLz48L2c+PC9zdmc+">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50">
    <div class="min-h-screen flex flex-col md:flex-row">
        
        <aside class="hidden md:flex flex-col w-64 bg-white border-r border-slate-200 fixed h-full z-40">
            <div class="p-6 text-2xl font-bold text-emerald-600 flex items-center gap-2">
                <span class="p-2 bg-emerald-100 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 80 80"><g fill="none"><path fill="#059669" fill-rule="evenodd" d="M40 22v44l26-8V33.867L47.864 38z" clip-rule="evenodd"/><path fill="#047857" d="m66 18l-26 4l7.864 16L72 32.5z"/><path fill="#0aa475" fill-rule="evenodd" d="M40 22v44l-26-8V33.867L32.136 38z" clip-rule="evenodd"/><path fill="#059669" d="m14 18l26 4l-7.864 16L8 32.5z"/><path fill="#a7f3d0" fill-rule="evenodd" d="m14 18l26 4l26-4l-26-4z" clip-rule="evenodd"/></g></svg>
                </span> Aslan Oba Veteriner Kliniği
            </div>
            <nav class="flex-1 px-4 space-y-2 mt-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">Panel</a>
                <a href="{{ route('medicines.index') }}" class="flex items-center gap-3 p-3 rounded-xl {{ request()->routeIs('medicines.index') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">Stok & Satış</a>
                <a href="{{ route('medicines.create') }}" class="flex items-center gap-3 p-3 rounded-xl {{ request()->routeIs('medicines.create') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">Yeni İlaç Ekle  +</a>
                
                <a href="{{ route('users.index') }}" class="flex items-center gap-3 p-3 rounded-xl {{ request()->routeIs('users.index') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">Kullanıcılar</a>
            </nav>
            <div class="p-4 border-t border-slate-100 space-y-4">
                <div class="flex items-center gap-3 p-2">
                    <div class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center text-white font-bold">{{ substr(Auth::user()->name, 0, 1) }}</div>
                    <div class="text-sm">
                        <p class="font-bold text-slate-800 leading-tight">{{ Auth::user()->name }}</p>
                        <form method="POST" action="{{ route('logout') }}" 
                            onsubmit="return confirm('Oturumu kapatmak istediğinize emin misiniz?')">
                            @csrf
                            <button type="submit" class="text-rose-500 text-xs font-bold hover:underline">
                                Güvenli Çıkış
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 px-6 py-3 flex justify-between items-center z-50">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-slate-500' }}">
                <span class="text-xs mt-1">Panel</span>
            </a>
             <a href="{{ route('medicines.index') }}" class="flex flex-col items-center {{ request()->routeIs('medicines.*') ? 'text-emerald-600' : 'text-slate-500' }}">
                <span class="text-xs mt-1">Stok & Satış</span>
            </a>
            <div class="-mt-12">
                <a href="{{ route('medicines.create') }}" class="w-14 h-14 bg-emerald-500 rounded-full shadow-lg shadow-emerald-200 flex items-center justify-center text-white text-3xl font-light">+</a>
            </div>
             <a href="{{ route('users.index') }}" class="flex flex-col items-center {{ request()->routeIs('users.index') ? 'text-emerald-600' : 'text-slate-500' }}">
                <span class="text-xs mt-1">Kullanıcılar</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Oturumu kapatmak istediğinize emin misiniz?')" class="flex flex-col items-center">
                @csrf
                <button type="submit" class="text-slate-500 flex flex-col items-center">
                    <span class="text-xs mt-1">Çıkış</span>
                </button>
            </form>
        </nav>

        <main class="flex-1 md:ml-64 pb-24 md:pb-0">
            <div class="p-4 md:p-10">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
