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
    Schema::create('pelanggan_detail', function (Blueprint $table) {

        $table->id();

        $table->foreignId('user_id')
              ->constrained('users')
              ->onDelete('cascade');

        $table->string('nama_penerima');

        $table->string('no_hp');

        $table->string('provinsi')->nullable();

        $table->string('kota')->nullable();

        $table->string('kecamatan')->nullable();

        $table->string('kode_pos')->nullable();

        $table->text('alamat_lengkap')->nullable();

        $table->text('patokan')->nullable();

        $table->timestamps();

    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan_detail');
    }
};
