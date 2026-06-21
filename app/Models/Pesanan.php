<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\DetailPesanan;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [

    'kode_pesanan',

    'user_id',

    'metode_pengambilan',

    'nama_penerima',

    'no_hp',

    'alamat',

    'subtotal',

    'biaya_bungkus',

    'total',

    'snap_token',

    'status_pembayaran',

    'metode_pembayaran',

    'status_pesanan',

    'catatan',

    'nomor_resi',

];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class,
        'pesanan_id');
    }

    public function detailPesanan()
{
    return $this->hasMany(DetailPesanan::class);
}
}