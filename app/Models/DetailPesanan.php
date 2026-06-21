<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pesanan;
use App\Models\Stok;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';

    protected $fillable = [

    'pesanan_id',

    'stok_id',

    'harga',

    'qty',

    'subtotal'

];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function stok()
    {
        return $this->belongsTo(Stok::class);
    }

    public function produk()
{
    return $this->belongsTo(Produk::class);
}


}