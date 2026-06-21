<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class PelangganDetail extends Model
{
    protected $table = 'pelanggan_detail';

    protected $fillable = [

        'user_id',

        'nama_penerima',

        'no_hp',

        'provinsi',

        'kota',

        'kecamatan',

        'kode_pos',

        'alamat_lengkap',

        'patokan'

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}