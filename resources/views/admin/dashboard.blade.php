@extends('layouts.app_shop')

@section('content')
<h1 class="text-2xl font-bold mb-4">Dashboard Admin</h1>

<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow">
        <div class="text-xs text-stone-500">Total Pesanan</div>
        <div class="text-xl font-bold mt-1">{{ $totalOrders }}</div>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <div class="text-xs text-stone-500">Pesanan Aktif</div>
        <div class="text-xl font-bold mt-1 text-amber-700">{{ $activeOrders }}</div>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <div class="text-xs text-stone-500">Omzet Selesai</div>
        <div class="text-xl font-bold mt-1 text-emerald-700">Rp{{ number_format($completedRevenue, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <div class="text-xs text-stone-500">Stok Tersedia</div>
        <div class="text-xl font-bold mt-1">{{ $totalStockPacks }} pack</div>
    </div>
    <div class="bg-white p-4 rounded shadow">
        <div class="text-xs text-stone-500">Konsumen</div>
        <div class="text-xl font-bold mt-1">{{ $totalCustomers }}</div>
    </div>
</div>

<div class="bg-white p-4 rounded shadow mb-6 text-sm">
    <strong>Alamat Penjual Saat Ini:</strong> {{ $setting->seller_address }} ({{ $setting->open_time }} - {{ $setting->close_time }} WIB)
    <a href="{{ route('admin.settings.edit') }}" class="ml-3 text-amber-700 underline">Ubah</a>
</div>

<div class="bg-white p-5 rounded shadow overflow-x-auto">
    <h2 class="font-bold text-lg mb-3">Pesanan Terbaru</h2>
    <table class="w-full text-sm text-left border-collapse">
        <thead>
            <tr class="border-b bg-stone-50">
                <th class="p-2">Kode</th>
                <th class="p-2">Label Pengambil</th>
                <th class="p-2">Rincian</th>
                <th class="p-2">Total</th>
                <th class="p-2">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestOrders as $order)
                <tr class="border-b">
                    <td class="p-2 font-medium">{{ $order->order_code }}</td>
                    <td class="p-2">{{ $order->pickup_label }}</td>
                    <td class="p-2">
                        @foreach($order->items as $item)
                            <div>{{ $item->product->name ?? 'Cilok' }}: {{ $item->packs }} pack</div>
                        @endforeach
                    </td>
                    <td class="p-2">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="p-2">{{ $order->status }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-3 text-center text-stone-500">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection