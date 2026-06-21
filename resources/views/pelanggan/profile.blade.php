<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Pelanggan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f6fa;
        }

        .card-custom{
            border-radius:20px;
        }

        textarea{
            resize:none;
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

                Shop

            </a>

        </div>

    </div>

</nav>

<div class="container py-4 py-md-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm card-custom">

                <div class="card-body p-4 p-md-5">

                    <!-- Title -->
                    <div class="mb-4">

                        <h2 class="fw-bold mb-1">

                            Profile Pelanggan

                        </h2>

                        <p class="text-muted mb-0">

                            Lengkapi data profile untuk mempermudah checkout.

                        </p>

                    </div>

                    <!-- Alert -->
                    @if(session('success'))

                        <div class="alert alert-success">

                            {{ session('success') }}

                        </div>

                    @endif

                    <!-- Form -->
                    <form action="{{ route('pelanggan.profile.save') }}"
                          method="POST">

                        @csrf

                        <!-- Nama -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Nama Penerima

                            </label>

                            <input type="text"
                                   name="nama_penerima"
                                   class="form-control"
                                   value="{{ $detail->nama_penerima ?? auth()->user()->name }}"
                                   required>

                        </div>

                        <!-- HP -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Nomor HP

                            </label>

                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ $detail->no_hp ?? '' }}"
                                   required>

                        </div>

                        <!-- Provinsi -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Provinsi

                            </label>

                            <input type="text"
                                   name="provinsi"
                                   class="form-control"
                                   value="{{ $detail->provinsi ?? '' }}">

                        </div>

                        <!-- Kota -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Kota

                            </label>

                            <input type="text"
                                   name="kota"
                                   class="form-control"
                                   value="{{ $detail->kota ?? '' }}">

                        </div>

                        <!-- Kecamatan -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Kecamatan

                            </label>

                            <input type="text"
                                   name="kecamatan"
                                   class="form-control"
                                   value="{{ $detail->kecamatan ?? '' }}">

                        </div>

                        <!-- Kode Pos -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Kode Pos

                            </label>

                            <input type="text"
                                   name="kode_pos"
                                   class="form-control"
                                   value="{{ $detail->kode_pos ?? '' }}">

                        </div>

                        <!-- Alamat -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                Alamat Lengkap

                            </label>

                            <textarea name="alamat_lengkap"
                                      class="form-control"
                                      rows="4">{{ $detail->alamat_lengkap ?? '' }}</textarea>

                        </div>

                        <!-- Patokan -->
                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                Patokan Rumah

                            </label>

                            <textarea name="patokan"
                                      class="form-control"
                                      rows="3">{{ $detail->patokan ?? '' }}</textarea>

                        </div>

                        <!-- Button -->
                        <button class="btn btn-primary btn-lg w-100">

                            Simpan Profile

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>