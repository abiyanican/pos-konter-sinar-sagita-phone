@extends('layouts.app')

@section('content')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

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

@media(max-width:768px){

.content{
margin-left:0;
padding:20px;
}

}

</style>



<div class="content">


<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">
Data Invoice
</h2>

<p class="text-muted">
Riwayat transaksi pelanggan
</p>

</div>

</div>





<div class="card p-4">

<div class="d-flex justify-content-between mb-4">

<h5>
Detail Penjualan
</h5>

<span class="badge bg-dark">
{{$transaksi->count()}} Invoice
</span>

</div>



<div class="table-responsive">

<table
id="invoiceTable"
class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Invoice</th>
<th>Tanggal</th>
<th>Total</th>
<th>Aksi</th>

</tr>

</thead>



<tbody>

@forelse($transaksi as $trx)

<tr>


<td>

<b>
{{$trx->kode_invoice}}
</b>

</td>



<td>

{{$trx->created_at
->format(
'd-m-Y H:i'
)}}

</td>




<td>

Rp
{{number_format(
$trx->total
)}}

</td>




<td>

<a
href="{{route(
'transaksi.detail',
$trx->id
)}}"
class="btn btn-dark btn-sm">

Detail

</a>


</td>


</tr>


@empty

<tr>

<td colspan="4"
class="text-center">

Belum ada transaksi

</td>

</tr>

@endforelse


</tbody>

</table>

</div>


</div>



</div>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script>

$(function(){

$('#invoiceTable').DataTable();

});

</script>

@endsection