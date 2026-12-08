@extends('layouts.app_shop')

@section('content')
<h1 class="text-2xl font-bold mb-4">Manajemen Produk & Stok Cilok</h1>

<div class="bg-white p-5 rounded shadow mb-6">
    <h2 class="font-bold mb-3">Tambah Varian Cilok</h2>
    <form method="POST" action="{{ route('admin.products.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 text-sm">
        @csrf
        <input type="text" name="name" placeholder="Nama (cth: Cilok Ayam Pedas)" class="rounded border-stone-300" required>
        <select name="flavor" class="rounded border-stone-300" required>
            <option value="chicken">Ayam (Chicken)</option>
            <option value="beef">Sapi (Beef)</option>
        </select>
        <input type="number" name="price_per_pack" value="10000" min="1000" class="rounded border-stone-300" required>
        <input type="number" name="stock_packs" value="20" min="0" class="rounded border-stone-300" required>
        <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white rounded font-semibold px-4 py-2">Simpan</button>
    </form>
</div>

<div class="bg-white p-5 rounded shadow overflow-x-auto">
    <table class="w-full text-sm text-left border-collapse">
        <thead>
            <tr class="border-b bg-stone-50">
                <th class="p-2">Produk</th>
                <th class="p-2">Rasa</th>
                <th class="p-2">Harga/Pack (10 pcs)</th>
                <th class="p-2">Stok (Pack)</th>
                <th class="p-2">Aktif</th>
                <th class="p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr class="border-b">
                    <form method="POST" action="{{ route('admin.products.update', $product) }}">
                        @csrf
                        @method('PUT')
                        <td class="p-2"><input type="text" name="name" value="{{ $product->name }}" class="rounded border-stone-300 text-sm w-44"></td>
                        <td class="p-2">
                            <select name="flavor" class="rounded border-stone-300 text-sm">
                                <option value="chicken" @selected($product->flavor === 'chicken')>Ayam</option>
                                <option value="beef" @selected($product->flavor === 'beef')>Sapi</option>
                            </select>
                        </td>
                        <td class="p-2"><input type="number" name="price_per_pack" value="{{ $product->price_per_pack }}" class="rounded border-stone-300 text-sm w-28"></td>
                        <td class="p-2"><input type="number" name="stock_packs" value="{{ $product->stock_packs }}" class="rounded border-stone-300 text-sm w-20"></td>
                        <td class="p-2"><input type="checkbox" name="is_active" value="1" @checked($product->is_active)></td>
                        <td class="p-2 flex gap-2">
                            <button type="submit" class="bg-emerald-700 text-white px-2.5 py-1 rounded text-xs">Update</button>
                    </form>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-rose-700 text-white px-2.5 py-1 rounded text-xs">Hapus</button>
                            </form>
                        </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection