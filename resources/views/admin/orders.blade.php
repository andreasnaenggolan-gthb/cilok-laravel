@extends('layouts.app_shop')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3 mb-4">
    <h1 class="text-2xl font-bold">Kelola & Verifikasi Pesanan Takeaway</h1>
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex gap-2 text-sm">
        <select name="status" class="rounded border-stone-300">
            <option value="all">Semua Status</option>
            @foreach(['pending', 'preparing', 'ready_pickup', 'completed', 'cancelled'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-stone-800 text-white px-3 py-1.5 rounded">Filter</button>
    </form>
</div>

<div class="bg-white p-5 rounded shadow overflow-x-auto">
    <table class="w-full text-sm text-left border-collapse">
        <thead>
            <tr class="border-b bg-stone-50">
                <th class="p-2">Kode</th>
                <th class="p-2">Label Pengambil</th>
                <th class="p-2">Item Pesanan</th>
                <th class="p-2">Pembayaran & Bukti</th>
                <th class="p-2">Total</th>
                <th class="p-2">Status & Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr class="border-b">
                    <td class="p-2 font-semibold">{{ $order->order_code }}</td>
                    <td class="p-2">
                        <div class="font-bold text-amber-900">{{ $order->pickup_label }}</div>
                        <div class="text-xs text-stone-500">{{ $order->user->name ?? '-' }}</div>
                        @if($order->notes)
                            <div class="text-xs text-stone-600">Catatan: {{ $order->notes }}</div>
                        @endif
                    </td>
                    <td class="p-2">
                        @foreach($order->items as $item)
                            <div>• {{ $item->product->name ?? 'Cilok' }} ({{ $item->packs }} pack)</div>
                        @endforeach
                    </td>
                    <td class="p-2 text-xs">
                        <div class="font-semibold uppercase">{{ $order->payment_method }}</div>
                        @if($order->qris_proof)
                            <a href="{{ asset('storage/' . $order->qris_proof) }}" target="_blank" class="text-amber-700 underline block mt-1">
                                Lihat Bukti QRIS
                            </a>
                        @else
                            <span class="text-stone-400">Tanpa bukti</span>
                        @endif
                    </td>
                    <td class="p-2 font-semibold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    <td class="p-2">
                        <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="rounded border-stone-300 text-xs">
                                @foreach(['pending', 'preparing', 'ready_pickup', 'completed', 'cancelled'] as $st)
                                    <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-amber-700 text-white px-2.5 py-1 rounded text-xs">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-4 text-center text-stone-500">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection