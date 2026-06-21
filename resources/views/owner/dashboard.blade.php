<!DOCTYPE html>
<html>
<head>
<title>Dashboard Owner</title>

<meta name="viewport"
content="width=device-width, initial-scale=1">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
background:#f4f7fb;
margin:0;
font-family:Arial;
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
0 10px 35px rgba(0,0,0,.06);
}

.stat-box{
padding:25px;
}

.stat-number{
font-size:30px;
font-weight:700;
margin-top:8px;
}

.table td,
.table th{
vertical-align:middle;
}

</style>

</head>
<body>


@include('layouts.sidebar-owner')


<div class="content">


<div class="mb-4">

<h2 class="fw-bold">
Dashboard Owner
</h2>

<p class="text-muted">
Selamat datang
<b>{{auth()->user()->name}}</b>
</p>

</div>



@if(session('error'))
<div class="alert alert-danger">
{{session('error')}}
</div>
@endif




<!-- CARD STAT -->
<div class="row g-4 mb-4">


<div class="col-md-3">

<div class="card stat-box">

<h6>Omzet Hari Ini</h6>

<div class="stat-number text-primary">
Rp {{number_format($omzetHari)}}
</div>

</div>

</div>




<div class="col-md-3">

<div class="card stat-box">

<h6>Profit Hari Ini</h6>

<div class="stat-number text-success">
Rp {{number_format($profitHari)}}
</div>

</div>

</div>




<div class="col-md-3">

<div class="card stat-box">

<h6>Transaksi Hari Ini</h6>

<div class="stat-number">
{{$trxHari}}
</div>

</div>

</div>




<div class="col-md-3">

<div class="card stat-box">

<h6>Stok </h6>

<div class="stat-number text-danger">
{{$stokMenipis}}
</div>

</div>

</div>


</div>






<!-- FILTER -->
<div class="card p-4 mb-4">

<h5 class="mb-3">
Filter Grafik Penjualan
</h5>

<form method="GET">

<div class="row g-3">


<div class="col-md-4">

<label>Dari</label>

<input
type="date"
name="mulai"
value="{{$mulai}}"
class="form-control">

</div>



<div class="col-md-4">

<label>Sampai</label>

<input
type="date"
name="sampai"
value="{{$sampai}}"
class="form-control">

</div>



<div class="col-md-4 d-flex align-items-end">

<button
class="btn btn-primary w-100">

Filter Grafik

</button>

</div>


</div>

<small class="text-muted">
Maksimal 30 hari
</small>

</form>

</div>







<!-- CHART -->
<div class="row g-4">


<div class="col-lg-8">

<div class="card p-4">

<h5 class="mb-4">
Grafik Penjualan
</h5>

<canvas id="salesChart"></canvas>

</div>

</div>





<div class="col-lg-4">

<div class="card p-4">

<h5 class="mb-4">
Profit Bulanan
</h5>

<canvas id="profitChart"></canvas>

</div>

</div>


</div>








<!-- TOP PRODUK -->
<div class="card p-4 mt-4">

<div class="d-flex justify-content-between mb-3">

<h5>
Produk Paling Laku
</h5>

<span class="badge bg-primary">
Top Selling
</span>

</div>


<table class="table table-hover">

<thead class="table-light">

<tr>
<th>No</th>
<th>Produk</th>
<th>Terjual</th>
</tr>

</thead>


<tbody>

@forelse($produkLaris as $p)

<tr>

<td>
{{$loop->iteration}}
</td>


<td>

{{$p->stok->produk->brand}}
{{$p->stok->produk->nama}}

</td>


<td>

<span class="badge bg-success">
{{$p->total_terjual}}
</span>

</td>

</tr>


@empty

<tr>

<td colspan="3"
class="text-center text-muted">

Belum ada data penjualan

</td>

</tr>

@endforelse

</tbody>

</table>

</div>



</div>






<script>

new Chart(
document.getElementById(
'salesChart'
),
{
type:'line',

data:{
labels:
{!! json_encode($labels) !!},

datasets:[{
label:'Penjualan',

data:
{!! json_encode($sales) !!},

fill:false,
tension:.4
}]
}

}
);


new Chart(
document.getElementById(
'profitChart'
),
{
type:'bar',

data:{
labels:
{!! json_encode($bulan) !!},

datasets:[{
label:'Profit',

data:
{!! json_encode($profitBulanan) !!}
}]
}

}
);

</script>


</body>
</html>