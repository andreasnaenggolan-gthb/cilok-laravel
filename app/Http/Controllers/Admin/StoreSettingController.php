<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreSettingController extends Controller
{
    public function edit()
    {
        $setting = StoreSetting::current();
        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'seller_address' => ['required', 'string', 'max:500'],
            'qris_image' => ['nullable', 'image', 'max:2048'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i'],
            'pack_price' => ['required', 'integer', 'min:1000'],
            'min_packs' => ['required', 'integer', 'min:1', 'max:5'],
            'max_packs' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        if ($data['min_packs'] > $data['max_packs']) {
            return back()->withErrors(['min_packs' => 'Minimal pack tidak boleh melebihi maksimal pack.'])->withInput();
        }

        $setting = StoreSetting::current();

        if ($request->hasFile('qris_image')) {
            if ($setting->qris_image && Storage::disk('public')->exists($setting->qris_image)) {
                Storage::disk('public')->delete($setting->qris_image);
            }
            $data['qris_image'] = $request->file('qris_image')->store('qris', 'public');
        }

        $setting->update($data);

        return back()->with('success', 'Pengaturan toko, alamat penjual, dan QRIS berhasil diperbarui.');
    }
}