<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PelangganDetail;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Stok;
use Midtrans\Config;
use Midtrans\Snap;

class PesananController extends Controller
{

    public function checkout()
    {
        $cart = session()->get('cart', []);

        // jika cart kosong
        if(count($cart) < 1){

            return redirect()
                ->route('shop.index')
                ->with(
                    'error',
                    'Keranjang masih kosong'
                );

        }

        // total
        $total = 0;

        foreach($cart as $item){

            $total += $item['harga'] * $item['qty'];

        }

        $detail = PelangganDetail::where(
            'user_id',
            auth()->id()
        )->first();

        return view(
            'pelanggan.checkout',
            compact(
                'cart',
                'total',
                'detail'
            )
        );
    }

    public function profile()
    {
        $detail = PelangganDetail::where(
            'user_id',
            auth()->id()
        )->first();

        return view(
            'pelanggan.profile',
            compact('detail')
        );
    }

    public function saveProfile(Request $request)
    {

        PelangganDetail::updateOrCreate(

            [
                'user_id' => auth()->id()
            ],

            [

                'nama_penerima' =>
                    $request->nama_penerima,

                'no_hp' =>
                    $request->no_hp,

                'provinsi' =>
                    $request->provinsi,

                'kota' =>
                    $request->kota,

                'kecamatan' =>
                    $request->kecamatan,

                'kode_pos' =>
                    $request->kode_pos,

                'alamat_lengkap' =>
                    $request->alamat_lengkap,

                'patokan' =>
                    $request->patokan

            ]

        );

        return back()->with(
            'success',
            'Profile berhasil disimpan'
        );

    }

    public function store(Request $request)
    {

        $cart = session()->get('cart', []);

        // jika cart kosong
        if(count($cart) < 1){

            return back()->with(
                'error',
                'Keranjang kosong'
            );

        }

        // subtotal
        $subtotal = 0;

        foreach($cart as $item){

            $subtotal += (
                $item['harga'] * $item['qty']
            );

        }

        // biaya bungkus
        $biaya_bungkus = 0;

        if(
            $request->metode_pengambilan
            == 'dikirim'
        ){

            $biaya_bungkus = 15000;

        }

        // total akhir
        $total = $subtotal + $biaya_bungkus;

        // config midtrans
        Config::$serverKey = config(
            'midtrans.server_key'
        );

        Config::$isProduction = config(
            'midtrans.is_production'
        );

        Config::$isSanitized = true;

        Config::$is3ds = false;

$detail = PelangganDetail::where(
    'user_id',
    auth()->id()
)->first();

if(!$detail){

    return back()->with(
        'error',
        'Silakan lengkapi profil dan alamat terlebih dahulu'
    );

}

$alamatLengkap =

    $detail->alamat_lengkap .

    ', Kode Pos ' .

    $detail->kode_pos .

    ', Kecamatan ' .

    $detail->kecamatan .

    ', Kota ' .

    $detail->kota .

    ', Provinsi ' .

    $detail->provinsi .

    ', Patokan: ' .

    ($detail->patokan ?? '-');

        // simpan pesanan
        $pesanan = Pesanan::create([

            'kode_pesanan' =>
                'ORD-' . time(),

            'user_id' =>
                auth()->id(),

            'metode_pengambilan' =>
                $request->metode_pengambilan,

            'nama_penerima' =>
                $request->nama_penerima,

            'no_hp' =>
                $request->no_hp,

            'alamat' =>
                 $alamatLengkap,

            'subtotal' =>
                $subtotal,

            'biaya_bungkus' =>
                $biaya_bungkus,

            'total' =>
                $total,

            'status_pembayaran' =>
                'pending',

            'status_pesanan' =>
                'pending',

            'catatan' =>
                $request->catatan

        ]);

        // data pembayaran midtrans
        $params = [

            'transaction_details' => [

                'order_id' =>
                    $pesanan->kode_pesanan,

                'gross_amount' =>
                    $total,

            ],

            'customer_details' => [

                'first_name' =>
                    $request->nama_penerima,

                'phone' =>
                    $request->no_hp,

            ],

            'expiry' => [

                'unit' => 'minutes',

                'duration' => 30

            ]

        ];

        // generate snap token
        $snapToken = Snap::getSnapToken(
            $params
        );

        // simpan token
        $pesanan->snap_token = $snapToken;

        $pesanan->save();

        // detail pesanan
        foreach($cart as $item){

            DetailPesanan::create([

                'pesanan_id' =>
                    $pesanan->id,

                'stok_id' =>
                    $item['stok_id'],

                'harga' =>
                    $item['harga'],

                'qty' =>
                    $item['qty'],

                'subtotal' =>
                    $item['harga']
                    * $item['qty']

            ]);

        }

        // hapus cart
        session()->forget('cart');

        return view(
            'pelanggan.payment',
            compact(
                'pesanan'
            )
        );

    }

   public function callback(Request $request)
{

    try{

        \Log::info($request->all());

        // cari pesanan
        $pesanan = Pesanan::where(
            'kode_pesanan',
            $request->order_id
        )->first();

        // jika pesanan tidak ditemukan
        if(!$pesanan){

            \Log::error(
                'Pesanan tidak ditemukan'
            );

            return response()->json([
                'message' =>
                    'Pesanan tidak ditemukan'
            ], 404);

        }



        // metode pembayaran
        $metode =
            $request->payment_type;


        // jika transfer bank
        if(

            $metode ==
            'bank_transfer'

            &&

            isset($request->va_numbers[0]['bank'])

        ){

            $metode =
            $request->va_numbers[0]['bank'];

        }



        // pembayaran berhasil
        if(

            $request->transaction_status
            == 'capture'

            ||

            $request->transaction_status
            == 'settlement'

        )

        {

            $pesanan->status_pembayaran =
                'lunas';

            $pesanan->status_pesanan =
                'diproses';

            $pesanan->metode_pembayaran =
                $metode;

            $pesanan->save();



            // ambil detail pesanan
            $details = DetailPesanan::where(
                'pesanan_id',
                $pesanan->id
            )->get();



            // update stok
            foreach($details as $detail){

                $stok = Stok::find(
                    $detail->stok_id
                );

                if($stok){

                    $stok->qty =
                        $stok->qty
                        - $detail->qty;

                    // stok habis
                    if($stok->qty <= 0){

                        $stok->status =
                            'reserved';

                    }

                    $stok->save();

                }

            }

        }



        // pembayaran pending
        else if(

            $request->transaction_status
            == 'pending'

        ){

            $pesanan->status_pembayaran =
                'pending';

            $pesanan->metode_pembayaran =
                $metode;

            $pesanan->save();

        }



        // pembayaran expired
        else if(

            $request->transaction_status
            == 'expire'

        ){

            $pesanan->status_pembayaran =
                'expired';

            $pesanan->metode_pembayaran =
                $metode;

            $pesanan->save();

        }



        // pembayaran gagal / cancel
        else if(

            $request->transaction_status
            == 'cancel'

            ||

            $request->transaction_status
            == 'deny'

        ){

            $pesanan->status_pembayaran =
                'gagal';

            $pesanan->metode_pembayaran =
                $metode;

            $pesanan->save();

        }



        // status lain
        else{

            $pesanan->status_pembayaran =
                'gagal';

            $pesanan->metode_pembayaran =
                $metode;

            $pesanan->save();

        }



        return response()->json([
            'message' =>
                'Callback success'
        ]);

    }

    catch(\Exception $e){

        \Log::error(
            $e->getMessage()
        );

        return response()->json([
            'message' =>
                'Error callback'
        ], 500);

    }

}

/*|--------------------------------------------------------------------------
| PESANAN SAYA              
|--------------------------------------------------------------------------
*/
public function index()
{

    Pesanan::where(
    'status_pembayaran',
    'pending'
    )

    ->where(
        'created_at',
        '<',
        now()->subMinutes(30)
    )

    ->update([

        'status_pembayaran' =>
        'expired'

    ]);

    $pesanan = Pesanan::where(
        'user_id',
        auth()->id()
    )
    ->latest()
    ->get();

    return view(
        'pelanggan.pesanan',
        compact('pesanan')
    );

}

public function detail($id)
{

    $pesanan = Pesanan::where(
        'user_id',
        auth()->id()
    )
    ->where(
        'id',
        $id
    )
    ->firstOrFail();

    $details = DetailPesanan::where(
        'pesanan_id',
        $pesanan->id
    )->get();

    return view(
        'pelanggan.detail_pesanan',
        compact(
            'pesanan',
            'details'
        )
    );

}

public function payment($id)
{

    $pesanan = Pesanan::where(
        'user_id',
        auth()->id()
    )
    ->findOrFail($id);

    return view(
        'pelanggan.payment',
        compact('pesanan')
    );

}

public function adminIndex()
{

    $pesanan = Pesanan::latest()
        ->get();

    return view(
        'admin.pesanan',
        compact('pesanan')
    );

}


/* Update resi dan status pesanan
*/ 

public function updateResi(
    Request $request,
    $id
){

    $pesanan = Pesanan::findOrFail($id);

    $pesanan->nomor_resi =
        $request->nomor_resi;

    $pesanan->status_pesanan =
        $request->status_pesanan;

    $pesanan->save();

    return back()->with(
        'success',
        'Pesanan berhasil diupdate'
    );

}

public function invoice($id)
{

    $pesanan = Pesanan::findOrFail($id);

    $details = DetailPesanan::where(
        'pesanan_id',
        $pesanan->id
    )->get();

    return view(
        'admin.invoice',
        compact(
            'pesanan',
            'details'
        )
    );

}

public function invoiceThermal($id)
{

    $pesanan = Pesanan::with(
        'detail.stok.produk'
    )->findOrFail($id);

    return view(
        'admin.invoice-thermal',
        compact('pesanan')
    );

}

/* Invoice untuk pelanggan
*/

public function invoicePelanggan($id)
{

    $pesanan = Pesanan::where(
        'user_id',
        auth()->id()
    )
    ->findOrFail($id);

    $details = DetailPesanan::where(
        'pesanan_id',
        $pesanan->id
    )->get();

    return view(
        'pelanggan.invoice',
        compact(
            'pesanan',
            'details'
        )
    );

}

}