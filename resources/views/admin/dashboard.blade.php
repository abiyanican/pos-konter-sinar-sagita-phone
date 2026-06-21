<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<meta name="viewport"
content="width=device-width, initial-scale=1">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
background:#f4f7fb;
margin:0;
font-family:Arial,sans-serif;
overflow-x:hidden;
}


/* CONTENT */

.content{

margin-left:260px;

width:calc(100% - 260px);

padding:30px;

transition:.3s;

min-height:100vh;

}


/* TABLET */

@media(max-width:992px){

.content{

margin-left:0 !important;

width:100% !important;

padding:
85px 15px 20px 15px !important;

}

}


/* HP */

@media(max-width:576px){

.content{

padding:
80px 10px 20px 10px !important;

}

}


/* CARD */

.card{

border:none;

border-radius:22px;

box-shadow:
0 10px 35px rgba(0,0,0,.06);

}


/* STAT */

.stat-box{

padding:25px;

height:100%;

}

.stat-title{

font-size:15px;
color:#6b7280;

margin-bottom:10px;

}

.stat-number{

font-size:34px;
font-weight:700;

}


/* QUICK MENU */

.quick-btn{

display:block;

padding:22px;

border-radius:18px;

text-decoration:none;

font-weight:600;

color:white;

text-align:center;

transition:.2s;

font-size:16px;

}

.quick-btn:hover{

transform:translateY(-3px);

color:white;

}


.bg1{
background:linear-gradient(
135deg,#2563eb,#1d4ed8
);
}

.bg2{
background:linear-gradient(
135deg,#10b981,#059669
);
}

.bg3{
background:linear-gradient(
135deg,#f59e0b,#d97706
);
}

.bg4{
background:linear-gradient(
135deg,#ef4444,#dc2626
);
}


/* TABLE */

.table th{

white-space:nowrap;

}

.table td{

vertical-align:middle;

}


/* MOBILE TABLE */

.table-responsive{

overflow-x:auto;

}


/* REMINDER */

.reminder-list li{

margin-bottom:12px;

}

</style>

</head>

<body>

@include('layouts.sidebar-admin')



<div class="content">


<!-- HEADER -->

<div class="mb-4">

<h2 class="fw-bold">
Dashboard Admin
</h2>

<p class="text-muted">

Selamat datang
<b>{{auth()->user()->name}}</b>

</p>

</div>





<!-- STATISTIK -->

<div class="row g-4 mb-4">


<div class="col-12 col-md-6">

<div class="card stat-box">

<div class="stat-title">
Transaksi Hari Ini
</div>

<div class="stat-number text-primary">

{{$transaksiHariIni}}

</div>

</div>

</div>




<div class="col-12 col-md-6">

<div class="card stat-box">

<div class="stat-title">
Total Stok
</div>

<div class="stat-number text-success">

{{$totalStok}}

</div>

</div>

</div>


</div>







<!-- QUICK MENU -->

<div class="card p-4 mb-4">

<h5 class="mb-4">
Akses Cepat
</h5>


<div class="row g-4">


<div class="col-6 col-md-3">

<a
href="{{route('pos.index')}}"
class="quick-btn bg1">

💰 POS Kasir

</a>

</div>




<div class="col-6 col-md-3">

<a
href="{{route('stok.index')}}"
class="quick-btn bg2">

📱 Kelola Stok

</a>

</div>





<div class="col-6 col-md-3">

<a
href="{{route('produk.index')}}"
class="quick-btn bg3">

📦 Produk

</a>

</div>





<div class="col-6 col-md-3">

<a
href="{{route('laporan.index')}}"
class="quick-btn bg4">

🧾 Invoice

</a>

</div>


</div>

</div>








<!-- AKTIVITAS -->

<div class="card p-4 mb-4">

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

<h5 class="mb-0">
Aktivitas Terbaru
</h5>

<span class="badge bg-dark">

{{$aktivitas->count()}}
Aktivitas

</span>

</div>



<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>
Invoice
</th>

<th>
Produk
</th>

<th>
Total
</th>

<th>
Status
</th>

</tr>

</thead>



<tbody>

@foreach($aktivitas as $trx)

<tr>

<td>

<b>
{{$trx->kode_invoice}}
</b>

</td>



<td>

@foreach($trx->detail as $d)

{{$d->stok->produk->brand}}
{{$d->stok->produk->nama}}

<br>

@endforeach

</td>




<td>

Rp
{{number_format($trx->total)}}

</td>




<td>

<span class="badge bg-success">

Selesai

</span>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>








<!-- REMINDER -->

<div class="card p-4">

<h5 class="mb-4">
Reminder
</h5>

<ul class="reminder-list mb-0">

<li>
Periksa stok produk secara berkala
</li>

<li>
Pastikan transaksi tersimpan dengan benar
</li>

<li>
Cek pesanan online yang belum diproses
</li>

</ul>

</div>





</div>

</body>
</html>