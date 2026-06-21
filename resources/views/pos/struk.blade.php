```html
<!DOCTYPE html>
<html>
<head>
<title>Struk Thermal</title>

<style>

body{
margin:0;
padding:40px;
font-family:monospace;
background:
linear-gradient(
135deg,
#eef4ff,
#dfe9ff
);
min-height:100vh;
}

.wrapper{
display:flex;
justify-content:center;
align-items:center;
}

.receipt{

width:58mm;

background:#fff;

padding:16px;

border-radius:12px;

box-shadow:
0 15px 45px rgba(0,0,0,.18);

}

.center{
text-align:center;
}

.bold{
font-weight:bold;
}

.small{
font-size:11px;
color:#555;
}

hr{
border:none;
border-top:1px dashed #444;
margin:8px 0;
}

table{
width:100%;
font-size:12px;
}

td{
padding:2px 0;
}

.right{
text-align:right;
}

.actions{
text-align:center;
margin-top:15px;
}

.actions button,
.actions a{

display:block;
width:80%;

margin:8px auto;

padding:8px 10px;

font-size:12px;

border:none;
border-radius:8px;

text-decoration:none;

}

.print{
background:#198754;
color:white;
}

.back{
background:#0d6efd;
color:white;
}

.total-box{

display:flex;

justify-content:space-between;

font-size:16px;

font-weight:bold;

margin-top:5px;

}

@media print{

body{
background:white;
padding:0;
}

.receipt{
box-shadow:none;
border-radius:0;
}

.actions{
display:none;
}

}

</style>

</head>
<body>

<div class="wrapper">

<div class="receipt">


<div class="center">

<img
src="{{ asset('images/logo.png') }}"
style="
width:95px;
margin-bottom:5px;
">

<div
style="
font-size:16px;
font-weight:bold;
">

SINAR SAGITA PHONE

</div>

<div class="small">

Cilegon - Banten

</div>

<div class="small">

HP • Smartphone • Aksesoris

</div>

</div>

<hr>

<div class="small">

Invoice :
{{$trx->kode_invoice}}

<br>

Tanggal :
{{$trx->created_at->format('d/m/Y H:i')}}

<br>

Kasir :
{{auth()->user()->name}}

</div>

<hr>

@php
$totalDiskon=0;
@endphp


@foreach($trx->detail as $d)

<div class="bold">

{{$d->stok->produk->brand}}
{{$d->stok->produk->nama}}

</div>

<table>

<tr>

<td>

{{$d->qty}}
x
{{number_format($d->harga_jual)}}

</td>

<td class="right">

{{number_format($d->subtotal)}}

</td>

</tr>

</table>


@if(
$d->stok->harga_jual >
$d->harga_jual
)

<div class="small">

Diskon :

Rp

{{number_format(
$d->stok->harga_jual
-
$d->harga_jual
)}}

</div>

@php

$totalDiskon+=
(
$d->stok->harga_jual
-
$d->harga_jual
)
*
$d->qty;

@endphp

@endif

@endforeach

<hr>

<table>

<tr>

<td>
Subtotal
</td>

<td class="right">

{{number_format(
$trx->total+$totalDiskon
)}}

</td>

</tr>

<tr>

<td>
Diskon
</td>

<td class="right">

{{number_format(
$totalDiskon
)}}

</td>

</tr>

</table>

<hr>

<div class="total-box">

<span>
TOTAL
</span>

<span>

Rp
{{number_format($trx->total)}}

</span>

</div>

<hr>

<div class="center">

Jumlah Barang :

{{$trx->detail->sum('qty')}}

pcs

<br><br>

<b>

Terima Kasih

</b>

<br>

Telah Berbelanja di

<br>

SINAR SAGITA PHONE

<br><br>

<span class="small">

Barang yang sudah dibeli
tidak dapat ditukar
atau dikembalikan.

</span>

</div>

<div class="actions">

<button
onclick="window.print()"
class="print">

🖨 Print

</button>

<a
href="{{route('pos.index')}}"
class="back">

Transaksi Baru

</a>

</div>

</div>

</div>

</body>
</html>
```
