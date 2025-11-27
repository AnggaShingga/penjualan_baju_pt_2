<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->string('nobon')->unique();
            $table->integer('pelanggan_id');
            $table->integer('kasir_id');
            $table->integer('total')->default(0);
            $table->integer('diskon')->default(0);
            $table->dateTime('tanggal');
            $table->integer('total_diskon')->default(0);
            $table->integer('total_akhir')->default(0);
            $table->integer('bayar')->default(0);
            $table->integer('kembali')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('penjualans');
    }
};
