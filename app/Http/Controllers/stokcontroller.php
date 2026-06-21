<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use App\Models\Produk;
use Illuminate\Http\Request;
use App\Models\DetailTransaksi;
use App\Models\DetailPesanan;

class StokController extends Controller
{

/*
|--------------------------------------------------------------------------
| DAFTAR STOK
|--------------------------------------------------------------------------
*/
public function index()
{
    $stok = Stok::with('produk')->latest()->get();

    if(auth()->user()->role == 'admin'){
        return view('admin.stok.index', compact('stok'));
    }

    return view('stok.index', compact('stok'));
}


/*
|--------------------------------------------------------------------------
| FORM TAMBAH STOK
|--------------------------------------------------------------------------
*/
public function create()
{
    $produk = Produk::all();

    if(auth()->user()->role == 'admin'){
        return view('admin.stok.create', compact('produk'));
    }

    return view('stok.create', compact('produk'));
}



/*
|--------------------------------------------------------------------------
| SIMPAN STOK BARU
|--------------------------------------------------------------------------
*/
public function store(Request $request)
{

$request->validate([

'produk_id'=>'required',

'ram'=>'nullable',

'storage'=>'nullable',

'warna'=>'nullable',

'foto'=>'nullable|image',

'jenis_barang'=>'required',

'imei'=>'nullable',

'kelengkapan'=>'nullable',

'harga_beli'=>'required',

'harga_jual'=>'required',

'qty'=>'required',

'sumber'=>'required'

]);



$foto=null;

if(
$request->hasFile('foto')
){
$foto=$request
->file('foto')
->store(
'stok',
'public'
);
}



$produk=
Produk::findOrFail(
$request->produk_id
);



// LABEL
$brand=
strtoupper(
substr(
$produk->brand,
0,
3
)
);


$model=
strtoupper(
preg_replace(
'/[^A-Za-z0-9]/',
'',
substr(
$produk->nama,
0,
4
)
)
);


$type=
$request->jenis_barang
=='second'
?'S'
:'N';



$nomor=
Stok::count()+1;


$kode=
$brand.'-'.
$model.'-'.
$type.
str_pad(
$nomor,
2,
'0',
STR_PAD_LEFT
);




Stok::create([

'produk_id'=>$request->produk_id,

'kode_label'=>$kode,

'ram'=>$request->ram,

'storage'=>$request->storage,

'warna'=>$request->warna,

'foto'=>$foto,

'jenis_barang'=>$request->jenis_barang,

'imei'=>$request->imei,

'kelengkapan'=>$request->kelengkapan,

'harga_beli'=>$request->harga_beli,

'harga_jual'=>$request->harga_jual,

'qty'=>$request->qty,

'status'=>'ready',

'sumber'=>$request->sumber

]);


return redirect()
->route('stok.index')
->with(
'success',
'stok ditambah'
);

}


/*|--------------------------------------------------------------------------
| STOK EDIT   
|--------------------------------------------------------------------------
*/
public function edit(Stok $stok)
{
    $produk = Produk::all();

    if(auth()->user()->role == 'admin'){
        return view('admin.stok.edit', compact('stok','produk'));
    }

    return view('stok.edit', compact('stok','produk'));
}



/*
|--------------------------------------------------------------------------
| UPDATE DATA STOK
|--------------------------------------------------------------------------
*/
public function update(Request $request,$id){

$stok=
Stok::findOrFail($id);


$request->validate([

'harga_beli'=>'required|numeric',

'harga_jual'=>'required|numeric',

'qty'=>'required|numeric|min:0',

'imei'=>'nullable'

]);


/*
qty:
- boleh koreksi
- boleh tambah stok
- kalau 0 otomatis sold
*/

$status=
$request->qty > 0
? 'ready'
: 'sold';


$stok->update([

'harga_beli'=>
$request->harga_beli,

'harga_jual'=>
$request->harga_jual,

'qty'=>
$request->qty,

'imei'=>
$request->imei
?? $stok->imei,

'status'=>
$status

]);


return redirect()
->route('stok.index')
->with(
'success',
'Stok berhasil diupdate'
);

}
/*
|--------------------------------------------------------------------------
| FORM RESTOCK STOK HABIS
|--------------------------------------------------------------------------
*/
public function restock($id)
{
    $stok = Stok::findOrFail($id);

    if(auth()->user()->role == 'admin'){
        return view('admin.stok.restock', compact('stok'));
    }

    return view('stok.restock', compact('stok'));
}

/*
|--------------------------------------------------------------------------
| HAPUS STOK
|--------------------------------------------------------------------------
*/
public function destroy($id)
{

    $stok = Stok::findOrFail($id);

    // cek apakah stok sudah pernah dipakai transaksi
    if(
        \App\Models\DetailTransaksi::where(
            'stok_id',
            $id
        )->exists()
    ){

        return back()
        ->with(
            'error',
            'Stok tidak dapat dihapus karena sudah digunakan pada transaksi'
        );

    }

    // cek apakah stok sudah pernah dipakai pesanan online
    if(
        \App\Models\DetailPesanan::where(
            'stok_id',
            $id
        )->exists()
    ){

        return back()
        ->with(
            'error',
            'Stok tidak dapat dihapus karena sudah digunakan pada pesanan online'
        );

    }

    $stok->delete();

    return back()
    ->with(
        'success',
        'Stok berhasil dihapus'
    );

}

/*
|--------------------------------------------------------------------------
| PELANGGAN
|--------------------------------------------------------------------------
*/

public function shop(Request $request)
{
    $query = \App\Models\Stok::with('produk')
        ->where('status', 'ready');

    // Search
    if ($request->search) {

        $query->whereHas('produk', function($q) use ($request){

            $q->where('nama', 'like', '%' . $request->search . '%');

        });

    }

    // Harga minimum
    if ($request->min_price) {

        $query->where('harga_jual', '>=', $request->min_price);

    }

    // Harga maksimum
    if ($request->max_price) {

        $query->where('harga_jual', '<=', $request->max_price);

    }

    // Sort
    if ($request->sort == 'murah') {

        $query->orderBy('harga_jual', 'asc');

    } elseif ($request->sort == 'mahal') {

        $query->orderBy('harga_jual', 'desc');

    } else {

        $query->latest();

    }

    $stok = $query->get();

    return view('pelanggan.shop', compact('stok'));
}
/*
|--------------------------------------------------------------------------
| DETAIL PRODUK PELANGGAN
|--------------------------------------------------------------------------
*/
public function detailShop($id)
{
    $item = \App\Models\Stok::with('produk')
        ->where('status', 'ready')
        ->findOrFail($id);

    return view('pelanggan.detail', compact('item'));
}
/*
|--------------------------------------------------------------------------
| TAMBAH PRODUK KE KERANJANG
|--------------------------------------------------------------------------
*/
public function addToCart(Request $request,$id)
{
    $item = \App\Models\Stok::with('produk')
        ->ready()
        ->findOrFail($id);

    // qty
    $qty = $request->qty ?? 1;

    // validasi barang second
    if ($item->jenis_barang == 'second') {

        $qty = 1;

    }

    // ambil cart session
    $cart = session()->get('cart', []);

    // hitung total item cart
    $totalCart = 0;

    foreach($cart as $c){

        $totalCart += $c['qty'];

    }

    // jika barang sudah ada di cart
    if(isset($cart[$id])){

        $totalCart -= $cart[$id]['qty'];

    }

    // limit total checkout
    if(($totalCart + $qty) > 5){

        return back()->with(
            'error',
            'Maksimal checkout online adalah 5 item. Untuk pembelian lebih banyak silakan hubungi admin.'
        );

    }

    // validasi stok
    if ($qty > $item->qty) {

        return back()->with(
            'error',
            'Qty melebihi stok tersedia'
        );

    }

    // jika barang sudah ada
    if(isset($cart[$id])){

        $cart[$id]['qty'] += $qty;

        // batas stok
        if($cart[$id]['qty'] > $item->qty){

            $cart[$id]['qty'] = $item->qty;

        }

    } else {

        $cart[$id] = [

            'stok_id' => $item->id,

            'nama' => $item->produk->nama,

            'harga' => $item->harga_jual,

            'foto' => $item->foto,

            'ram' => $item->ram,

            'storage' => $item->storage,

            'warna' => $item->warna,

            'jenis_barang' => $item->jenis_barang,

            'qty' => $qty

        ];

    }

    session()->put('cart', $cart);

    return redirect()
        ->route('cart.index')
        ->with(
            'success',
            'Produk berhasil ditambahkan ke keranjang'
        );
}
/*
|--------------------------------------------------------------------------
| HALAMAN KERANJANG
|--------------------------------------------------------------------------
*/
public function cart()
{
    $cart = session()->get('cart', []);

    return view(
        'pelanggan.cart',
        compact('cart')
    );
}
/*
|--------------------------------------------------------------------------
| HAPUS PRODUK DARI KERANJANG
|--------------------------------------------------------------------------
*/
public function deleteCart($id)
{
    $cart = session()->get('cart', []);

    if(isset($cart[$id])){

        unset($cart[$id]);

        session()->put('cart', $cart);

    }

    return redirect()
        ->route('cart.index')
        ->with(
            'success',
            'Produk berhasil dihapus dari keranjang'
        );
}
/*
|--------------------------------------------------------------------------
| UPDATE JUMLAH PRODUK DI KERANJANG
|--------------------------------------------------------------------------
*/
public function updateCart(Request $request,$id)
{
    $cart = session()->get('cart', []);

    if(isset($cart[$id])){

        $stok = \App\Models\Stok::findOrFail($id);

        $action = $request->action;

        $qty = $cart[$id]['qty'];

        // tambah qty
        if($action == 'plus'){

            $qty++;

        }

        // kurang qty
        if($action == 'minus'){

            $qty--;

        }

        // second max 1
        if($stok->jenis_barang == 'second'){

            $qty = 1;

        }

        // hitung total cart baru
        $totalCart = 0;

        foreach($cart as $key => $c){

            if($key != $id){

                $totalCart += $c['qty'];

            }

        }

        // limit total item cart
        if(($totalCart + $qty) > 5){

            return back()->with(
                'error',
                'Maksimal total checkout online adalah 5 item.'
            );

        }

        // minimal 1
        if($qty < 1){

            $qty = 1;

        }

        // stok maksimal
        if($qty > $stok->qty){

            $qty = $stok->qty;

        }

        $cart[$id]['qty'] = $qty;

        session()->put('cart', $cart);

    }

    return redirect()->route('cart.index');
}

}