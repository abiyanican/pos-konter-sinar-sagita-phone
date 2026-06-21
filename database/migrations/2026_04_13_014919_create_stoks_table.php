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
        Schema::create('stok', function (Blueprint $table) {

$table->id();

$table->foreignId('produk_id')
      ->constrained('produk')
      ->onDelete('cascade');

$table->string('kode_label')->unique();

$table->string('ram')->nullable();
$table->string('storage')->nullable();

$table->string('warna')->nullable();

$table->string('foto')->nullable();

$table->enum('jenis_barang',[
'baru',
'second'
]);

$table->string('imei')->nullable();

$table->text('catatan')->nullable();

$table->enum('kelengkapan' , ['fullset', 'hp_only', 'hp_casan'])->nullable();

$table->bigInteger('harga_beli');

$table->bigInteger('harga_jual');

$table->integer('qty')->default(1);

$table->enum('status',[
'ready',
'proses',
'sold'
])->default('ready');

$table->enum('sumber',[
'supplier',
'pelanggan'
]);

$table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok');
    }
};
