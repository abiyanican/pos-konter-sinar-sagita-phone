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
border-radius:18px;
box-shadow:
0 10px 35px rgba(0,0,0,.05);
}


/* tombol keranjang */
.cart-btn{

border:none;

background:
linear-gradient(
135deg,
#2563eb,
#1d4ed8
);

color:white;

padding:9px 18px;

border-radius:30px;

font-weight:600;

font-size:14px;

box-shadow:
0 6px 18px rgba(37,99,235,.35);

transition:.2s;

}


.cart-btn:hover{

transform:translateY(-2px);

box-shadow:
0 8px 22px rgba(37,99,235,.45);

}


.cart-btn:active{
transform:scale(.98);
}


/* tabel */
.table{
white-space:nowrap;
}

.table td,
.table th{
vertical-align:middle;
}


/* mobile */
@media(max-width:768px){

.table td,
.table th{
font-size:13px;
padding:10px 8px;
}

.cart-btn{
padding:7px 12px;
font-size:12px;
}

.btn{
font-size:12px;
}

}

</style>




<div class="content">


<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

<div>

<h2 class="fw-bold">
POS Transaksi
</h2>

<p class="text-muted">
Kasir Penjualan Konter HP
</p>

</div>

</div>



@if(session('success'))
<div class="alert alert-success">
{{session('success')}}
</div>
@endif


@if(session('error'))
<div class="alert alert-danger">
{{session('error')}}
</div>
@endif





<div class="row g-4">


<!-- LIST BARANG -->
<div class="col-12 col-lg-7">

<div class="card">

<div class="card-header bg-dark text-white p-3">

<div class="d-flex justify-content-between flex-wrap gap-2">

<h5 class="mb-0">
Daftar Barang Ready
</h5>

<span class="badge bg-primary">
{{$stok->count()}} Item
</span>

</div>

</div>



<div class="card-body">


<form
method="GET"
action="{{route('pos.index')}}"
class="mb-4">

<div class="input-group">

<span class="input-group-text">
🔍
</span>

<input
type="text"
name="search"
value="{{request('search')}}"
class="form-control"
placeholder="Cari Samsung, Poco, iPhone...">

<button
class="btn btn-primary">
Cari
</button>

<a
href="{{route('pos.index')}}"
class="btn btn-secondary">
Reset
</a>

</div>

</form>





<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">

<tr>

<th>No</th>
<th>Produk</th>
<th>IMEI</th>
<th>Qty</th>
<th>Harga</th>
<th>Aksi</th>

</tr>

</thead>


<tbody>

@forelse($stok as $no=>$item)

<tr>

<td>
{{$no+1}}
</td>



<td>

<b>
{{$item->produk->brand}}
{{$item->produk->nama}}
</b>

<br>

<small class="text-muted">
{{$item->ram}}
/
{{$item->storage}}
/
{{$item->warna}}
</small>


@if($item->jenis_barang=='second')

<br>

<span class="badge bg-warning text-dark">
Second
</span>

@endif

</td>




<td>

@if($item->jenis_barang=='second')

<span class="badge bg-dark">
{{$item->imei}}
</span>

@else

-

@endif

</td>




<td>

<span class="badge bg-success">
{{$item->qty}}
</span>

</td>




<td>

Rp
{{number_format(
$item->harga_jual
)}}

</td>




<td>

<form
action="{{route('pos.add')}}"
method="POST">

@csrf

<input
type="hidden"
name="stok_id"
value="{{$item->id}}">


@if($item->qty > 0)

<button
class="cart-btn">

🛒 Tambah

</button>

@else

<button
class="btn btn-secondary"
disabled>

Habis

</button>

@endif


</form>

</td>

</tr>



@empty

<tr>

<td colspan="6"
class="text-center text-muted">

Barang tidak ditemukan

</td>

</tr>

@endforelse


</tbody>

</table>

</div>

</div>

</div>

</div>







<!-- KERANJANG -->
<div class="col-12 col-lg-5">

<div class="card">

<div class="card-header bg-primary text-white p-3">

<h5 class="mb-0">
🛒 Keranjang
</h5>

</div>


<div class="card-body">


<div class="table-responsive">

<table class="table align-middle">

<tr>
<th>Barang</th>
<th>Qty</th>
<th>Sub</th>
<th></th>
</tr>



@php
$total=0;
@endphp



@forelse($cart as $id=>$item)

@php

$sub=
$item['harga']
*
$item['qty'];

$total+=$sub;

@endphp


<tr>

<td>

<b>
{{$item['nama']}}
</b>


@if(isset($item['jenis'])
&&
$item['jenis']=='second')

<br>

<small class="text-danger">
IMEI:
{{$item['imei']}}
</small>

@endif


<br>

<small class="text-muted">
Rp
{{number_format(
$item['harga']
)}}
</small>

</td>




<td>

<form
action="{{route('pos.update')}}"
method="POST">

@csrf

<input
type="hidden"
name="stok_id"
value="{{$id}}">


<input
type="number"
name="qty"
value="{{$item['qty']}}"
min="1"
class="form-control"
style="width:80px"
onchange="this.form.submit()">

</form>

</td>




<td>

Rp
{{number_format($sub)}}

</td>




<td>

<form
action="{{route('pos.delete')}}"
method="POST">

@csrf

<input
type="hidden"
name="stok_id"
value="{{$id}}">

<button
class="btn btn-danger btn-sm">

x

</button>

</form>

</td>


</tr>

@empty

<tr>

<td colspan="4"
class="text-center text-muted">

Keranjang kosong

</td>

</tr>

@endforelse


</table>

</div>



<hr>


<div class="d-flex justify-content-between mb-3 flex-wrap gap-2">

<h5>Total</h5>

<h4 class="text-primary">
Rp {{number_format($total)}}
</h4>

</div>



<a
href="{{route('pos.review')}}"
class="btn btn-success w-100 btn-lg">

Lanjut Checkout

</a>


</div>

</div>





<div class="card mt-4">

<div class="card-body">

<h6>
Ringkasan
</h6>

<p>
Item:
<b>{{count($cart)}}</b>
</p>

<p>
Estimasi:
<b>
Rp {{number_format($total)}}
</b>
</p>

</div>

</div>



</div>


</div>



</div>

@endsection