<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use App\Models\Stok;

class ProdukController extends Controller
{

/*
|--------------------------------------------------------------------------
| INDEX
|--------------------------------------------------------------------------
*/

public function index()
{

$produk=
Produk::latest()
->get();


if(
auth()->user()->role=='admin'
){

return view(
'admin.produk.index',
compact('produk')
);

}


return view(
'produk.index',
compact('produk')
);

}





/*
|--------------------------------------------------------------------------
| CREATE
|--------------------------------------------------------------------------
*/

public function create()
{

if(
auth()->user()->role=='admin'
){

return view(
'admin.produk.create'
);

}


return view(
'produk.create'
);

}






/*
|--------------------------------------------------------------------------
| STORE
|--------------------------------------------------------------------------
*/

public function store(Request $request)
{

    $request->validate([

        'brand' => 'required',

        'nama' => 'required'

    ]);


    $cek = Produk::where(
        'brand',
        $request->brand
    )
    ->where(
        'nama',
        $request->nama
    )
    ->exists();


    if($cek){

        return back()
        ->withInput()
        ->with(
            'error',
            'Produk sudah tersedia'
        );

    }


    Produk::create([

        'brand' => $request->brand,

        'nama' => $request->nama

    ]);


    return redirect()
    ->route('produk.index')
    ->with(
        'success',
        'Produk berhasil ditambah'
    );

}







/*
|--------------------------------------------------------------------------
| EDIT
|--------------------------------------------------------------------------
*/

public function edit($id)
{

$produk=
Produk::findOrFail($id);



if(
auth()->user()->role=='admin'
){

return view(
'admin.produk.edit',
compact('produk')
);

}


return view(
'produk.edit',
compact('produk')
);

}








/*
|--------------------------------------------------------------------------
| UPDATE
|--------------------------------------------------------------------------
*/

public function update(
Request $request,
$id
){

$request->validate([

'brand'=>'required',

'nama'=>'required'

]);


$produk=
Produk::findOrFail($id);


$produk->update([

'brand'=>$request->brand,

'nama'=>$request->nama

]);


return redirect()
->route('produk.index')
->with(
'success',
'Produk diupdate'
);

}








/*
|--------------------------------------------------------------------------
| DELETE OWNER ONLY
|--------------------------------------------------------------------------
*/

public function destroy($id)
{

    if(
        auth()->user()->role != 'owner'
    ){

        return back()
        ->with(
            'error',
            'Akses ditolak'
        );

    }

    $produk = Produk::findOrFail($id);

    // cek apakah produk sudah dipakai di stok
    if(
        \App\Models\Stok::where(
            'produk_id',
            $id
        )->exists()
    ){

        return back()
        ->with(
            'error',
            'Produk tidak dapat dihapus karena sudah digunakan pada data stok'
        );

    }

    $produk->delete();

    return back()
    ->with(
        'success',
        'Produk berhasil dihapus'
    );

}


}