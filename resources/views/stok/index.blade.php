@extends('layouts.app')

@section('content')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">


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

.dataTables_length{
margin-bottom:20px;
}

.dataTables_length label{
display:flex;
align-items:center;
gap:10px;
font-weight:600;
}

.dataTables_length select{
width:80px !important;
padding-right:35px !important;
padding-left:12px;
border-radius:10px;
}

.dataTables_filter{
margin-bottom:20px;
}

table.dataTable{
margin-top:15px !important;
}

.table{
white-space:nowrap;
}

.table td,
.table th{
vertical-align:middle;
}

@media(max-width:768px){

.table td,
.table th{
font-size:13px;
}

.btn{
font-size:12px;
padding:6px 10px;
}

}

</style>



<div class="content">

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif


@if(session('error'))

<div class="alert alert-danger alert-dismissible fade show">

    {{ session('error') }}

    <button
        type="button"
        class="btn-close"
        data-bs-dismiss="alert">
    </button>

</div>

@endif


<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

<div>

<h2 class="fw-bold">
Manajemen Stok
</h2>

<small class="text-muted">
Data unit barang tersedia
</small>

</div>


<a
href="{{route('stok.create')}}"
class="btn btn-primary">

+ Tambah Stok

</a>

</div>




<div class="row g-4 mb-4">

<div class="col-12 col-md-4">

<div class="card shadow border-0">
<div class="card-body">

<h6>Total Unit</h6>

<h3>
{{$stok->count()}}
</h3>

</div>
</div>

</div>




<div class="col-12 col-md-4">

<div class="card shadow border-0">
<div class="card-body">

<h6>Tersedia</h6>

<h3>
{{$stok->where('qty','>',0)->count()}}
</h3>

</div>
</div>

</div>




<div class="col-12 col-md-4">

<div class="card shadow border-0">
<div class="card-body">

<h6>Habis</h6>

<h3>
{{$stok->where('qty',0)->count()}}
</h3>

</div>
</div>

</div>


</div>




<div class="card shadow border-0">

<div class="card-body">

<div class="table-responsive">

<table
id="stokTable"
class="table table-striped table-bordered align-middle">

<thead class="table-dark">

<tr>

<th>Label</th>
<th>Produk</th>
<th>Jenis</th>
<th>IMEI</th>
<th>Harga</th>
<th>Qty</th>
<th>Status</th>

<th width="220">
Aksi
</th>

</tr>

</thead>



<tbody>

@foreach($stok as $s)

<tr>

<td>
{{$s->kode_label}}
</td>


<td>
{{$s->produk->brand}}
{{$s->produk->nama}}
</td>



<td>

@if($s->jenis_barang=='baru')

<span class="badge bg-success">
Baru
</span>

@else

<span class="badge bg-warning">
Second
</span>

@endif

</td>



<td>
{{$s->imei ?: '-'}}
</td>


<td>
Rp {{$s->harga_jual_format}}
</td>



<td>

<span class="badge bg-primary">

{{$s->qty}}

Unit

</span>

</td>

<td>

@if($s->qty>0)

<span class="badge bg-success">

Tersedia

</span>

@else

<span class="badge bg-danger">

Habis

</span>

@endif

</td>



<td>

<div class="d-flex justify-content-center gap-2 flex-wrap">

<a
href="{{route(
'stok.edit',
$s->id
)}}"
class="btn btn-warning btn-sm">

Update

</a>



@if($s->qty==0)

<a
href="{{route(
'stok.restock',
$s->id
)}}"
class="btn btn-info btn-sm">

Restock

</a>

@endif



<form
action="{{route(
'stok.destroy',
$s->id
)}}"
method="POST">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('hapus?')">

Hapus

</button>

</form>

</div>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>



</div>



<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>


<script>

$(function(){

$('#stokTable').DataTable();

});

</script>

@endsection