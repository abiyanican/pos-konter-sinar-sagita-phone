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

/* tombol tambah */
.add-btn{
padding:10px 18px;
font-size:14px;
font-weight:600;
border:none;
border-radius:12px;
white-space:nowrap;
box-shadow:
0 6px 16px rgba(13,110,253,.18);
transition:.2s;
}

.add-btn:hover{
transform:translateY(-2px);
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

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

<div>

<h2 class="fw-bold">
Data Produk
</h2>

<p class="text-muted">
Master Produk Konter
</p>

</div>


<a
href="{{route('produk.create')}}"
class="btn btn-primary add-btn">

➕ Tambah Produk

</a>

</div>






<div class="row g-4 mb-4">


<div class="col-12 col-md-6">

<div class="card">
<div class="card-body">

<h6>Total Produk</h6>

<h3>
{{$produk->count()}}
</h3>

</div>
</div>

</div>





<div class="col-12 col-md-6">

<div class="card">
<div class="card-body">

<h6>Total Brand</h6>

<h3>
{{$produk->pluck('brand')->unique()->count()}}
</h3>

</div>
</div>

</div>


</div>







<div class="card">

<div class="card-body">

<h5 class="mb-4">
Daftar Produk
</h5>

<div class="table-responsive">

<table
id="produkTable"
class="table table-striped table-bordered align-middle">

<thead class="table-dark">

<tr>

<th width="60">
No
</th>

<th>
Brand
</th>

<th>
Produk
</th>

<th width="180">
Aksi
</th>

</tr>

</thead>



<tbody>

@foreach($produk as $p)

<tr>

<td></td>



<td>

<span class="badge bg-primary">
{{$p->brand}}
</span>

</td>




<td>
{{$p->nama}}
</td>





<td>

<div class="d-flex gap-2 flex-wrap">

<a
href="{{route(
'produk.edit',
$p->id
)}}"
class="btn btn-warning btn-sm">

Edit

</a>




<form
action="{{route(
'produk.destroy',
$p->id
)}}"
method="POST">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm"
onclick="return confirm('hapus produk?')">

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

let t=
$('#produkTable').DataTable({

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