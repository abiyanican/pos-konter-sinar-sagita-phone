<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>
        Invoice
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body{
            background:white;
            font-size:14px;
        }

        .invoice-box{
            max-width:900px;
            margin:auto;
            padding:30px;
        }

        @media print{

            .no-print{
                display:none;
            }

        }

    </style>

</head>
<body>

<div class="invoice-box">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <div class="d-flex align-items-center gap-3">

    <img
        src="{{ asset('images/logo.png') }}"
        alt="Logo"
        width="200">

    <div>

        <h2 class="fw-bold mb-0">
            SINAR SAGITA PHONE
        </h2>

        <div class="text-muted">
            Invoice Pesanan Online
        </div>

    </div>

</div>

        </div>

        <button
            onclick="window.print()"
            class="btn btn-dark no-print">

            Print

        </button>

    </div>

    <hr>

    <div class="row mb-4">

        <div class="col-md-6">

            <div class="mb-2">

                <strong>
                    Kode Pesanan:
                </strong>

                {{ $pesanan->kode_pesanan }}

            </div>

            <div class="mb-2">

                <strong>
                    Nama:
                </strong>

                {{ $pesanan->nama_penerima }}

            </div>

            <div class="mb-2">

                <strong>
                    No HP:
                </strong>

                {{ $pesanan->no_hp }}

            </div>

            <div class="mb-2">

                <strong>
                    Metode:
                </strong>

                {{ $pesanan->metode_pengambilan }}

            </div>

        </div>

        <div class="col-md-6">

            <div class="mb-2">

                <strong>
                    Pembayaran:
                </strong>

                {{ $pesanan->status_pembayaran }}

            </div>

            <div class="mb-2">

                <strong>
                    Status:
                </strong>

                {{ $pesanan->status_pesanan }}

            </div>

            <div class="mb-2">

                <strong>
                    Resi:
                </strong>

                {{ $pesanan->nomor_resi ?? '-' }}

            </div>

            <div class="mb-2">

                <strong>
                    Tanggal:
                </strong>

                {{ $pesanan->created_at }}

            </div>

        </div>

    </div>

    <div class="mb-4">

        <strong>
            Alamat Pengiriman:
        </strong>

        <br>

        {{ $pesanan->alamat ?? '-' }}

    </div>

    <div class="mb-4">

        <strong>
            Catatan:
        </strong>

        <br>

        {{ $pesanan->catatan ?? '-' }}

    </div>

    <table class="table table-bordered">

        <thead class="table-light">

            <tr>

                <th>
                    Produk
                </th>

                <th width="100">
                    Qty
                </th>

                <th width="150">
                    Harga
                </th>

                <th width="180">
                    Subtotal
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($details as $detail)

                <tr>

                    <td>

                        <strong>

                            {{ $detail->stok->produk->brand }}
                            {{ $detail->stok->produk->nama }}

                        </strong>

                        <br>

                        <small>

                            IMEI:
                            {{ $detail->stok->imei ?? '-' }}

                            |

                            RAM:
                            {{ $detail->stok->ram ?? '-' }}

                            |

                            Storage:
                            {{ $detail->stok->storage ?? '-' }}

                            |

                            Warna:
                            {{ $detail->stok->warna ?? '-' }}

                        </small>

                    </td>

                    <td>

                        {{ $detail->qty }}

                    </td>

                    <td>

                        Rp {{ number_format($detail->harga) }}

                    </td>

                    <td>

                        Rp {{ number_format($detail->subtotal) }}

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <div class="text-end mt-4">

        <h5>

            Subtotal:
            Rp {{ number_format($pesanan->subtotal) }}

        </h5>

        <h5>

            Biaya Bungkus:
            Rp {{ number_format($pesanan->biaya_bungkus) }}

        </h5>

        <h3 class="fw-bold">

            Total:
            Rp {{ number_format($pesanan->total) }}

        </h3>

    </div>

</div>

</body>
</html>