@extends('layouts.app')

@section('content')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<div class="container-fluid py-4">

<div class="row">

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


<div class="card shadow border-0 rounded-4">

<div class="card-header bg-warning p-4 text-dark">

<h3 class="mb-1">
Update / Koreksi Stok
</h3>

<small>
Edit harga, koreksi stok, tambah qty
</small>

</div>



<div class="card-body p-4">


@if($errors->any())

<div class="alert alert-danger">

@foreach($errors->all() as $e)
{{$e}} <br>
@endforeach

</div>

@endif



<div class="row g-4 mb-4">

<div class="col-md-6">

<div class="card bg-light border-0">
<div class="card-body">

<label class="fw-bold">
Kode Label
</label>

<input
value="{{$stok->kode_label}}"
class="form-control mt-2"
readonly>

</div>
</div>

</div>



<div class="col-md-6">

<div class="card bg-light border-0">
<div class="card-body">

<label class="fw-bold">
Produk
</label>

<input
value="{{$stok->produk->brand}} {{$stok->produk->nama}}"
class="form-control mt-2"
readonly>

</div>
</div>

</div>

</div>




<form
action="{{route('stok.update',$stok->id)}}"
method="POST">

@csrf
@method('PUT')


<div class="row g-4">

<div class="col-md-6">

<label>
Harga Beli
</label>

<input
type="number"
name="harga_beli"
value="{{$stok->harga_beli}}"
class="form-control">

</div>



<div class="col-md-6">

<label>
Harga Jual
</label>

<input
type="number"
name="harga_jual"
value="{{$stok->harga_jual}}"
class="form-control">

</div>



<div class="col-md-6">

<label>
Qty Sekarang
</label>

<input
type="number"
name="qty"
value="{{$stok->qty}}"
class="form-control">

<small class="text-muted">
contoh:
1 jadi 3 kalau tambah stok
</small>

</div>



@if($stok->jenis_barang=='second')

<div class="col-md-6">

<label>
IMEI
</label>

<input
name="imei"
value="{{$stok->imei}}"
class="form-control">

</div>

@endif


</div>



<hr class="my-4">



<div class="row g-3">


<div class="col-md-6">

<button
class="btn btn-success w-100">

💾 Update Stok

</button>

</div>



<div class="col-md-6">

<a
href="{{route('stok.index')}}"
class="btn btn-secondary w-100">

Kembali

</a>

</div>


</div>



</form>

</div>

</div>

</div>
</div>
</div>
</div>

@endsection