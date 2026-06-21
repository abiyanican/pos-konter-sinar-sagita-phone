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
border-radius:20px;
box-shadow:
0 10px 35px rgba(0,0,0,.05);
}

@media(max-width:768px){
.content{
margin-left:0;
padding:20px;
}
}

</style>

<div class="content">

<div class="row justify-content-center">

<div class="col-lg-10">

<div class="card shadow-lg border-0 rounded-4">

<div class="bg-dark text-white p-4">

<h3 class="mb-1">
Konfirmasi Transaksi
</h3>

<small>
Periksa pesanan sebelum pembayaran
</small>

</div>



<div class="card-body p-4">


<div class="row mb-4">

<div class="col-md-4">
<div class="card border-0 bg-light">
<div class="card-body">
Kasir
<br>
<b>{{auth()->user()->name}}</b>
</div>
</div>
</div>


<div class="col-md-4">
<div class="card border-0 bg-light">
<div class="card-body">
Tanggal
<br>
<b>{{date('d-m-Y H:i')}}</b>
</div>
</div>
</div>


<div class="col-md-4">
<div class="card border-0 bg-light">
<div class="card-body">
Jumlah Item
<br>
<b>{{count($cart)}}</b>
</div>
</div>
</div>

</div>




<form
action="{{route('pos.final')}}"
method="POST">

@csrf


<div class="table-responsive">

<table class="table table-bordered align-middle">

<thead class="table-dark">

<tr>

<th>Produk</th>
<th>Qty</th>
<th>Harga</th>
<th>Diskon</th>
<th>Subtotal</th>

</tr>

</thead>


<tbody>

@php
$grand=0;
@endphp


@foreach($cart as $id=>$item)

@php
$sub=
$item['harga']
*
$item['qty'];

$grand+=$sub;
@endphp


<tr>

<td>

<b>
{{$item['nama']}}
</b>

</td>


<td>
{{$item['qty']}}
</td>


<td>
Rp {{number_format($item['harga'])}}
</td>


<td>

<input
type="number"
name="diskon[{{$id}}]"
value="0"
class="form-control">


<small class="text-muted">

max :
Rp
{{number_format(
$item['harga']
-
$item['harga_beli']
)}}

</small>

</td>


<td>

Rp
{{number_format($sub)}}

</td>

</tr>

@endforeach


</tbody>

</table>

</div>




<div class="row mt-4">

<div class="col-md-6 ms-auto">

<div class="card bg-light border-0">

<div class="card-body">

<h5>
Ringkasan
</h5>

<hr>

<div class="d-flex justify-content-between">
<span>Total Awal</span>
<b>
Rp {{number_format($grand)}}
</b>
</div>

<div class="d-flex justify-content-between">
<span>Diskon</span>
<b>Akan dihitung</b>
</div>

<hr>

<div class="d-flex justify-content-between">

<h4>Total Bayar</h4>

<h4 class="text-success">
Rp {{number_format($grand)}}
</h4>

</div>


</div>

</div>

</div>

</div>




<div class="mt-4 d-flex gap-2">

<button
class="btn btn-success btn-lg">

Proses Pembayaran

</button>


<a
href="{{route('pos.index')}}"
class="btn btn-secondary btn-lg">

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