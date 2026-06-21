@extends('layouts.app')

@section('content')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

@include('layouts.sidebar-admin')

<style>

body{
background:#f4f7fb;
}

.content{
margin-left:280px;
width:calc(100% - 280px);
padding:35px;
}

.card{
border:none;
border-radius:22px;
box-shadow:
0 12px 35px rgba(0,0,0,.06);
}

@media(max-width:768px){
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

</style>


<div class="content">

<div class="row justify-content-center">

<div class="col-lg-10">

<div class="card shadow border-0 rounded-4">

<div class="card-header bg-primary text-white p-4">
<h3 class="mb-1">
Tambah Stok Barang
</h3>

<small>
Input unit barang baru
</small>
</div>



<div class="card-body p-4">

<form
action="{{route('stok.store')}}"
method="POST"
enctype="multipart/form-data">

@csrf


<div class="row">

<div class="col-md-6">

<div class="mb-4">

<label class="form-label fw-bold">
Produk
</label>

<select
name="produk_id"
id="produk_id"
class="form-select"
required>

<option value="">
Pilih Produk
</option>

@foreach($produk as $p)

<option value="{{$p->id}}">
{{$p->brand}} -
{{$p->nama}}
</option>

@endforeach

</select>

</div>



<div class="mb-4">

<label class="form-label fw-bold">
RAM
</label>

<select
name="ram"
class="form-select">

<option>4GB</option>
<option>6GB</option>
<option>8GB</option>
<option>12GB</option>

</select>

</div>



<div class="mb-4">

<label class="form-label fw-bold">
Storage
</label>

<select
name="storage"
class="form-select">

<option>64GB</option>
<option>128GB</option>
<option>256GB</option>
<option>512GB</option>
<option>1TB</option>
</select>

</div>



<div class="mb-4">

<label class="form-label fw-bold">
Warna
</label>

<input
name="warna"
class="form-control">

</div>



<div class="mb-4">

<label class="form-label fw-bold">
Foto Produk
</label>

<input
type="file"
name="foto"
class="form-control">

</div>


</div>




<div class="col-md-6">


<div class="mb-4">

<label class="form-label fw-bold">
Jenis Barang
</label>

<select
name="jenis_barang"
class="form-select"

onchange="
if(this.value=='second'){
document.getElementById('imeiBox').style.display='block';
document.getElementById('qty').value='1';
document.getElementById('qty').readOnly=true;
}else{
document.getElementById('imeiBox').style.display='none';
document.getElementById('qty').readOnly=false;
}
">

<option value="baru">
Baru
</option>

<option value="second">
Second
</option>

</select>

</div>



<div
id="imeiBox"
style="display:none"
class="mb-4">

<label class="form-label fw-bold">
IMEI
</label>

<input
name="imei"
class="form-control">

</div>



<div class="mb-4">

<label class="form-label fw-bold">
Kelengkapan
</label>

<select
name="kelengkapan"
class="form-select">

<option value="fullset">
Fullset
</option>

<option value="hp_only">
HP Only
</option>

<option value="hp_casan">
HP + Casan
</option>

</select>

</div>



<div class="mb-4">

<label class="form-label fw-bold">
Harga Beli
</label>

<input
type="number"
name="harga_beli"
class="form-control">

</div>



<div class="mb-4">

<label class="form-label fw-bold">
Harga Jual
</label>

<input
type="number"
name="harga_jual"
class="form-control">

</div>



<div class="row">

<div class="col-md-6">

<div class="mb-4">

<label class="form-label fw-bold">
Qty
</label>

<input
id="qty"
name="qty"
value="1"
class="form-control">

</div>

</div>


<div class="col-md-6">

<div class="mb-4">

<label class="form-label fw-bold">
Sumber
</label>

<select
name="sumber"
class="form-select">

<option value="supplier">
Supplier
</option>

<option value="pelanggan">
Pelanggan
</option>

</select>

</div>

</div>


</div>


</div>

</div>



<hr>


<button
class="btn btn-success px-4">

Simpan Stok

</button>


<a
href="{{route('stok.index')}}"
class="btn btn-secondary px-4">

Kembali

</a>


</form>

</div>

</div>

</div>

</div>

</div>



<link
href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css"
rel="stylesheet">


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>


<script>

$(function(){

$('#produk_id').select2({
width:'100%'
});

});

</script>

@endsection