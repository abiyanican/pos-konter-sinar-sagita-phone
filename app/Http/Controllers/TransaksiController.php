<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{

/*
|--------------------------------------------------------------------------
| HALAMAN POS
|--------------------------------------------------------------------------
*/

public function index()
{

$search=
request('search');


$stok=
Stok::where(
'status',
'ready'
)

->whereHas(
'produk',
function($q)
use($search){

if($search){

$q->where(
'nama',
'like',
"%$search%"
)

->orWhere(
'brand',
'like',
"%$search%"
);

}

}
)

->get();


$cart=
session()->get(
'cart',
[]
);



if(auth()->user()->role=='admin'){

return view(
'admin.pos.index',
compact(
'stok',
'cart'
)
);

}


return view(
'.pos.index',
compact(
'stok',
'cart'
)
);

}



/*
|--------------------------------------------------------------------------
| TAMBAH KERANJANG
|--------------------------------------------------------------------------
*/

public function add(Request $request)
{
    $stok = Stok::findOrFail(
        $request->stok_id
    );

    if($stok->qty <=0){
        return back()
        ->with(
            'error',
            'Stok habis'
        );
    }

    $cart = session()->get(
        'cart',
        []
    );


    if(isset($cart[$stok->id])){

        if(
            $cart[$stok->id]['qty']
            >=
            $stok->qty
        ){
            return back()
            ->with(
                'error',
                'Qty melebihi stok'
            );
        }

        $cart[$stok->id]['qty']++;

    }else{

        $cart[$stok->id]=[
        'nama'=>$stok->produk->brand.' '.$stok->produk->nama,
        'imei'=>$stok->imei,
        'jenis'=>$stok->jenis_barang,
        'harga'=>$stok->harga_jual,
        'harga_beli'=>$stok->harga_beli,
        'qty'=>1
        ];

    }

    session()->put(
        'cart',
        $cart
    );

    return back()
    ->with(
        'success',
        'Barang masuk keranjang'
    );

}



/*
|--------------------------------------------------------------------------
| UPDATE QTY
|--------------------------------------------------------------------------
*/

public function update(Request $request)
{
    $stok=Stok::findOrFail(
        $request->stok_id
    );

    $cart=session()->get(
        'cart',
        []
    );

    $qty=(int)$request->qty;

    if($qty > $stok->qty){

        return back()
        ->with(
            'error',
            'Qty melebihi stok'
        );
    }

    if($qty < 1){

        unset(
            $cart[$stok->id]
        );

    }else{

        $cart[$stok->id]['qty']=$qty;

    }

    session()->put(
        'cart',
        $cart
    );

    return back()
    ->with(
        'success',
        'Qty diperbarui'
    );
}



/*
|--------------------------------------------------------------------------
| HAPUS ITEM
|--------------------------------------------------------------------------
*/

public function delete(Request $request)
{
    $cart=session()->get(
        'cart',
        []
    );

    unset(
        $cart[$request->stok_id]
    );

    session()->put(
        'cart',
        $cart
    );

    return back()
    ->with(
        'success',
        'Item dihapus'
    );
}




/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/

public function finalCheckout(Request $request)
{
$cart=session()->get('cart');

DB::beginTransaction();

try{

$total=0;

$trx=Transaksi::create([

'kode_invoice'=>
'INV-'.
date('ymd').
'-'.
rand(1000,9999),

'user_id'=>auth()->id(),

'tanggal'=>now(),

'total'=>0

]);


foreach($cart as $id=>$item){

$stok=
Stok::findOrFail($id);

$diskon=
$request->diskon[$id] ?? 0;


if(
$diskon >
($stok->harga_jual-$stok->harga_beli)
){
throw new \Exception(
'Diskon melebihi profit'
);
}


$hargaFinal=
$stok->harga_jual
-
$diskon;


$subtotal=
$hargaFinal
*
$item['qty'];


$profit=
(
$hargaFinal
-
$stok->harga_beli
)
*
$item['qty'];


DetailTransaksi::create([

'transaksi_id'=>$trx->id,
'stok_id'=>$id,

'harga_beli'=>$stok->harga_beli,

'harga_jual'=>$hargaFinal,

'qty'=>$item['qty'],

'subtotal'=>$subtotal,

'profit'=>$profit

]);


$total += $subtotal;


$stok->qty -= $item['qty'];

if($stok->qty<=0){
$stok->status='sold';
}else{
$stok->status='ready';
}

$stok->save();

}


$trx->update([
'total'=>$total
]);


session()->forget('cart');

DB::commit();

return redirect()
->route(
'transaksi.struk',
$trx->id
);

}

catch(\Exception $e){

DB::rollBack();

return back()
->with(
'error',
$e->getMessage()
);

}

}

/*
|--------------------------------------------------------------------------
| DETAIL TRANSAKSI
|--------------------------------------------------------------------------
*/

public function detail($id)
{

$trx=
Transaksi::with(
'detail.stok.produk'
)->findOrFail($id);



if(auth()->user()->role=='admin'){

return view(
'admin.laporan.detail',
compact('trx')
);

}



return view(
'pos.detail',
compact('trx')
);

}

/*
|--------------------------------------------------------------------------
| PRINT LAPORAN
|--------------------------------------------------------------------------
*/

public function printLaporan(Request $request)
{

$mulai=
$request->mulai;

$sampai=
$request->sampai;


$trx =
Transaksi::whereDate(
'created_at',
'>=',
$mulai
)

->whereDate(
'created_at',
'<=',
$sampai
)

->get();
$total =
$trx->sum('total');


$pesananOnline =
Pesanan::where(
'status_pembayaran',
'lunas'
)

->whereDate(
'created_at',
'>=',
$mulai
)

->whereDate(
'created_at',
'<=',
$sampai
)

->get();


$totalPesananOnline =
$pesananOnline->sum('total');


$totalGabungan =

$total
+

$totalPesananOnline;

$profitPos =
DetailTransaksi::sum('profit');


$profitOnline = 0;

foreach($pesananOnline as $pesanan){

foreach($pesanan->detail as $detail){

$profitOnline += (

(
$detail->stok->harga_jual
-
$detail->stok->harga_beli
)

*

$detail->qty

);

}

}


$totalProfit =

$profitPos
+
$profitOnline;

$totalInvoice =
$trx->count();

$totalPesanan =
$pesananOnline->count();

return view(
'laporan.print',

compact(

'trx',
'total',
'totalGabungan',
'pesananOnline',
'totalInvoice',
'totalPesanan',
'totalProfit',
'mulai',
'sampai'

)

);

}

/*
|--------------------------------------------------------------------------
| LAPORAN TRANSAKSI
|--------------------------------------------------------------------------
*/

public function laporan(Request $request)
{

$mulai=
$request->mulai
?? now()
->startOfMonth()
->format('Y-m-d');


$sampai=
$request->sampai
?? now()
->format('Y-m-d');



if(
\Carbon\Carbon::parse($mulai)
->diffInDays($sampai)
>365
){
return back()
->with(
'error',
'Maksimal 1 tahun'
);
}



$query=
Transaksi::with(
'detail.stok.produk'
)

->whereDate(
'created_at',
'>=',
$mulai
)

->whereDate(
'created_at',
'<=',
$sampai
);



if($request->invoice){

$query->where(
'kode_invoice',
'like',
'%'.$request->invoice.'%'
);

}


$transaksi=
$query->get();

$pesananOnline = \App\Models\Pesanan::with(
    'detail.stok.produk'
)

->where(
    'status_pembayaran',
    'lunas'
)

->whereDate(
    'created_at',
    '>=',
    $mulai
)

->whereDate(
    'created_at',
    '<=',
    $sampai
)

->get();

$totalPos =
    $transaksi->sum('total');

$totalOnline =
    $pesananOnline->sum('total');

$totalPenjualan =
    $totalPos
    +
    $totalOnline;

$totalGabungan =
    $totalPenjualan;

$profitPos =
DetailTransaksi::whereHas(
'transaksi',
function($q)
use($mulai,$sampai){

$q->whereDate(
'created_at','>=',$mulai
)->whereDate(
'created_at','<=',$sampai
);

}
)->sum('profit');


$profitOnline = 0;

foreach($pesananOnline as $pesanan){

    foreach($pesanan->detail as $detail){

        $profitOnline += (

            (
                $detail->stok->harga_jual
                -
                $detail->stok->harga_beli
            )

            *

            $detail->qty

        );

    }

}


$totalProfit =
    $profitPos
    +
    $profitOnline;



if(auth()->user()->role=='admin'){

return view(
'admin.laporan.index',
compact(
'transaksi'
)
);

}



return view(
'.laporan.index',
compact(
'transaksi',
'mulai',
'sampai',
'totalPenjualan',
'totalGabungan',
'totalProfit',
'pesananOnline'
)
);

}

/*
|--------------------------------------------------------------------------
| REVIEW CHECKOUT
|--------------------------------------------------------------------------
*/

public function review()
{
$cart=session()->get('cart',[]);

if(!$cart){
return back()
->with('error','Keranjang kosong');
}



if(auth()->user()->role=='admin'){

return view(
'admin.pos.review',
compact('cart')
);

}



return view(
'pos.review',
compact('cart')
);

}

/*
|--------------------------------------------------------------------------
| STRUK
|--------------------------------------------------------------------------
*/

public function struk($id)
{
$trx=
Transaksi::with(
'detail.stok.produk'
)
->findOrFail($id);



if(auth()->user()->role=='admin'){

return view(
'admin.pos.struk',
compact('trx')
);

}



return view(
'pos.struk',
compact('trx')
);

}

/*
|--------------------------------------------------------------------------
| DASHBOARD OWNER
|--------------------------------------------------------------------------
*/

public function dashboardOwner(Request $request)
{

$mulai=
$request->mulai
?? now()
->subDays(6)
->format('Y-m-d');


$sampai=
$request->sampai
?? now()
->format('Y-m-d');


if(
\Carbon\Carbon::parse($mulai)
->diffInDays($sampai)
>30
){
return back()
->with(
'error',
'Maksimal 30 hari'
);
}

/* hari ini */
$today=
now()->toDateString();


$omzetHari=
Transaksi::whereDate(
'created_at',
$today
)->sum('total');


$profitHari=
DetailTransaksi::whereHas(
'transaksi',
function($q) use($today){

$q->whereDate(
'created_at',
$today
);

}
)->sum('profit');


$trxHari=
Transaksi::whereDate(
'created_at',
$today
)->count();


$stokMenipis=
Stok::where(
'qty',
'<=',
2
)->count();



/* grafik filter tanggal */

$labels=[];
$sales=[];

$start=
\Carbon\Carbon::parse($mulai);

$end=
\Carbon\Carbon::parse($sampai);


while(
$start <= $end
){

$labels[]=
$start->format('d M');

$sales[]=
Transaksi::whereDate(
'created_at',
$start
)->sum('total');


$start->addDay();

}



/* profit 6 bulan */
$bulan=[];
$profitBulanan=[];

for($i=5;$i>=0;$i--){

$b=
now()
->subMonths($i);

$bulan[]=
$b->format('M');


$profitBulanan[]=
DetailTransaksi::whereHas(
'transaksi',
function($q)
use($b){

$q->whereMonth(
'created_at',
$b->month
)
->whereYear(
'created_at',
$b->year
);

}
)->sum('profit');

}



/* produk laris */
$produkLaris=
DetailTransaksi::selectRaw(
'stok_id,
SUM(qty) total_terjual'
)
->with('stok.produk')
->groupBy('stok_id')
->orderByDesc('total_terjual')
->limit(5)
->get();


return view(
'owner.dashboard',
compact(
'omzetHari',
'profitHari',
'trxHari',
'stokMenipis',
'labels',
'sales',
'bulan',
'profitBulanan',
'produkLaris',
'mulai',
'sampai'
)
);

}

}