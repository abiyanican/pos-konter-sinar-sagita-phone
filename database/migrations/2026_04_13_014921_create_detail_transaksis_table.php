<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id(); // primary key

            // 🔥 relasi ke transaksi (WAJIB pakai nama tabel manual)
            $table->foreignId('transaksi_id')
                  ->constrained('transaksi')
                  ->cascadeOnDelete();

            // 🔥 relasi ke stok
            $table->foreignId('stok_id')
                  ->constrained('stok')
                  ->cascadeOnDelete();

            // 🔥 snapshot harga
            $table->bigInteger('harga_beli');
            $table->bigInteger('harga_jual');

            // 🔥 qty (INI YANG KAMU BUTUH)
            $table->integer('qty');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};