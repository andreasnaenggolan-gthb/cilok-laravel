<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-100 text-stone-800 antialiased">
    <nav class="bg-amber-900 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" class="font-bold text-lg tracking-wide">
                    {{ app()->getLocale() === 'en' ? 'Cilok MSME' : 'Cilok UMKM' }}
                </a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-sm hover:text-amber-200">{{ app()->getLocale() === 'en' ? 'Dashboard' : 'Dashboard' }}</a>
                        <a href="{{ route('admin.products.index') }}" class="text-sm hover:text-amber-200">{{ app()->getLocale() === 'en' ? 'Products' : 'Produk & Stok' }}</a>
                        <a href="{{ route('admin.orders.index') }}" class="text-sm hover:text-amber-200">{{ app()->getLocale() === 'en' ? 'Orders' : 'Pesanan' }}</a>
                        <a href="{{ route('admin.settings.edit') }}" class="text-sm hover:text-amber-200">{{ app()->getLocale() === 'en' ? 'Store Address' : 'Alamat & Toko' }}</a>
                        <a href="{{ route('admin.users.index') }}" class="text-sm hover:text-amber-200">{{ app()->getLocale() === 'en' ? 'Users' : 'Pengguna' }}</a>
                    @endif
                @endauth
            </div>

            <div class="flex items-center gap-3 text-sm">
                <div class="flex items-center bg-amber-950 rounded overflow-hidden">
                    <a href="{{ route('lang.switch', 'id') }}" class="px-2.5 py-1 {{ app()->getLocale() === 'id' ? 'bg-amber-500 text-stone-950 font-semibold' : 'text-amber-100' }}">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 {{ app()->getLocale() === 'en' ? 'bg-amber-500 text-stone-950 font-semibold' : 'text-amber-100' }}">EN</a>
                </div>

                @auth
                    <a href="{{ route('profile.edit') }}" class="hover:underline">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-stone-800 hover:bg-stone-700 px-3 py-1 rounded">
                            {{ app()->getLocale() === 'en' ? 'Logout' : 'Keluar' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-amber-500 text-stone-950 font-semibold px-3 py-1 rounded hover:bg-amber-400">
                        {{ app()->getLocale() === 'en' ? 'Login' : 'Masuk' }}
                    </a>
                    <a href="{{ route('register') }}" class="border border-amber-300 px-3 py-1 rounded hover:bg-amber-800">
                        {{ app()->getLocale() === 'en' ? 'Register' : 'Daftar' }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-emerald-100 border border-emerald-400 text-emerald-900 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 border border-red-400 text-red-900 text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>