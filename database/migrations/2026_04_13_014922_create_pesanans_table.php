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
    Schema::create('pesanan', function (Blueprint $table) {

        $table->id();

        $table->string('kode_pesanan')->unique();

        $table->foreignId('user_id')
              ->constrained('users')
              ->onDelete('cascade');

        // pengambilan
        $table->enum(
            'metode_pengambilan',
            ['ambil_konter', 'dikirim']
        );

        // penerima
        $table->string('nama_penerima');

        $table->string('no_hp');

        $table->text('alamat')->nullable();

        // harga
        $table->bigInteger('subtotal')->default(0);

        $table->bigInteger('biaya_bungkus')->default(0);

        $table->bigInteger('total')->default(0);

        // midtrans
        $table->text('snap_token')->nullable();

        $table->enum(
            'status_pembayaran',
            ['pending', 'lunas', 'gagal', 'expired']
        )->default('pending');

        $table->string('metode_pembayaran')
              ->nullable();

        // status order
        $table->enum(
            'status_pesanan',
            [
                'pending',
                'diproses',
                'dikirim',
                'siap_diambil',
                'selesai',
                'dibatalkan'
            ]
        )->default('pending');

        $table->text('catatan')->nullable();

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
