<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f6fa;
        }

        .product-image{
            width:100%;
            height:420px;
            object-fit:cover;
            border-radius:15px;
        }

        .product-card{
            border-radius:20px;
        }

        .price{
            font-size:32px;
            font-weight:bold;
            color:#0d6efd;
        }

        .badge-custom{
            font-size:14px;
            padding:8px 14px;
            border-radius:20px;
        }

        @media(max-width:768px){

            .product-image{
                height:300px;
            }

            .price{
                font-size:26px;
            }

        }

    </style>

</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow-sm">

    <div class="container">

        <a href="{{ route('shop.index') }}"
           class="navbar-brand">

            ← Kembali ke Shop

        </a>

    </div>

</nav>

<div class="container py-4 py-md-5">

    <div class="card border-0 shadow-sm product-card">

        <div class="card-body p-3 p-md-5">

            <div class="row">

                <!-- FOTO -->
                <div class="col-12 col-lg-5 mb-4">

                    @if($item->foto)

                        <img src="{{ asset('storage/' . $item->foto) }}"
                             class="product-image">

                    @else

                        <div class="d-flex align-items-center justify-content-center bg-light product-image">

                            <div class="text-center text-muted">

                                <h1>
                                    📱
                                </h1>

                                <small>
                                    No Image
                                </small>

                            </div>

                        </div>

                    @endif

                </div>

                <!-- DETAIL -->
                <div class="col-12 col-lg-7">

                    <!-- Badge -->
                    <div class="mb-3">

                        @if($item->jenis_barang == 'baru')

                            <span class="badge bg-success badge-custom">

                                BARU

                            </span>

                        @else

                            <span class="badge bg-warning text-dark badge-custom">

                                SECOND

                            </span>

                        @endif

                    </div>

                    <!-- Nama -->
                    <h2 class="fw-bold mb-3">

                        {{ $item->produk->nama }}

                    </h2>

                    <!-- Harga -->
                    <div class="price mb-4">

                        Rp {{ number_format($item->harga_jual) }}

                    </div>

                    <!-- Stok -->
                    <div class="alert alert-success">

                        Stok tersedia :
                        <strong>{{ $item->qty }}</strong>

                    </div>

                    <!-- Table -->
                    <div class="table-responsive">

                        <table class="table">

                            <tr>
                                <th width="35%">RAM</th>
                                <td>{{ $item->ram }}</td>
                            </tr>

                            <tr>
                                <th>Storage</th>
                                <td>{{ $item->storage }}</td>
                            </tr>

                            <tr>
                                <th>Warna</th>
                                <td>{{ $item->warna }}</td>
                            </tr>

                            <tr>
                                <th>Kondisi</th>
                                <td>{{ ucfirst($item->jenis_barang) }}</td>
                            </tr>

                            <tr>
                                <th>Kelengkapan</th>
                                <td>{{ $item->kelengkapan }}</td>
                            </tr>

                            @if($item->jenis_barang == 'second')

                            <tr>
                                <th>IMEI</th>
                                <td>{{ $item->imei }}</td>
                            </tr>

                            @endif

                        </table>

                    </div>

                    <!-- Qty -->
                    @if($item->jenis_barang == 'baru')

                        <div class="mb-4">

                            <label class="form-label fw-bold">

                                Jumlah

                            </label>

                            <input type="number"
                                   class="form-control"
                                   value="1"
                                   min="1"
                                   max="{{ $item->qty }}">

                        </div>

                    @endif

                    <!-- Button -->
                    <form action="{{ route('cart.add', $item->id) }}"
                          method="POST">

                        @csrf

                        @if($item->jenis_barang == 'baru')

                            <input type="hidden"
                                  name="qty"
                                  id="qty-value"
                                  value="1">

                        @endif

                        <button class="btn btn-success btn-lg w-100 mb-3">

                            🛒 Tambah ke Keranjang

                        </button>

                    </form>

                    <!-- Info -->
                    <div class="alert alert-info small mb-0">

                        Barang dapat diambil di konter atau dikirim melalui ekspedisi.

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>