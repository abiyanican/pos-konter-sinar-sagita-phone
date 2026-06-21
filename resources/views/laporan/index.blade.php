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
border-radius:18px;
box-shadow:
0 10px 35px rgba(0,0,0,.05);
}

</style>



<div class="content">


<div class="d-flex justify-content-between mb-4">

<div>

<h2 class="fw-bold">
Laporan Penjualan
</h2>

<p class="text-muted">
Analisa omzet dan profit
</p>

</div>


<a
href="{{route(
'laporan.print',
[
'mulai'=>$mulai,
'sampai'=>$sampai
]
)}}"
target="_blank"
class="btn btn-danger">

🖨 Print Laporan

</a>

</div>






<div class="card p-4 mb-4">

<form method="GET">

<div class="row g-3">


<div class="col-md-3">

<label>Dari</label>

<input
type="date"
name="mulai"
value="{{$mulai}}"
class="form-control">

</div>



<div class="col-md-3">

<label>Sampai</label>

<input
type="date"
name="sampai"
value="{{$sampai}}"
class="form-control">

</div>



<div class="col-md-4">

<label>Cari Invoice</label>

<input
type="text"
name="invoice"
value="{{request('invoice')}}"
class="form-control"
placeholder="INV-...">

</div>



<div class="col-md-2 d-flex align-items-end">

<button
class="btn btn-primary w-100">

Filter

</button>

</div>


</div>

<small class="text-muted">
Maksimal filter 1 Tahun
</small>

</form>

</div>







<div class="row g-4 mb-4">


<div class="col-md-4">

<div class="card p-4">

<h6>Total Penjualan</h6>

<h3 class="text-primary">

Rp
{{number_format(
$totalGabungan
)}}

</h3>

</div>

</div>





<div class="col-md-4">

<div class="card p-4">

<h6>Total Profit</h6>

<h3 class="text-success">

Rp
{{number_format(
$totalProfit
)}}

</h3>

</div>

</div>





<div class="col-md-4">

<div class="card p-4">

<h6>Jumlah Transaksi</h6>

<h3>

{{$transaksi->count()}}

</h3>

</div>

</div>


</div>








<div class="card p-4">

<div class="d-flex justify-content-between mb-4">

<h5>
Detail Transaksi
</h5>

<span class="badge bg-dark">
{{$transaksi->count()}} Invoice
</span>

</div>



<div class="table-responsive">

<table
class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Invoice</th>
<th>Tanggal</th>
<th>Total</th>
<th>Aksi</th>

</tr>

</thead>



<tbody>

@forelse($transaksi as $trx)

<tr>


<td>

<b>
{{$trx->kode_invoice}}
</b>

</td>



<td>

{{$trx->created_at
->format(
'd-m-Y H:i'
)}}

</td>




<td>

Rp
{{number_format(
$trx->total
)}}

</td>




<td>

<a
href="{{route(
'transaksi.detail',
$trx->id
)}}"
class="btn btn-dark btn-sm">

Detail

</a>

</td>


</tr>


@empty

<tr>

<td colspan="4"
class="text-center">

Belum ada transaksi

</td>

</tr>

@endforelse


</tbody>

</table>

</div>


</div>



</div>

<div class="card p-4 mt-4">

    <div class="d-flex justify-content-between mb-4">

        <h5>
            Pesanan Online
        </h5>

        <span class="badge bg-primary">

            {{ $pesananOnline->count() }}
            Pesanan

        </span>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-dark">

                <tr>

                    <th>
                        Kode Pesanan
                    </th>

                    <th>
                        Pelanggan
                    </th>

                    <th>
                        Total
                    </th>

                    <th>
                        Status
                    </th>

                    <th>
                        Resi
                    </th>

                    <th>
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($pesananOnline as $item)

                    <tr>

                        <td>

                            <b>
                                {{ $item->kode_pesanan }}
                            </b>

                        </td>

                        <td>

                            {{ $item->nama_penerima }}

                        </td>

                        <td>

                            Rp
                            {{ number_format($item->total) }}

                        </td>

                        <td>

                            {{ $item->status_pesanan }}

                        </td>

                        <td>

                            {{ $item->nomor_resi ?? '-' }}

                        </td>

                        <td>

                            <a href="{{ route('admin.invoice', $item->id) }}"
                               target="_blank"
                               class="btn btn-dark btn-sm">

                                Invoice

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center">

                            Belum ada pesanan online

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection