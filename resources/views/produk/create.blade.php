@extends('layouts.app')

@section('content')

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

@include('layouts.sidebar-owner')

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
Tambah Produk
</h2>

<p class="text-muted">
Input master produk owner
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

<div class="card-header bg-primary text-white p-4 rounded-top-4">

<h4 class="mb-1">
Tambah Produk Baru
</h4>

<small>
Masukkan data produk konter
</small>

</div>





<div class="card-body p-5">

<div class="card-body p-5">

@if(session('error'))

<div class="alert alert-danger">

    {{ session('error') }}

</div>

@endif

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<form
action="{{route('produk.store')}}"
method="POST">

@csrf




<div class="mb-4">

<label class="fw-bold mb-2">
Brand
</label>

<select
name="brand"
class="form-select"
required>

<option value="">
Pilih Brand
</option>

<option>Samsung</option>
<option>Apple</option>
<option>Xiaomi</option>
<option>Oppo</option>
<option>Vivo</option>
<option>Realme</option>
<option>Poco</option>
<option>Tecno</option>
<option>Infinix</option>

</select>

</div>





<div class="mb-4">

<label class="fw-bold mb-2">
Nama Produk
</label>

<input
type="text"
name="nama"
class="form-control"
value="{{ old('nama') }}"
placeholder="Contoh Samsung A07"
required>

</div>






<div class="d-flex gap-3">

<button
class="btn btn-success">

💾 Simpan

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