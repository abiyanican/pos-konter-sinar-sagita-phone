<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Stok;

class Produk extends Model
{
protected $table='produk';


protected $fillable=[

'brand',
'nama',

];


public function stok()
{
return $this->hasMany(
Stok::class
);
}

}