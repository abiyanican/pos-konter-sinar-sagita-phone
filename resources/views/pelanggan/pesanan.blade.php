<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Pesanan Saya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<style>

body{

background:#f4f7fb;

font-family:
'Segoe UI',sans-serif;

}



/* HEADER */

.page-title{

font-weight:700;
font-size:32px;

margin-bottom:5px;

}


.page-subtitle{

color:#6b7280;

font-size:15px;

}



/* BUTTON */

.back-btn{

border-radius:14px;

padding:10px 18px;

font-weight:600;

}



/* CARD */

.card{

border:none;

border-radius:22px;

box-shadow:
0 10px 35px rgba(0,0,0,.06);

}



/* TABLE */

.table{

white-space:nowrap;

}


.table th{

background:#111827 !important;

color:white;

vertical-align:middle;

}


.table td{

vertical-align:middle;

}



/* BADGE */

.badge{

padding:8px 12px;

font-size:12px;

border-radius:10px;

}



/* DATATABLE */

.dataTables_length{
margin-bottom:20px;
}

.dataTables_filter{
margin-bottom:20px;
}

.dataTables_filter input{

border-radius:12px !important;

padding:8px 12px !important;

}



/* MOBILE */

@media(max-width:768px){

.page-title{

font-size:24px;

}

.table td,
.table th{

font-size:13px;

}

.btn{

font-size:12px;

padding:6px 10px;

}

.dataTables_filter{

text-align:left !important;

}

.dataTables_filter input{

width:100% !important;

margin-top:10px;

}

}

</style>

</head>

<body>

<div class="container-fluid py-4 px-lg-5 px-3">


<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

<div>

<h2 class="page-title">
Pesanan Saya
</h2>

<p class="page-subtitle">
Riwayat seluruh pesanan pelanggan
</p>

</div>


<a href="{{ route('shop.index') }}"
class="btn btn-dark back-btn">

← Kembali Belanja

</a>

</div>





@if($pesanan->count() < 1)

<div class="alert alert-info rounded-4 shadow-sm border-0">

Belum ada pesanan

</div>

@endif






<div class="row g-4 mb-4">


<div class="col-12 col-md-6">

<div class="card">

<div class="card-body">

<h6 class="text-muted">
Total Pesanan
</h6>

<h2 class="fw-bold">
{{$pesanan->count()}}
</h2>

</div>

</div>

</div>





<div class="col-12 col-md-6">

<div class="card">

<div class="card-body">

<h6 class="text-muted">
Pesanan Lunas
</h6>

<h2 class="fw-bold text-success">

{{$pesanan->where('status_pembayaran','lunas')->count()}}

</h2>

</div>

</div>

</div>


</div>







<div class="card">

<div class="card-body">


<div class="table-responsive">


<table
id="pesananTable"
class="table table-striped table-bordered align-middle">

<thead>

<tr>

<th width="60">
No
</th>

<th>
Kode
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

<th>
Pengambilan
</th>

<th>
Tanggal
</th>

<th width="180">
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

@elseif($item->status_pembayaran == 'expired')

<span class="badge bg-secondary">
Expired
</span>

@else

<span class="badge bg-danger">
Gagal
</span>

@endif

</td>





<td>

@if($item->status_pesanan == 'diproses')

<span class="badge bg-primary">
Diproses
</span>

@elseif($item->status_pesanan == 'dikirim')

<span class="badge bg-info">
Dikirim
</span>

@elseif($item->status_pesanan == 'selesai')

<span class="badge bg-success">
Selesai
</span>

@else

<span class="badge bg-dark">
{{ $item->status_pesanan }}
</span>

@endif

</td>





<td>

{{ $item->metode_pengambilan }}

</td>





<td>

{{ $item->created_at->format('d M Y') }}

</td>





<td>

<div class="d-flex gap-2 flex-wrap">


{{-- pending --}}
@if($item->status_pembayaran == 'pending')

<a href="{{ route(
    'pelanggan.payment',
    $item->id
) }}"
class="btn btn-warning btn-sm">

Bayar

</a>

@endif



{{-- detail tetap ada --}}
<a href="{{ route(
'pelanggan.pesanan.detail',
$item->id
) }}"
class="btn btn-dark btn-sm">

Detail

</a>

<a
href="{{ route('pelanggan.invoice',$item->id) }}"
target="_blank"
class="btn btn-primary btn-sm">

Invoice

</a>

{{-- expired --}}
@if(

$item->status_pembayaran == 'expired'

||

$item->status_pembayaran == 'gagal'

)

<button
class="btn btn-secondary btn-sm"
disabled>

Kadaluarsa

</button>

@endif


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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>

$(function(){

let t =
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

order:[[6,'desc']]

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

</body>
</html>