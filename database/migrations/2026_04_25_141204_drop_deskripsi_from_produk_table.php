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
       Schema::table('produk', function ($table) {

$table->dropColumn('deskripsi');

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('produk', function ($table) {

$table->string('deskripsi')->nullable();

});
    }
};
