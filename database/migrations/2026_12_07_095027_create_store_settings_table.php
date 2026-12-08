<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name')->default('Cilok UMKM');
            $table->text('seller_address');
            $table->string('open_time', 5)->default('06:00');
            $table->string('close_time', 5)->default('17:00');
            $table->unsignedInteger('pack_price')->default(10000);
            $table->unsignedTinyInteger('min_packs')->default(1);
            $table->unsignedTinyInteger('max_packs')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};