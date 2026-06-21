@extends('layouts.app')

@section('content')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

@include('layouts.sidebar-owner')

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



/* TABLET & HP */

@media(max-width:992px){

.content{

margin-left:0 !important;

width:100% !important;

padding:
80px 15px 20px 15px !important;

}

}



/* HP KECIL */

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

<div class="card shadow border-0 rounded-4">

<div class="card-header bg-dark text-white p-4">

<h3>
Detail Invoice
</h3>

<small>
{{$trx->kode_invoice}}
</small>

</div>



<div class="card-body p-4">


<div class="row mb-4">

<div class="col-md-4">
<b>Tanggal</b>

<br>

{{$trx->created_at->format(
'd-m-Y H:i'
)}}

</div>


<div class="col-md-4">
<b>Kasir</b>

<br>

{{auth()->user()->name}}

</div>


<div class="col-md-4">
<b>Total</b>

<br>

Rp
{{number_format(
$trx->total
)}}

</div>

</div>




<table class="table table-bordered">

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

@foreach($trx->detail as $d)

<tr>

<td>

{{$d->stok->produk->brand}}
{{$d->stok->produk->nama}}

<br>

<small>
{{$d->stok->ram}}
/
{{$d->stok->storage}}
</small>

</td>


<td>
{{$d->qty}}
</td>


<td>

Rp
{{number_format(
$d->stok->harga_jual
)}}

</td>


<td>

Rp

{{number_format(
$d->stok->harga_jual
-
$d->harga_jual
)}}

</td>


<td>

Rp
{{number_format(
$d->subtotal
)}}

</td>

</tr>

@endforeach


</tbody>

</table>



<div class="text-end mt-4">

<h4>

Total Bayar :

Rp
{{number_format(
$trx->total
)}}

</h4>

</div>



<a
href="{{route(
'transaksi.struk',
$trx->id
)}}"
class="btn btn-success">

Print Ulang Struk

</a>


<a
href="{{route('laporan.index')}}"
class="btn btn-secondary">

Kembali

</a>



</div>

</div>

</div>

</div>

</div>

@endsection