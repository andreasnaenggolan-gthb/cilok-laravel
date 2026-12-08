<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StoreSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerOrderController extends Controller
{
    private function isStoreOpen(StoreSetting $setting, int $totalAvailableStock): array
    {
        $now = Carbon::now(config('app.timezone', 'Asia/Jakarta'));
        $currentTime = $now->format('H:i');
        $withinHours = ($currentTime >= $setting->open_time && $currentTime <= $setting->close_time);
        $hasStock = $totalAvailableStock > 0;

        return [
            'is_open' => $withinHours && $hasStock,
            'within_hours' => $withinHours,
            'has_stock' => $hasStock,
            'current_time' => $currentTime,
        ];
    }

    public function index()
    {
        $setting = StoreSetting::current();
        $products = Product::where('is_active', true)->orderBy('id')->get();
        $totalStock = (int) $products->sum('stock_packs');
        $storeStatus = $this->isStoreOpen($setting, $totalStock);

        $orders = auth()->check()
            ? Order::with('items.product')->where('user_id', auth()->id())->latest()->get()
            : collect();

        return view('customer.index', compact('setting', 'products', 'storeStatus', 'orders'));
    }

    public function store(Request $request)
    {
        $setting = StoreSetting::current();

        $validated = $request->validate([
            'pickup_label' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'in:qris,cash'],
            'qris_proof' => ['nullable', 'image', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:255'],
            'packs' => ['required', 'array'],
            'packs.*' => ['nullable', 'integer', 'min:0', 'max:5'],
        ]);

        $selectedPacks = collect($validated['packs'])
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        if ($selectedPacks->isEmpty()) {
            return back()->withErrors(['packs' => 'Pilih minimal 1 pack cilok (ayam atau sapi).'])->withInput();
        }

        $totalPacks = $selectedPacks->sum();
        if ($totalPacks < $setting->min_packs || $totalPacks > $setting->max_packs) {
            return back()->withErrors([
                'packs' => "Total pesanan harus antara {$setting->min_packs} sampai {$setting->max_packs} pack per transaksi.",
            ])->withInput();
        }

        $proofPath = null;
        if ($request->hasFile('qris_proof')) {
            $proofPath = $request->file('qris_proof')->store('qris-proofs', 'public');
        }

        try {
            DB::transaction(function () use ($request, $validated, $proofPath, $setting, $selectedPacks, $totalPacks) {
                $allActiveProducts = Product::where('is_active', true)->lockForUpdate()->get();
                $totalAvailableStock = (int) $allActiveProducts->sum('stock_packs');
                $status = $this->isStoreOpen($setting, $totalAvailableStock);

                if (! $status['within_hours']) {
                    throw new \RuntimeException("Pemesanan online hanya tersedia pukul {$setting->open_time} - {$setting->close_time} WIB.");
                }

                if (! $status['has_stock']) {
                    throw new \RuntimeException('Stok cilok sedang habis.');
                }

                $productsById = $allActiveProducts->keyBy('id');
                $totalAmount = 0;

                foreach ($selectedPacks as $productId => $qty) {
                    $product = $productsById->get($productId);
                    if (! $product) {
                        throw new \RuntimeException('Varian cilok tidak ditemukan atau tidak aktif.');
                    }
                    if ($product->stock_packs < $qty) {
                        throw new \RuntimeException("Stok {$product->name} tersisa {$product->stock_packs} pack.");
                    }
                    $totalAmount += $qty * $setting->pack_price;
                }

                $order = Order::create([
                    'order_code' => 'CLK-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                    'user_id' => $request->user()->id,
                    'pickup_label' => trim($validated['pickup_label']),
                    'total_packs' => $totalPacks,
                    'total_amount' => $totalAmount,
                    'payment_method' => $validated['payment_method'],
                    'qris_proof' => $proofPath,
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($selectedPacks as $productId => $qty) {
                    $product = $productsById->get($productId);
                    $subtotal = $qty * $setting->pack_price;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'packs' => $qty,
                        'price_per_pack' => $setting->pack_price,
                        'subtotal' => $subtotal,
                    ]);

                    $product->decrement('stock_packs', $qty);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['order' => $e->getMessage()])->withInput();
        }

        return redirect()->route('home')->with('success', 'Pesanan takeaway berhasil dibuat! Tunjukkan label nama/identitas saat pengambilan.');
    }
}