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

.stat{
padding:25px;
}

.table{
white-space:nowrap;
}

.table td,
.table th{
vertical-align:middle;
}

@media(max-width:768px){

.table td,
.table th{
font-size:13px;
}

.btn,
.form-select{
font-size:12px;
}

}

</style>



<div class="content">


<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

<div>

<h2 class="fw-bold">
Manajemen User
</h2>

<p class="text-muted">
Kelola admin dan pengguna sistem
</p>

</div>

</div>




@if(session('success'))

<div class="alert alert-success">
{{session('success')}}
</div>

@endif






<!-- SUMMARY -->
<div class="row g-4 mb-4">


<div class="col-12 col-md-4">

<div class="card stat">

<h6>Total User</h6>

<h3>
{{$users->total()}}
</h3>

</div>

</div>



<div class="col-12 col-md-4">

<div class="card stat">

<h6>Admin</h6>

<h3>

{{$users->where('role','admin')->count()}}

</h3>

</div>

</div>



<div class="col-12 col-md-4">

<div class="card stat">

<h6>User Aktif</h6>

<h3>

{{$users->where('status','aktif')->count()}}

</h3>

</div>

</div>


</div>







<div class="card">

<div class="card-body p-4">



<!-- SEARCH -->
<form
method="GET"
class="mb-4">

<div class="row g-2">

<div class="col-12 col-md-10">

<input
name="search"
value="{{$search}}"
class="form-control form-control-lg"
placeholder="Cari nama atau email...">

</div>


<div class="col-12 col-md-2">

<button
class="btn btn-primary btn-lg w-100">

Search

</button>

</div>


</div>

</form>







<div class="table-responsive">

<table
class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Nama</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>

<th width="280">
Aksi
</th>

</tr>

</thead>


<tbody>

@foreach($users as $u)

<tr>

<td>

<b>
{{$u->name}}
</b>

</td>



<td>

{{$u->email}}

</td>




<td>

@if($u->role=='owner')

<span class="badge bg-dark">
Owner
</span>

@elseif($u->role=='admin')

<span class="badge bg-primary">
Admin
</span>

@else

<span class="badge bg-secondary">
Pelanggan
</span>

@endif

</td>




<td>

@if($u->status=='aktif')

<span class="badge bg-success">
Aktif
</span>

@else

<span class="badge bg-danger">
Nonaktif
</span>

@endif


</td>





<td>

@if($u->role!='owner')

<div class="row g-2 flex-wrap">

<div class="col-12 col-md-6">

<form
action="{{route(
'users.role',
$u->id
)}}"
method="POST">

@csrf
@method('PUT')

<select
name="role"
class="form-select"

onchange="this.form.submit()">

<option
value="pelanggan"
{{$u->role=='pelanggan'
?'selected':''}}>
Pelanggan
</option>

<option
value="admin"
{{$u->role=='admin'
?'selected':''}}>
Admin
</option>

</select>

</form>

</div>





<div class="col-12 col-md-6">

<form
action="{{route(
'users.status',
$u->id
)}}"
method="POST">

@csrf
@method('PUT')


<select
name="status"
class="form-select"

onchange="this.form.submit()">

<option
value="aktif"
{{$u->status=='aktif'
?'selected':''}}>
Aktif
</option>


<option
value="nonaktif"
{{$u->status=='nonaktif'
?'selected':''}}>
Nonaktif
</option>

</select>

</form>

</div>

</div>

@else

<span class="text-muted">
Protected
</span>

@endif

</td>


</tr>

@endforeach

</tbody>

</table>

</div>




<div class="mt-4">
{{$users->links()}}
</div>


</div>

</div>

</div>

@endsection