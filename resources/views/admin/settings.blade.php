@extends('layouts.app_shop')

@section('content')
<h1 class="text-2xl font-bold mb-4">Pengaturan Toko, Alamat Penjual & QRIS</h1>

<div class="bg-white p-5 rounded shadow max-w-2xl">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-4 text-sm">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium mb-1">Nama Toko</label>
            <input type="text" name="store_name" value="{{ old('store_name', $setting->store_name) }}" class="w-full rounded border-stone-300" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Alamat Penjual (Lokasi Pengambilan Takeaway)</label>
            <textarea name="seller_address" rows="3" class="w-full rounded border-stone-300" required>{{ old('seller_address', $setting->seller_address) }}</textarea>
        </div>

        <div>
            <label class="block font-medium mb-1">Gambar QRIS Toko</label>
            <input type="file" name="qris_image" accept="image/*" class="w-full rounded border-stone-300 text-xs">
            @if($setting->qris_image)
                <div class="mt-2">
                    <div class="text-xs text-stone-500 mb-1">QRIS Saat Ini:</div>
                    <img src="{{ asset('storage/' . $setting->qris_image) }}" alt="QRIS Toko" class="w-48 rounded border">
                </div>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-medium mb-1">Jam Buka (HH:MM)</label>
                <input type="text" name="open_time" value="{{ old('open_time', $setting->open_time) }}" class="w-full rounded border-stone-300" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Jam Tutup (HH:MM)</label>
                <input type="text" name="close_time" value="{{ old('close_time', $setting->close_time) }}" class="w-full rounded border-stone-300" required>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-medium mb-1">Harga / Pack (Rp)</label>
                <input type="number" name="pack_price" value="{{ old('pack_price', $setting->pack_price) }}" class="w-full rounded border-stone-300" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Min Pack</label>
                <input type="number" name="min_packs" value="{{ old('min_packs', $setting->min_packs) }}" min="1" max="5" class="w-full rounded border-stone-300" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Max Pack</label>
                <input type="number" name="max_packs" value="{{ old('max_packs', $setting->max_packs) }}" min="1" max="5" class="w-full rounded border-stone-300" required>
            </div>
        </div>

        <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white font-semibold px-4 py-2 rounded">
            Simpan Pengaturan
        </button>
    </form>
</div>
@endsection