<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;
use App\Models\Stok;

class DetailTransaksi extends Model
{
protected $table='detail_transaksi';

protected $fillable=[
'transaksi_id',
'stok_id',

'harga_beli',
'harga_jual',

'qty',
'subtotal',
'profit'
];

public function transaksi()
{
return $this->belongsTo(
Transaksi::class,
'transaksi_id'
);
}

public function stok()
{
return $this->belongsTo(
Stok::class,
'stok_id'
);
}

}