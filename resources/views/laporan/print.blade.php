<!DOCTYPE html>
<html>
<head>

<title>Laporan Penjualan</title>

<style>

body{
font-family:Arial,sans-serif;
margin:40px;
background:#eef2fb;
color:#222;
}

.paper{
max-width:1100px;
margin:auto;
background:#fff;
padding:40px;
border-radius:18px;
box-shadow:
0 15px 45px rgba(0,0,0,.08);
}

.header{
text-align:center;
margin-bottom:30px;
}

.header h1{
margin:0;
font-size:30px;
}

.header h3{
margin:6px 0;
font-weight:normal;
color:#555;
}

.line{
border-bottom:3px solid #111;
margin-top:15px;
margin-bottom:25px;
}


.info-box{
background:#f5f7fd;
padding:18px;
border-radius:12px;
margin-bottom:25px;
line-height:28px;
}


.summary{
display:flex;
gap:20px;
margin-bottom:30px;
}

.card{
flex:1;
background:#fafafa;
padding:20px;
border-radius:12px;
border:1px solid #ddd;
}

.summary{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-bottom:35px;
}

.card{
background:#fafafa;
padding:18px;
border-radius:14px;
border:1px solid #ddd;
min-height:110px;
display:flex;
flex-direction:column;
justify-content:center;
}

.card h4{
margin:0 0 12px;
font-size:16px;
color:#555;
}

.card h2{
margin:0;
font-size:28px;
color:#111827;
}

.section-title{
margin-top:40px;
margin-bottom:15px;
font-size:24px;
font-weight:700;
}

.table-box{
background:white;
border-radius:14px;
overflow:hidden;
margin-bottom:35px;
border:1px solid #ddd;
}

table{
width:100%;
border-collapse:collapse;
margin-top:0;
}

th{
background:#111827;
color:white;
padding:14px;
font-size:14px;
text-align:left;
}

td{
padding:14px;
border:1px solid #e5e7eb;
vertical-align:top;
font-size:14px;
}

.header{
position:relative;
min-height:120px;
margin-bottom:30px;
}

tfoot td{
background:#f3f4f6;
font-weight:bold;
}

@media(max-width:768px){

.summary{
grid-template-columns:1fr;
}

.card h2{
font-size:22px;
}

th,
td{
font-size:12px;
padding:10px;
}

}

.card h4{
margin:0 0 10px;
}


table{
width:100%;
border-collapse:collapse;
margin-top:15px;
}

th{
background:#212529;
color:#fff;
padding:12px;
font-size:14px;
}

td{
padding:12px;
border:1px solid #ddd;
vertical-align:top;
font-size:14px;
}

tfoot td{
background:#f2f2f2;
font-weight:bold;
}


.footer{
margin-top:25px;
display:flex;
justify-content:flex-end;
page-break-inside:avoid;
break-inside:avoid;
}

.signature{
width:220px;
text-align:center;
line-height:26px;
}


.actions{
margin-top:35px;
text-align:center;
}

button{
padding:12px 25px;
border:none;
background:#198754;
color:#fff;
border-radius:8px;
font-size:15px;
cursor:pointer;
}


@media print{

table{
page-break-inside:auto;
}

tr{
page-break-inside:avoid;
page-break-after:auto;
}

.footer{
page-break-before:avoid;
}

body{
background:white;
margin:10px;
}

.paper{
box-shadow:none;
border-radius:0;
padding:10px;
}

.header img{
max-height:90px;
object-fit:contain;
}

button{
display:none;
}

}

</style>

</head>
<body>


<div class="paper">


<div class="header">

<div style="position:relative;">

    <img
src="{{ asset('images/logo.png') }}"
style="
width:180px;
position:absolute;
top:-30px;
left:20px;
">

    <div style="text-align:center;">

        <h1>
            SINAR SAGITA PHONE
        </h1>

        <h3>
            Laporan Penjualan & Profit
        </h3>

    </div>

</div>

<div class="line"></div>

</div>


<div class="actions">

<button
onclick="window.print()">

🖨 Print / Save PDF

</button>

</div>

<div class="info-box">



<b>Periode :</b>

{{$mulai}}
s/d
{{$sampai}}

<br>

<b>Tanggal Cetak :</b>

{{date('d-m-Y H:i')}}

</div>





<div class="card">

<h4>Total Profit</h4>

<h2>
Rp {{number_format($totalProfit)}}
</h2>

</div>

<div class="card">

<h4>Total Invoice POS</h4>

<h2>
{{$totalInvoice}}
</h2>

</div>


<div class="card">

<h4>Total Pesanan Online</h4>

<h2>
{{$totalPesanan}}
</h2>

</div>


<div class="card">

<h4>Total Penjualan</h4>

<h2>
Rp {{number_format($totalGabungan)}}
</h2>

</div>

</div>

<div class="card">

<h4>Total Invoice</h4>

<h2>
{{$trx->count()}}
</h2>

</div>


<div class="card">

<h4>Total Penjualan</h4>

<h2>
Rp {{number_format($totalGabungan)}}
</h2>

</div>

</div>





<div class="table-box">

<table>

<thead>

<tr>

<th>No</th>
<th>Invoice</th>
<th>Barang Terjual</th>
<th>Total</th>

</tr>

</thead>


<tbody>

@foreach($trx as $no=>$t)

<tr>

<td>
{{$no+1}}
</td>


<td>

{{$t->kode_invoice}}

<br>

<small>
{{$t->created_at->format('d-m-Y H:i')}}
</small>

</td>



<td>

@foreach($t->detail as $d)

•
{{$d->stok->produk->brand}}
{{$d->stok->produk->nama}}

(x{{$d->qty}})

<br>

@endforeach

</td>



<td>

Rp
{{number_format($t->total)}}

</td>

</tr>

@endforeach


</tbody>



<tfoot>

<tr>

<td colspan="3">
TOTAL PENJUALAN
</td>

<td>
Rp {{number_format($totalGabungan)}}
</td>

</tr>

</tfoot>


</table>

<div class="table-box">

<br><br>

<h3 class="section-title">
Pesanan Online
</h3>

<div class="table-box">

<table>

<thead>

<tr>

<th>No</th>
<th>Kode Pesanan</th>
<th>Pelanggan</th>
<th>Barang</th>
<th>Total</th>

</tr>

</thead>

<tbody>

@foreach($pesananOnline as $no=>$p)

<tr>

<td>
{{$no+1}}
</td>

<td>

{{$p->kode_pesanan}}

<br>

<small>
{{$p->created_at->format('d-m-Y H:i')}}
</small>

</td>

<td>
{{$p->nama_penerima}}
</td>

<td>

@foreach($p->detail as $d)

•

{{$d->stok->produk->brand}}
{{$d->stok->produk->nama}}

(x{{$d->qty}})

<br>

@endforeach

</td>

<td>

Rp
{{number_format($p->total)}}

</td>

</tr>

@endforeach

</tbody>

</table>

<div class="table-box">


<div class="footer">

<div class="signature">

Cilegon,
{{ \Carbon\Carbon::parse($sampai)->format('d-m-Y') }}

<br><br><br><br>

____________________

<br>

Owner

<br>

Sinar Sagita Phone

</div>

</div>



</div>

</body>
</html>