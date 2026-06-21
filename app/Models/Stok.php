<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produk;
use App\Models\DetailTransaksi;
use App\Models\DetailPesanan;

class Stok extends Model
{
    protected $table='stok';


    protected $fillable=[

        'produk_id',

        'kode_label',

        'ram',
        'storage',
        'warna',
        'foto',

        'jenis_barang',

        'imei',

        'kelengkapan',

        'harga_beli',
        'harga_jual',

        'qty',

        'status',

        'sumber'

    ];


    protected $casts=[

        'harga_beli'=>'integer',

        'harga_jual'=>'integer',

        'qty'=>'integer'

    ];



    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */


    public function produk()
    {
        return $this->belongsTo(
            Produk::class
        );
    }



    public function detailTransaksi()
    {
        return $this->hasMany(
            DetailTransaksi::class
        );
    }



    public function detailPesanan()
    {
        return $this->hasMany(
            DetailPesanan::class
        );
    }



    /*
    |--------------------------------------------------------------------------
    | QUERY SCOPE
    |--------------------------------------------------------------------------
    */


    // hanya stok tersedia
    public function scopeReady($query)
    {
        return $query->where(
            'status',
            'ready'
        );
    }



    // barang second saja
    public function scopeSecond($query)
    {
        return $query->where(
            'jenis_barang',
            'second'
        );
    }



    // barang baru saja
    public function scopeBaru($query)
    {
        return $query->where(
            'jenis_barang',
            'baru'
        );
    }

        // stok reserved
    public function scopeReserved($query)
    {
        return $query->where(
            'status',
            'reserved'
        );
    }



    // stok sold
    public function scopeSold($query)
    {
        return $query->where(
            'status',
            'sold'
        );
    }




    /*
    |--------------------------------------------------------------------------
    | ACCESSOR (opsional tampilan)
    |--------------------------------------------------------------------------
    */


    public function getHargaBeliFormatAttribute()
    {
        return number_format(
            $this->harga_beli,
            0,
            ',',
            '.'
        );
    }



    public function getHargaJualFormatAttribute()
    {
        return number_format(
            $this->harga_jual,
            0,
            ',',
            '.'
        );
    }

}