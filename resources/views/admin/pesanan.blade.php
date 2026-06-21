@extends('layouts.app')

@section('content')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">


@if(auth()->user()->role == 'owner')

@include('layouts.sidebar-owner')

@else

@include('layouts.sidebar-admin')

@endif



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

/* datatables */
.dataTables_length{
margin-bottom:20px;
display:flex;
align-items:center;
}

.dataTables_length label{
display:flex;
align-items:center;
gap:10px;
font-weight:600;
flex-wrap:wrap;
}

.dataTables_length select{
min-width:90px !important;
padding-left:12px;
padding-right:38px !important;
border-radius:10px;
}

.dataTables_filter{
margin-bottom:20px;
display:flex;
justify-content:end;
}

.dataTables_filter label{
display:flex;
align-items:center;
gap:10px;
font-weight:600;
flex-wrap:wrap;
}

.dataTables_filter input{
border-radius:10px !important;
padding:8px 12px !important;
margin-left:0 !important;
min-width:220px;
}

table.dataTable{
margin-top:15px !important;
}

.dataTables_wrapper
.dataTables_paginate
.paginate_button{
border-radius:8px;
margin:2px;
}

.dataTables_wrapper
.dataTables_info{
padding-top:18px;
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
}

.btn{
font-size:12px;
padding:6px 10px;
}

.dataTables_filter{
justify-content:start;
}

.dataTables_filter label{
width:100%;
}

.dataTables_filter input{
width:100% !important;
min-width:100%;
}

}

</style>





<div class="content">


<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

<div>

<h2 class="fw-bold">
Data Pesanan
</h2>

<p class="text-muted">
Kelola Pesanan Pelanggan
</p>

</div>

</div>







<div class="row g-4 mb-4">


<div class="col-12 col-md-6">

<div class="card">
<div class="card-body">

<h6>Total Pesanan</h6>

<h3>
{{$pesanan->count()}}
</h3>

</div>
</div>

</div>





<div class="col-12 col-md-6">

<div class="card">
<div class="card-body">

<h6>Pesanan Lunas</h6>

<h3>

{{$pesanan->where('status_pembayaran','lunas')->count()}}

</h3>

</div>
</div>

</div>


</div>








<div class="card">

<div class="card-body">

<h5 class="mb-4">
Daftar Pesanan
</h5>

<div class="table-responsive">


<table
id="pesananTable"
class="table table-striped table-bordered align-middle">

<thead class="table-dark">

<tr>

<th width="60">
No
</th>

<th>
Kode
</th>

<th>
Nama
</th>

<th>
Total
</th>

<th>
Pembayaran
</th>

<th>
Status
</th>

<th width="240">
Aksi
</th>

</tr>

</thead>



<tbody>

@foreach($pesanan as $item)

<tr>

<td></td>


<td>

<b>
{{ $item->kode_pesanan }}
</b>

</td>



<td>
{{ $item->nama_penerima }}
</td>



<td>

Rp
{{ number_format($item->total) }}

</td>




<td>

@if($item->status_pembayaran == 'lunas')

<span class="badge bg-success">
Lunas
</span>

@elseif($item->status_pembayaran == 'pending')

<span class="badge bg-warning text-dark">
Pending
</span>

@else

<span class="badge bg-danger">
Gagal
</span>

@endif

</td>





<td>

@if($item->status_pesanan == 'diproses')

<span class="badge bg-warning text-dark">
Diproses
</span>

@elseif($item->status_pesanan == 'dikirim')

<span class="badge bg-primary">
Dikirim
</span>

@elseif($item->status_pesanan == 'selesai')

<span class="badge bg-success">
Selesai
</span>

@elseif($item->status_pesanan == 'dibatalkan')

<span class="badge bg-danger">
Dibatalkan
</span>

@else

<span class="badge bg-dark">
{{ $item->status_pesanan }}
</span>

@endif

</td>





<td>

<div class="d-flex gap-2 flex-wrap">

<button
class="btn btn-dark btn-sm"
data-bs-toggle="modal"
data-bs-target="#modal{{ $item->id }}">

Detail

</button>


<a
href="{{ route('admin.invoice', $item->id) }}"
target="_blank"
class="btn btn-primary btn-sm">

Invoice

</a>


<a
href="{{ route('admin.invoice.thermal', $item->id) }}"
target="_blank"
class="btn btn-success btn-sm">

Thermal

</a>

</div>

</td>

</tr>







<!-- MODAL -->

<div
class="modal fade"
id="modal{{ $item->id }}"
tabindex="-1">

<div class="modal-dialog modal-lg">

<div class="modal-content border-0">

<div class="modal-header">

<h5 class="modal-title">
Detail Pesanan
</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">

</button>

</div>






<div class="modal-body">


<div class="row g-3 mb-3">


<div class="col-md-6">

<label class="fw-bold">
Kode Pesanan
</label>

<div>
{{ $item->kode_pesanan }}
</div>

</div>




<div class="col-md-6">

<label class="fw-bold">
Nama Penerima
</label>

<div>
{{ $item->nama_penerima }}
</div>

</div>




<div class="col-md-6">

<label class="fw-bold">
No HP
</label>

<div>
{{ $item->no_hp }}
</div>

</div>




<div class="col-md-6">

<label class="fw-bold">
Metode
</label>

<div>
{{ $item->metode_pengambilan }}
</div>

</div>




<div class="col-12">

<label class="fw-bold">
Alamat
</label>

<div>
{{ $item->alamat }}
</div>

</div>


</div>


<hr>






<form
action="{{ route('admin.pesanan.update', $item->id) }}"
method="POST">

@csrf



<div class="mb-3">

<label class="form-label">
Nomor Resi
</label>

<input
type="text"
name="nomor_resi"
class="form-control"
value="{{ $item->nomor_resi }}">

</div>






<div class="mb-3">

<label class="form-label">
Status Pesanan
</label>

<select
name="status_pesanan"
class="form-select">

<option value="diproses"
{{ $item->status_pesanan == 'diproses' ? 'selected' : '' }}>
Diproses
</option>

<option value="dikirim"
{{ $item->status_pesanan == 'dikirim' ? 'selected' : '' }}>
Dikirim
</option>

<option value="siap_diambil"
{{ $item->status_pesanan == 'siap_diambil' ? 'selected' : '' }}>
Siap Diambil
</option>

<option value="selesai"
{{ $item->status_pesanan == 'selesai' ? 'selected' : '' }}>
Selesai
</option>

<option value="dibatalkan"
{{ $item->status_pesanan == 'dibatalkan' ? 'selected' : '' }}>
Dibatalkan
</option>

</select>

</div>





<button class="btn btn-primary">

Update Pesanan

</button>

</form>


</div>

</div>

</div>

</div>


@endforeach

</tbody>

</table>

</div>

</div>

</div>





</div>





<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>

$(function(){

let t=
$('#pesananTable').DataTable({

pageLength:10,

lengthMenu:[
[10,25,50],
[10,25,50]
],

responsive:true,

columnDefs:[
{
searchable:false,
orderable:false,
targets:0
}
],

order:[[1,'asc']]

});



t.on(
'order.dt search.dt draw.dt',
function(){

let i=1;

t.cells(
null,
0,
{
search:'applied',
order:'applied'
}
).every(function(){

this.data(i++);

});

}
).draw();

});

</script>

@endsection