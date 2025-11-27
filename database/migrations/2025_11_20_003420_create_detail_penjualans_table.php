<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('detail_penjualans', function (Blueprint $table) {
            $table->id();
            $table->integer('penjualan_id');
            $table->integer('produk_id');
            $table->integer('jumlah')->default(1);
            $table->integer('subtotal')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('detail_penjualans');
    }
};
