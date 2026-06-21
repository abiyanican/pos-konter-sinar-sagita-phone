@extends('layouts.app')

@section('content')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">


@include('layouts.sidebar-admin')

<style>

body{
background:#f4f7fb;
}

.content{

margin-left:260px;
width:calc(100% - 260px);

padding:30px;

transition:.3s;

}

/* TABLET */
@media(max-width:992px){

.content{

margin-left:0 !important;

width:100% !important;

padding:
80px 15px 20px 15px !important;

}

}

/* HP */
@media(max-width:576px){

.content{

padding:
75px 10px 20px 10px !important;

}

}

.card{
border:none;
border-radius:22px;
box-shadow:
0 12px 35px rgba(0,0,0,.06);
}

@media(max-width:768px){

.content{
margin-left:0;
width:100%;
padding:20px;
}

}

</style>


<div class="content">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow-lg border-0 rounded-4 overflow-hidden">


<div class="bg-primary text-white p-4">

<h3 class="mb-1">
🔄 Restock Barang
</h3>

<p class="mb-0">
Tambah batch stok dari data barang sebelumnya
</p>

</div>



<div class="card-body p-5">

<form
action="{{route('stok.store')}}"
method="POST">

@csrf


<input
type="hidden"
name="produk_id"
value="{{$stok->produk_id}}">


<input
type="hidden"
name="ram"
value="{{$stok->ram}}">

<input
type="hidden"
name="storage"
value="{{$stok->storage}}">

<input
type="hidden"
name="warna"
value="{{$stok->warna}}">

<input
type="hidden"
name="jenis_barang"
value="{{$stok->jenis_barang}}">

<input
type="hidden"
name="kelengkapan"
value="{{$stok->kelengkapan}}">



<div class="card bg-light border-0 mb-4">

<div class="card-body">

<h5 class="mb-3">
Informasi Barang
</h5>

<div class="row">

<div class="col-md-6 mb-3">

<label class="fw-bold">
Produk
</label>

<input
value="{{$stok->produk->brand}} {{$stok->produk->nama}}"
class="form-control"
readonly>

</div>


<div class="col-md-6 mb-3">

<label class="fw-bold">
Jenis Barang
</label>

<input
value="{{$stok->jenis_barang}}"
class="form-control"
readonly>

</div>


<div class="col-md-4 mb-3">

<label class="fw-bold">
RAM
</label>

<input
value="{{$stok->ram}}"
class="form-control"
readonly>

</div>


<div class="col-md-4 mb-3">

<label class="fw-bold">
Storage
</label>

<input
value="{{$stok->storage}}"
class="form-control"
readonly>

</div>


<div class="col-md-4 mb-3">

<label class="fw-bold">
Warna
</label>

<input
value="{{$stok->warna}}"
class="form-control"
readonly>

</div>

</div>

</div>

</div>




<h5 class="mb-3">
Data Restock
</h5>


<div class="row">


<div class="col-md-6 mb-4">

<label class="fw-bold">
Harga Beli
</label>

<input
type="number"
name="harga_beli"
value="{{$stok->harga_beli}}"
class="form-control"
required>

</div>



<div class="col-md-6 mb-4">

<label class="fw-bold">
Harga Jual
</label>

<input
type="number"
name="harga_jual"
value="{{$stok->harga_jual}}"
class="form-control"
required>

</div>




<div class="col-md-6 mb-4">

<label class="fw-bold">
Diperoleh Dari
</label>

<select
name="sumber"
class="form-select">

<option
value="supplier"
{{$stok->sumber=='supplier'
?'selected':''}}>
Supplier
</option>


<option
value="pelanggan"
{{$stok->sumber=='pelanggan'
?'selected':''}}>
Pelanggan
</option>

</select>

</div>





@if($stok->jenis_barang=='second')


<div class="col-md-6 mb-4">

<label class="fw-bold">
IMEI
</label>

<input
name="imei"
value="{{$stok->imei}}"
class="form-control"
readonly>

<small class="text-muted">
IMEI mengikuti unit second yang sama
</small>

</div>


<div class="col-md-12 mb-4">

<label class="fw-bold">
Qty
</label>

<input
value="1"
class="form-control"
readonly>

<input
type="hidden"
name="qty"
value="1">

</div>



@else



<input
type="hidden"
name="imei"
value="">


<div class="col-md-6 mb-4">

<label class="fw-bold">
Qty Restock
</label>

<input
type="number"
name="qty"
value="1"
min="1"
class="form-control">

</div>


@endif



</div>


<hr class="my-4">


<div class="d-flex gap-2">

<button
class="btn btn-success px-4">

Simpan Restock

</button>


<a
href="{{route('stok.index')}}"
class="btn btn-secondary px-4">

Kembali

</a>

</div>


</form>

</div>

</div>

</div>

</div>

</div>

@endsection