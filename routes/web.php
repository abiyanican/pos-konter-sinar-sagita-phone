<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PesananController;

/*
|--------------------------------------------------------------------------
| Welcome
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});


/*
|--------------------------------------------------------------------------
| Redirect Dashboard Berdasarkan Role
|--------------------------------------------------------------------------
*/

Route::get(
'/dashboard',
function(){

$user=auth()->user();

if($user->role=='owner'){
return redirect()
->route('owner.dashboard');
}

if($user->role=='admin'){
return redirect()
->route('admin.dashboard');
}

return redirect()
->route('pelanggan.dashboard');

}
)->middleware([
'auth',
'status'
])->name('dashboard');





/*
|--------------------------------------------------------------------------
| OWNER ONLY
|--------------------------------------------------------------------------
*/

Route::middleware([
'auth',
'status',
'role:owner'
])->group(function(){


Route::get(
'/owner/dashboard',
[TransaksiController::class,'dashboardOwner']
)->name('owner.dashboard');



Route::get(
'/users',
[UserController::class,'index']
)->name('users.index');


Route::put(
'/users/{id}/role',
[UserController::class,'updateRole']
)->name('users.role');


Route::put(
'/users/{id}/status',
[UserController::class,'updateStatus']
)->name('users.status');



/* delete only owner */

Route::delete(
'/produk/{produk}',
[ProdukController::class,'destroy']
)->name('produk.destroy');


Route::delete(
'/stok/{stok}',
[StokController::class,'destroy']
)->name('stok.destroy');


});







/*
|--------------------------------------------------------------------------
| OWNER + ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware([
'auth',
'status',
'role:owner,admin'
])->group(function(){

Route::get(
    '/admin/pesanan',
    [PesananController::class,
    'adminIndex']
)->name('admin.pesanan');

Route::post(
    '/admin/pesanan/{id}',
    [PesananController::class,
    'updateResi']
)->name('admin.pesanan.update');

Route::get(
    '/admin/invoice/{id}',
    [PesananController::class,
    'invoice']
)->name('admin.invoice');

Route::get(
    '/admin/invoice-thermal/{id}',
    [PesananController::class,
    'invoiceThermal']
)->name('admin.invoice.thermal');

/*
|--------------------------------------------------------------------------
| PRODUK
|--------------------------------------------------------------------------
*/

Route::get(
'/produk',
[ProdukController::class,'index']
)->name('produk.index');


Route::get(
'/produk/create',
[ProdukController::class,'create']
)->name('produk.create');


Route::post(
'/produk',
[ProdukController::class,'store']
)->name('produk.store');


Route::get(
'/produk/{produk}/edit',
[ProdukController::class,'edit']
)->name('produk.edit');


Route::put(
'/produk/{produk}',
[ProdukController::class,'update']
)->name('produk.update');





/*
|--------------------------------------------------------------------------
| STOK
|--------------------------------------------------------------------------
*/

Route::get(
'/stok',
[StokController::class,'index']
)->name('stok.index');


Route::get(
'/stok/create',
[StokController::class,'create']
)->name('stok.create');


Route::post(
'/stok',
[StokController::class,'store']
)->name('stok.store');


Route::get(
'/stok/{stok}/edit',
[StokController::class,'edit']
)->name('stok.edit');


Route::put(
'/stok/{stok}',
[StokController::class,'update']
)->name('stok.update');


Route::get(
'/stok/{id}/restock',
[StokController::class,'restock']
)->name('stok.restock');






/*
|--------------------------------------------------------------------------
| POS
|--------------------------------------------------------------------------
*/

Route::get(
'/pos',
[TransaksiController::class,'index']
)->name('pos.index');


Route::post(
'/pos/add',
[TransaksiController::class,'add']
)->name('pos.add');


Route::post(
'/pos/update',
[TransaksiController::class,'update']
)->name('pos.update');


Route::post(
'/pos/delete',
[TransaksiController::class,'delete']
)->name('pos.delete');


Route::get(
'/pos/review',
[TransaksiController::class,'review']
)->name('pos.review');


Route::post(
'/pos/final-checkout',
[TransaksiController::class,'finalCheckout']
)->name('pos.final');






/*
|--------------------------------------------------------------------------
| Invoice / Struk
|--------------------------------------------------------------------------
*/

Route::get(
'/transaksi/struk/{id}',
[TransaksiController::class,'struk']
)->name('transaksi.struk');


Route::get(
'/transaksi/{id}/detail',
[TransaksiController::class,'detail']
)->name('transaksi.detail');





/*
|--------------------------------------------------------------------------
| Laporan
|--------------------------------------------------------------------------
*/

Route::get(
'/laporan',
[TransaksiController::class,'laporan']
)->name('laporan.index');


Route::get(
'/laporan/print',
[TransaksiController::class,'printLaporan']
)->name('laporan.print');


}); // END OWNER+ADMIN







/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

Route::middleware([
'auth',
'status',
'role:admin'
])->group(function(){

Route::get(

'/admin/dashboard',

function(){

$today =
now()->toDateString();


// transaksi hari ini
$transaksiHariIni =

\App\Models\Transaksi::whereDate(
'created_at',
$today
)->count();


// total stok
$totalStok =

\App\Models\Stok::sum('qty');


// aktivitas terbaru
$aktivitas =

\App\Models\Transaksi::with(
'detail.stok.produk'
)

->latest()

->take(5)

->get();


return view(

'admin.dashboard',

compact(

'transaksiHariIni',
'totalStok',
'aktivitas'

)

);

}

)->name(
'admin.dashboard'
);
});








/*
|--------------------------------------------------------------------------
| PELANGGAN
|--------------------------------------------------------------------------
*/

Route::middleware([
'auth',
'status',
'role:pelanggan'
])->group(function(){

Route::get(
'/pelanggan/dashboard',
function(){

return view(
'pelanggan.dashboard'
);

}
)->name(
'pelanggan.dashboard'
);

});

Route::get(
'/shop',
[StokController::class,'shop']
)->name('shop.index');

Route::get(
'/shop/{id}',
[StokController::class,'detailShop']
)->name('shop.detail');

Route::post(
'/cart/add/{id}',
[StokController::class,'addToCart']
)->name('cart.add');


Route::get(
'/cart',
[StokController::class,'cart']
)->name('cart.index');

Route::post(
'/cart/delete/{id}',
[StokController::class,'deleteCart']
)->name('cart.delete');

Route::post(
'/cart/update/{id}',
[StokController::class,'updateCart']
)->name('cart.update');

/*
|--------------------------------------------------------------------------
| PROFILE PELANGGAN
|--------------------------------------------------------------------------
*/

Route::get(
'/pelanggan/profile',
[PesananController::class,'profile']
)->name('pelanggan.profile');


Route::post(
'/pelanggan/profile',
[PesananController::class,'saveProfile']
)->name('pelanggan.profile.save');

/*
|--------------------------------------------------------------------------
| CHECKOUT PELANGGAN
|--------------------------------------------------------------------------
*/

Route::get(
'/checkout',
[PesananController::class,'checkout']
)->name('checkout.index');

Route::post(
'/checkout/store',
[PesananController::class,'store']
)->name('checkout.store');





/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware([
'auth',
'status'
])->group(function(){

Route::get(
'/profile',
[ProfileController::class,'edit']
)->name('profile.edit');


Route::patch(
'/profile',
[ProfileController::class,'update']
);


Route::delete(
'/profile',
[ProfileController::class,'destroy']
);

});

/*
|--------------------------------------------------------------------------
| Midtrans Callback
|--------------------------------------------------------------------------*/   

Route::post(
    '/midtrans/callback',
    [PesananController::class, 'callback']
);

/*
|--------------------------------------------------------------------------
| Pesanan Saya
|--------------------------------------------------------------------------*/

Route::get(
    '/pelanggan/pesanan',
    [PesananController::class, 'index']
)->name('pelanggan.pesanan');

Route::get(
    '/pelanggan/pesanan/{id}',
    [PesananController::class, 'detail']
)->name('pelanggan.pesanan.detail');

Route::get(

'/payment/{id}',

[PesananController::class,'payment']

)->name('pelanggan.payment');

Route::get(
'/pelanggan/invoice/{id}',
[PesananController::class,'invoicePelanggan']
)->name('pelanggan.invoice');

require __DIR__.'/auth.php';
