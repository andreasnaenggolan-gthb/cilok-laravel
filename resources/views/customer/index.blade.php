@extends('layouts.app_shop')

@section('content')
@php $isEn = app()->getLocale() === 'en'; @endphp

<div class="relative rounded-lg shadow overflow-hidden mb-6 border-l-4 border-amber-500">
    <img
        src="{{ asset('images/cilok-bg.jpg') }}"
        alt="Cilok UMKM Takeaway"
        class="absolute inset-0 w-full h-full object-cover"
    >
    <div
        class="relative p-5 text-white"
        style="background-color: rgba(15, 10, 8, 0.78); text-shadow: 0 1px 3px rgba(0, 0, 0, 0.95);"
    >
        <div class="flex flex-wrap justify-between items-start gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">{{ $setting->store_name }}</h1>
                <p class="text-sm text-white mt-1">
                    <strong>{{ $isEn ? 'Takeaway Pickup Address:' : 'Alamat Pengambilan (Takeaway Only):' }}</strong>
                    {{ $setting->seller_address }}
                </p>
                <p class="text-xs text-amber-200 mt-1 font-medium">
                    {{ $isEn ? 'Hours:' : 'Jam Layanan:' }} {{ $setting->open_time }} - {{ $setting->close_time }} WIB |
                    {{ $isEn ? 'Price:' : 'Harga:' }} Rp{{ number_format($setting->pack_price, 0, ',', '.') }} / pack (10 pcs) |
                    {{ $isEn ? 'Order Limit:' : 'Batas Pesanan:' }} {{ $setting->min_packs }} - {{ $setting->max_packs }} pack
                </p>
            </div>
            <div>
                @if($storeStatus['is_open'])
                    <span
                        class="inline-block px-3 py-1 rounded-full text-xs font-bold"
                        style="background-color: #10b981; color: #ffffff;"
                    >
                        {{ $isEn ? 'OPEN FOR TAKEAWAY' : 'BUKA (BISA PESAN)' }}
                    </span>
                @else
                    <span
                        class="inline-block px-3 py-1 rounded-full text-xs font-bold"
                        style="background-color: #e11d48; color: #ffffff;"
                    >
                        {{ ! $storeStatus['within_hours']
                            ? ($isEn ? 'CLOSED (06:00 - 17:00 WIB)' : 'TUTUP (Layanan 06:00 - 17:00 WIB)')
                            : ($isEn ? 'SOLD OUT' : 'STOK HABIS') }}
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-5">
        <h2 class="text-lg font-bold mb-4">
            {{ $isEn ? 'Cilok Catalog & Order Form (Mix Flavors, 1-5 Packs)' : 'Katalog Cilok & Form Pemesanan (Bisa Campur Rasa, 1-5 Pack)' }}
        </h2>

        <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                @forelse($products as $product)
                    <div class="border rounded-lg p-4 bg-stone-50">
                        <div class="flex justify-between items-center">
                            <h3 class="font-bold text-stone-900">{{ $product->name }}</h3>
                            <span class="text-xs px-2 py-0.5 rounded bg-amber-100 text-amber-900 font-medium">
                                {{ strtoupper($product->flavor) }}
                            </span>
                        </div>
                        <p class="text-xs text-stone-600 mt-1">{{ $product->description }}</p>
                        <div class="mt-3 text-sm font-semibold text-amber-800">
                            Rp{{ number_format($product->price_per_pack, 0, ',', '.') }} / pack ({{ $product->pcs_per_pack }} pcs)
                        </div>
                        <div class="text-xs text-stone-500 mt-0.5">
                            {{ $isEn ? 'Available Stock:' : 'Stok Tersedia:' }} <strong>{{ $product->stock_packs }}</strong> pack
                        </div>

                        <div class="mt-3">
                            <label class="block text-xs font-medium text-stone-700 mb-1">
                                {{ $isEn ? 'Packs to order (0-5)' : 'Jumlah pack (0-5)' }}
                            </label>
                            <input
                                type="number"
                                name="packs[{{ $product->id }}]"
                                min="0"
                                max="{{ min($setting->max_packs, $product->stock_packs) }}"
                                value="{{ old('packs.' . $product->id, 0) }}"
                                class="w-full rounded border-stone-300 text-sm"
                                {{ (! $storeStatus['is_open'] || $product->stock_packs < 1) ? 'disabled' : '' }}
                            >
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-stone-500 col-span-2">
                        {{ $isEn ? 'No active cilok products yet.' : 'Belum ada produk cilok aktif.' }}
                    </p>
                @endforelse
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">
                        {{ $isEn ? 'Pickup Name / Identifier (Required)' : 'Nama / Label Pengambil (Wajib Agar Tidak Tertukar)' }}
                    </label>
                    <input
                        type="text"
                        name="pickup_label"
                        value="{{ old('pickup_label', auth()->user()->name ?? '') }}"
                        placeholder="{{ $isEn ? 'e.g. Andi - Blue Jacket' : 'Contoh: Andi - Jaket Biru / No. WA' }}"
                        class="w-full rounded border-stone-300 text-sm"
                        required
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">
                        {{ $isEn ? 'Payment Method' : 'Metode Pembayaran' }}
                    </label>
                    <select name="payment_method" class="w-full rounded border-stone-300 text-sm" required>
                        <option value="qris" @selected(old('payment_method', 'qris') === 'qris')>QRIS</option>
                        <option value="cash" @selected(old('payment_method') === 'cash')>{{ $isEn ? 'Cash at Pickup' : 'Tunai Saat Pengambilan' }}</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 p-4 rounded-lg bg-amber-50 border border-amber-200">
                <div>
                    <div class="text-sm font-semibold text-amber-950 mb-1">
                        {{ $isEn ? 'QRIS Payment & Proof Upload' : 'Pembayaran QRIS & Upload Bukti' }}
                    </div>
                    @if($setting->qris_image)
                        <img src="{{ asset('storage/' . $setting->qris_image) }}" alt="QRIS Toko" class="w-40 rounded border bg-white p-1 mb-2">
                    @else
                        <p class="text-xs text-stone-600 mb-2">
                            {{ $isEn ? 'QRIS image not uploaded by admin yet.' : 'Gambar QRIS belum diunggah admin.' }}
                        </p>
                    @endif
                    <label class="block text-xs font-medium text-stone-700 mb-1">
                        {{ $isEn ? 'Upload QRIS Proof (Optional / if paid via QRIS)' : 'Upload Bukti Bayar QRIS (Opsional / jika bayar QRIS)' }}
                    </label>
                    <input type="file" name="qris_proof" accept="image/*" class="w-full rounded border-stone-300 text-xs bg-white">
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">
                        {{ $isEn ? 'Notes (Optional)' : 'Catatan Tambahan (Opsional)' }}
                    </label>
                    <input
                        type="text"
                        name="notes"
                        value="{{ old('notes') }}"
                        placeholder="{{ $isEn ? 'e.g. Extra chili sauce' : 'Contoh: Sambal dipisah / tidak pedas' }}"
                        class="w-full rounded border-stone-300 text-sm bg-white"
                    >
                </div>
            </div>

            @auth
                @if(auth()->user()->role === 'customer')
                    <button
                        type="submit"
                        class="w-full bg-amber-700 hover:bg-amber-800 disabled:bg-stone-400 text-white font-semibold py-2.5 rounded text-sm"
                        {{ ! $storeStatus['is_open'] ? 'disabled' : '' }}
                    >
                        {{ $isEn ? 'Submit Takeaway Order' : 'Buat Pesanan Takeaway' }}
                    </button>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="block text-center w-full bg-stone-800 text-white py-2.5 rounded text-sm">
                        {{ $isEn ? 'Open Admin Dashboard' : 'Buka Dashboard Admin' }}
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="block text-center w-full bg-amber-700 hover:bg-amber-800 text-white font-semibold py-2.5 rounded text-sm">
                    {{ $isEn ? 'Login as Customer to Order' : 'Masuk Sebagai Konsumen untuk Memesan' }}
                </a>
            @endauth
        </form>
    </div>

    <div class="bg-white rounded-lg shadow p-5">
        <h2 class="text-lg font-bold mb-4">
            {{ $isEn ? 'Order Status & History' : 'Status & Riwayat Pesanan Saya' }}
        </h2>

        @auth
            @forelse($orders as $order)
                <div class="border rounded-lg p-3 mb-3 text-sm bg-stone-50">
                    <div class="flex justify-between font-bold">
                        <span>{{ $order->order_code }}</span>
                        <span class="uppercase text-xs px-2 py-0.5 rounded bg-amber-200 text-amber-950">{{ $order->status }}</span>
                    </div>
                    <div class="text-xs text-stone-700 mt-1">
                        <strong>Label:</strong> {{ $order->pickup_label }} | <strong>Bayar:</strong> {{ strtoupper($order->payment_method) }}
                    </div>
                    <div class="text-xs text-stone-600 mt-1">
                        @foreach($order->items as $item)
                            <div>• {{ $item->product->name ?? 'Cilok' }} ({{ $item->packs }} pack)</div>
                        @endforeach
                    </div>
                    <div class="flex justify-between items-center mt-2 pt-2 border-t text-xs font-semibold">
                        <span>{{ $order->total_packs }} pack</span>
                        <span>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-stone-500">
                    {{ $isEn ? 'No orders yet.' : 'Belum ada riwayat pesanan.' }}
                </p>
            @endforelse
        @else
            <p class="text-sm text-stone-500">
                {{ $isEn ? 'Please login to view your order status and history.' : 'Silakan login untuk melihat status dan riwayat pesanan Anda.' }}
            </p>
        @endauth
    </div>
</div>
@endsection