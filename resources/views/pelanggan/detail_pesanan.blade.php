<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>
<body style="background:#f5f6fa;">

<div class="container py-4">

    <div class="d-flex justify-content-between mb-4">

        <h3>
            Detail Pesanan
        </h3>

        <a href="{{ route('pelanggan.pesanan') }}"
           class="btn btn-dark">

            Kembali

        </a>

    </div>

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="mb-2">

                <strong>
                    Kode Pesanan:
                </strong>

                {{ $pesanan->kode_pesanan }}

            </div>

            <div class="mb-2">

                <strong>
                    Status Pembayaran:
                </strong>

                {{ $pesanan->status_pembayaran }}

            </div>

            <div class="mb-2">

                <strong>
                    Status Pesanan:
                </strong>

                {{ $pesanan->status_pesanan }}

            </div>

@if($pesanan->metode_pengambilan == 'dikirim')

<div class="mb-2">
    <strong>Ekspedisi:</strong>
    J&T Express
</div>

<div class="mb-2">
    <strong>Nomor Resi:</strong>
    {{ $pesanan->nomor_resi ?? '-' }}
</div>

@else

<div class="mb-2">

    <strong>
        Pengambilan:
    </strong>

    Ambil Langsung di Konter

</div>

@endif

            <div class="mb-2">

                <strong>
                    Total:
                </strong>

                Rp {{ number_format($pesanan->total) }}

            </div>

        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <h5 class="mb-4">
                Produk
            </h5>

            @foreach($details as $detail)

                <div class="d-flex justify-content-between mb-3">

                    <div>

                        <strong>

                            {{ $detail->stok->produk->brand }}
                            {{ $detail->stok->produk->nama }}


                            </strong>

                            <br>

                            IMEI:
                            {{ $detail->stok->imei ?? '-' }}

                            <br>

                            RAM:
                            {{ $detail->stok->ram ?? '-' }}

                            <br>

                            Penyimpanan:
                            {{ $detail->stok->storage ?? '-' }}

                            <br>

                            Warna:
                            {{ $detail->stok->warna ?? '-' }}

                            <br>

                            Qty:
                            {{ $detail->qty }}

                        <br>

                    </div>

                    <div>

                        Rp {{ number_format($detail->subtotal) }}

                    </div>

                </div>

                <hr>

            @endforeach

        </div>

    </div>

</div>

</body>
</html>