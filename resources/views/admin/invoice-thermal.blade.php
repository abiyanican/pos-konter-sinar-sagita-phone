<!DOCTYPE html>
<html>
<head>

<title>
Invoice Thermal
</title>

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
}

.receipt{

width:58mm;
background:#fff;

padding:14px;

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

<div style="text-align:center">

    <img
        src="{{ asset('images/logo.png') }}"
        width="200">

    <br>

    <b>
        SINAR SAGITA PHONE
    </b>

</div>

<div class="small">
Invoice Pesanan Online
</div>

<hr>

{{ $pesanan->kode_pesanan }}

<br>

{{ $pesanan->created_at->format('d/m/Y H:i') }}

</div>

<hr>

<div>

<b>
Penerima:
</b>

<br>

{{ $pesanan->nama_penerima }}

<br>

{{ $pesanan->no_hp }}

</div>

<hr>

<div class="small">

{{ $pesanan->alamat }}

</div>

<hr>

@foreach($pesanan->detail as $d)

<div class="bold">

{{ $d->stok->produk->brand }}
{{ $d->stok->produk->nama }}

</div>

<div class="small">

{{ $d->stok->ram ?? '-' }}
/
{{ $d->stok->storage ?? '-' }}
/
{{ $d->stok->warna ?? '-' }}

</div>

<table>

<tr>

<td>

{{ $d->qty }}
x
{{ number_format($d->harga) }}

</td>

<td class="right">

{{ number_format($d->subtotal) }}

</td>

</tr>

</table>

@endforeach

<hr>

<table>

<tr>

<td>
Subtotal
</td>

<td class="right">

{{ number_format($pesanan->subtotal) }}

</td>

</tr>

<tr>

<td>
Ongkir
</td>

<td class="right">

{{ number_format($pesanan->biaya_bungkus) }}

</td>

</tr>

<tr class="bold">

<td>
TOTAL
</td>

<td class="right">

{{ number_format($pesanan->total) }}

</td>

</tr>

</table>

<hr>

<div>

<b>
Resi:
</b>

<br>

{{ $pesanan->nomor_resi ?? '-' }}

</div>

<hr>

<div class="center">

Status:
{{ $pesanan->status_pesanan }}

<br><br>

Terima Kasih 😄

</div>

<div class="actions">

<button
onclick="window.print()"
class="print">

🖨 Print

</button>

<a
href="{{ route('admin.pesanan') }}"
class="back">

Kembali

</a>

</div>

</div>

</div>

</body>
</html>