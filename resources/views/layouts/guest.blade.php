<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Cilok UMKM') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        @php
            $setting = \App\Models\StoreSetting::current();
            $open = $setting->open_time ?? '06:00';
            $close = $setting->close_time ?? '21:00';
        @endphp
        <div class="min-h-screen lg:grid lg:grid-cols-2 bg-amber-50">
            {{-- Panel kiri: foto & tagline --}}
            <aside class="relative hidden lg:flex flex-col justify-between p-12 text-white overflow-hidden min-h-screen"
                   style="background-image: linear-gradient(to top, rgba(124,29,6,.92), rgba(194,65,12,.45)), url('{{ asset('images/cilok-bg.jpg') }}'); background-size: cover; background-position: center;">
                <a href="/" class="flex items-center gap-3">
                    <x-cilok-badge width="48" height="48" style="width:48px;height:48px" />
                    <span class="text-2xl font-extrabold tracking-tight">Cilok UMKM</span>
                </a>
                <div>
                    <h2 class="text-4xl font-extrabold leading-tight">Cilok bumbu kacang,<br>hangat &amp; bikin nagih.</h2>
                    <p class="mt-4 text-lg text-amber-100 max-w-md">Dibuat segar setiap hari oleh UMKM lokal, disajikan dengan saus kacang gurih pedas.</p>
                    <p class="mt-6 inline-flex items-center gap-2 rounded-full bg-white/15 backdrop-blur px-4 py-2 text-sm font-semibold">
                        <svg width="20" height="20" style="width:20px;height:20px" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2" stroke-linecap="round"/></svg> Buka setiap hari {{ $open }} – {{ $close }} WIB
                    </p>
                </div>
            </aside>

            {{-- Panel kanan: form --}}
            <main class="flex flex-col items-center justify-center px-6 py-10">
                <a href="/" class="lg:hidden flex flex-col items-center gap-2 mb-6">
                    <x-cilok-badge width="64" height="64" style="width:64px;height:64px" />
                    <span class="text-xl font-extrabold text-red-700">Cilok UMKM</span>
                    <span class="text-xs text-gray-600">Buka {{ $open }} – {{ $close }} WIB</span>
                </a>

                <div class="w-full max-w-md bg-white rounded-2xl shadow-xl ring-1 ring-orange-100 px-8 py-8">
                    {{ $slot }}
                </div>

                <a href="/" class="mt-6 text-sm font-medium text-orange-700 hover:text-red-700">&larr; Kembali ke halaman toko</a>
            </main>
        </div>
    </body>
</html>
