<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_name',
        'seller_address',
        'qris_image',
        'open_time',
        'close_time',
        'pack_price',
        'min_packs',
        'max_packs',
    ];

    public static function current(): self
    {
        return static::first() ?? static::create([
            'store_name' => 'Cilok UMKM',
            'seller_address' => 'Jl. Contoh No. 123, Jakarta',
            'qris_image' => null,
            'open_time' => '06:00',
            'close_time' => '17:00',
            'pack_price' => 10000,
            'min_packs' => 1,
            'max_packs' => 5,
        ]);
    }
}