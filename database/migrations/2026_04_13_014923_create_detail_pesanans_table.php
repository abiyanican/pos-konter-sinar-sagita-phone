<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('detail_pesanan', function (Blueprint $table) {

        $table->id();

        $table->foreignId('pesanan_id')
              ->constrained('pesanan')
              ->onDelete('cascade');

        $table->foreignId('stok_id')
              ->constrained('stok')
              ->onDelete('cascade');

        $table->bigInteger('harga');

        $table->integer('qty');

        $table->bigInteger('subtotal');

        $table->timestamps();

    });
}

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};