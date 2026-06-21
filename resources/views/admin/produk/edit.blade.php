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
border-radius:22px;
box-shadow:
0 12px 35px rgba(0,0,0,.06);
}

.form-control,
.form-select{
height:52px;
border-radius:14px;
}

.btn{
border-radius:12px;
padding:11px 22px;
}

@media(max-width:768px){

.content{
margin-left:0;
width:100%;
padding:20px;
}

}

</style>




<div class="content">


<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">
Edit Produk
</h2>

<p class="text-muted">
Perbarui master produk
</p>

</div>


<a
href="{{route('produk.index')}}"
class="btn btn-secondary">

← Kembali

</a>

</div>







<div class="row justify-content-center">

<div class="col-lg-8">


<div class="card">


<div class="card-header bg-warning p-4 rounded-top-4">

<h4 class="mb-1">
Edit Produk
</h4>

<small>
Update data produk konter
</small>

</div>






<div class="card-body p-5">


<form
action="{{route(
'produk.update',
$produk->id
)}}"
method="POST">

@csrf
@method('PUT')






<div class="mb-4">

<label class="fw-bold mb-2">
Brand
</label>


<select
name="brand"
class="form-select"
required>

<option value="Apple"
{{$produk->brand=='Apple'?'selected':''}}>
Apple
</option>

<option value="Samsung"
{{$produk->brand=='Samsung'?'selected':''}}>
Samsung
</option>

<option value="Xiaomi"
{{$produk->brand=='Xiaomi'?'selected':''}}>
Xiaomi
</option>

<option value="Oppo"
{{$produk->brand=='Oppo'?'selected':''}}>
Oppo
</option>

<option value="Vivo"
{{$produk->brand=='Vivo'?'selected':''}}>
Vivo
</option>

<option value="Realme"
{{$produk->brand=='Realme'?'selected':''}}>
Realme
</option>

<option value="Poco"
{{$produk->brand=='Poco'?'selected':''}}>
Poco
</option>

<option value="Tecno"
{{$produk->brand=='Tecno'?'selected':''}}>
Tecno
</option>

<option value="Infinix"
{{$produk->brand=='Infinix'?'selected':''}}>
Infinix
</option>

<option value="Itel"
{{$produk->brand=='Itel'?'selected':''}}>
Itel
</option>

</select>

</div>







<div class="mb-4">

<label class="fw-bold mb-2">
Nama Produk
</label>

<input
type="text"
name="nama"
value="{{$produk->nama}}"
class="form-control"
required>

</div>







<div class="d-flex gap-3">

<button
class="btn btn-success">

💾 Update

</button>


<a
href="{{route('produk.index')}}"
class="btn btn-outline-secondary">

Batal

</a>


</div>



</form>


</div>

</div>


</div>

</div>


</div>

@endsection