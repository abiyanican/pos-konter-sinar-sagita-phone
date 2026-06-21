<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f6fa;
        }

        .menu-card{
            transition:0.3s;
            border-radius:15px;
        }

        .menu-card:hover{
            transform:translateY(-5px);
        }

        .navbar-brand{
            font-weight:bold;
        }

    </style>

</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

    <div class="container">

        <a class="navbar-brand" href="#">
            Konter HP
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse justify-content-end"
             id="navbarNav">

            <ul class="navbar-nav align-items-lg-center">

            <li class="nav-item me-lg-3">

    <a href="{{ route('cart.index') }}"
       class="nav-link text-white">

        🛒 Keranjang
        (
        {{ count(session('cart', [])) }}
        )

    </a>

        </li>

        <li class="nav-item me-lg-3">

    <a href="https://wa.me/6287771666325?text=Halo admin saya ingin bertanya"
       target="_blank"
       class="nav-link text-white">

        💬 Chat Admin

    </a>

        </li>
                <li class="nav-item me-lg-3">

                    <span class="nav-link text-white">

                        Halo,
                        {{ auth()->user()->name }}

                    </span>

                </li>

                <li class="nav-item">

                    <a href="{{ route('logout') }}"
                       class="btn btn-danger btn-sm mt-2 mt-lg-0"
                       onclick="event.preventDefault();
                       document.getElementById('logout-form').submit();">

                        Logout

                    </a>

                    <form id="logout-form"
                          action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                    </form>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- Content -->
<div class="container py-4 py-md-5">

    <!-- Welcome -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4 p-md-5">

            <h2 class="fw-bold">
                Dashboard Pelanggan
            </h2>

            <p class="text-muted mb-0">
                Selamat datang di sistem penjualan Konter HP.
            </p>

        </div>

    </div>

    <!-- Menu -->
    <div class="row">

        <!-- Shop -->
        <div class="col-12 col-sm-6 col-lg-4 mb-4">

            <div class="card menu-card border-0 shadow-sm h-100">

                <div class="card-body text-center p-4">

                    <h4 class="mb-3w-100">
                        🛒
                    </h4>

                    <h5>
                        Katalog Produk
                    </h5>

                    <p class="text-muted small">
                        Lihat daftar HP tersedia
                    </p>

                    <a href="{{ route('shop.index') }}"
                       class="btn btn-primary w-100">

                        Masuk Shop

                    </a>

                </div>

            </div>

        </div>

        <!-- Pesanan -->
        <div class="col-12 col-sm-6 col-lg-4 mb-4">

            <div class="card menu-card border-0 shadow-sm h-100">

                <div class="card-body text-center p-4">

                    <h4 class="mb-3w-100">
                        📦
                    </h4>

                    <h5>
                        Pesanan Saya
                    </h5>

                    <p class="text-muted small">
                        Cek status pesanan
                    </p>

                  <a href="{{ route('pelanggan.pesanan') }}"
                        class="btn btn-primary w-100">

                        Pesanan Saya

                    </a>

                </div>

            </div>

        </div>

        <!-- Profile -->
        <div class="col-12 col-sm-6 col-lg-4 mb-4">

            <div class="card menu-card border-0 shadow-sm h-100">

                <div class="card-body text-center p-4">

                    <h4 class="mb-3w-100">
                        👤
                    </h4>

                    <h5>
                        Profile
                    </h5>

                    <p class="text-muted small">
                        Kelola akun pelanggan
                    </p>

                    <a href="{{ route('pelanggan.profile') }}"
                    class="btn btn-primary w-100">

                        Profile

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>