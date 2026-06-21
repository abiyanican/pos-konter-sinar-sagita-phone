<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f6fa;
        }

        .cart-card{
            border-radius:15px;
        }

        .product-img{
            width:100%;
            height:100px;
            object-fit:cover;
            border-radius:10px;
        }

        .qty-btn{
            width:40px;
        }

    </style>

</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow-sm">

    <div class="container">

        <div class="d-flex gap-3">

    <a href="{{ route('pelanggan.dashboard') }}"
       class="navbar-brand">

        ← Home

    </a>

    <a href="{{ route('shop.index') }}"
       class="navbar-brand">

        ← Belanja Lagi

    </a>

</div>

    </div>

</nav>

<div class="container py-4">

    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold mb-0">

            Keranjang Saya

        </h2>

    </div>

    <!-- Alert -->
    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif

    @php
        $total = 0;
    @endphp

    <!-- Cart Item -->
    @forelse($cart as $item)

        @php

            $subtotal = $item['harga'] * $item['qty'];

            $total += $subtotal;

        @endphp

        <div class="card border-0 shadow-sm cart-card mb-3">

            <div class="card-body">

                <div class="row align-items-center">

                    <!-- Foto -->
                    <div class="col-4 col-md-2 mb-3 mb-md-0">

                        @if($item['foto'])

                            <img src="{{ asset('storage/' . $item['foto']) }}"
                                 class="product-img">

                        @else

                            <div class="bg-light d-flex align-items-center justify-content-center product-img">

                                📱

                            </div>

                        @endif

                    </div>

                    <!-- Nama -->
                    <div class="col-8 col-md-3 mb-3 mb-md-0">

                        <h6 class="fw-bold mb-1">

                            {{ $item['nama'] }}

                        </h6>

                        <small class="text-muted">

                            {{ $item['ram'] }}
                            |
                            {{ $item['storage'] }}

                        </small>

                    </div>

                    <!-- Qty -->
                    <div class="col-12 col-md-3 mb-3 mb-md-0">

                        @if($item['jenis_barang'] == 'baru')

                            <div class="d-flex align-items-center">

                                <!-- Minus -->
                                <form action="{{ route('cart.update', $item['stok_id']) }}"
                                      method="POST">

                                    @csrf

                                    <input type="hidden"
                                           name="action"
                                           value="minus">

                                    <button class="btn btn-outline-dark qty-btn">

                                        -

                                    </button>

                                </form>

                                <!-- Qty -->
                                <div class="px-3 fw-bold">

                                    {{ $item['qty'] }}

                                </div>

                                <!-- Plus -->
                                <form action="{{ route('cart.update', $item['stok_id']) }}"
                                      method="POST">

                                    @csrf

                                    <input type="hidden"
                                           name="action"
                                           value="plus">

                                    <button class="btn btn-outline-dark qty-btn">

                                        +

                                    </button>

                                </form>

                            </div>

                        @else

    <div>

        <span class="badge bg-warning text-dark mb-2">

            SECOND

        </span>

        <div class="small text-muted">

            Qty  1 

        </div>

    </div>

@endif

                    </div>

                    <!-- Harga -->
                    <div class="col-6 col-md-2">

                        <small class="text-muted">

                            Harga

                        </small>

                        <div class="fw-bold">

                            Rp {{ number_format($item['harga']) }}

                        </div>

                    </div>

                    <!-- Subtotal -->
                    <div class="col-6 col-md-2 text-end">

                        <small class="text-muted">

                            Subtotal

                        </small>

                        <div class="fw-bold text-primary">

                            Rp {{ number_format($subtotal) }}

                        </div>

                        <!-- Hapus -->
                        <form action="{{ route('cart.delete', $item['stok_id']) }}"
                              method="POST"
                              class="mt-2">

                            @csrf

                            <button class="btn btn-danger btn-sm">

                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="alert alert-warning">

            Keranjang masih kosong

        </div>

    @endforelse

    <!-- Total -->
    @if(count($cart) > 0)

        <div class="card border-0 shadow-sm cart-card">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">

                  <div class="alert alert-info small">

                  Maksimal checkout online adalah 5 item.
                  Untuk pembelian lebih banyak silakan hubungi admin toko.

                  </div>

                    <h4 class="mb-0">

                        Total

                    </h4>

                    <h3 class="text-primary fw-bold mb-0">

                        Rp {{ number_format($total) }}

                    </h3>

                </div>

                <a href="{{ route('checkout.index') }}"
                class="btn btn-primary btn-lg w-100">

                    Checkout

                </a>

            </div>

        </div>

    @endif

</div>

</body>
</html>