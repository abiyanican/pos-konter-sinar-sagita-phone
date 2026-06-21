<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DetailTransaksi;

class Transaksi extends Model
{
    protected $table='transaksi';

    protected $fillable=[
        'kode_invoice',
        'user_id',
        'tanggal',
        'total'
    ];

    public function detail()
    {
        return $this->hasMany(
            DetailTransaksi::class,
            'transaksi_id'
        );
    }
}