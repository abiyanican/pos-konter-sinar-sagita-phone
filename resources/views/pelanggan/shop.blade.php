<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop HP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f6fa;
        }

        .product-card{
            border-radius:15px;
            transition:0.3s;
        }

        .product-card:hover{
            transform:translateY(-5px);
        }

        .product-img{
            height:220px;
            object-fit:cover;
        }

    </style>

</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow-sm">

    <div class="container">

        <a href="{{ route('pelanggan.dashboard') }}"
           class="navbar-brand">

           Home

        </a>

    </div>

</nav>

<div class="container py-4">

    <!-- Title -->
    <div class="mb-4">

        <h2 class="fw-bold">
            Katalog HP
        </h2>

        <p class="text-muted">
            Cari HP sesuai kebutuhanmu
        </p>

    </div>

    <!-- Filter -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('shop.index') }}">

                <div class="row">

                    <!-- Search -->
                    <div class="col-12 col-md-6 col-lg-4 mb-3">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari HP..."
                               value="{{ request('search') }}">

                    </div>

                    <!-- Min Price -->
                    <div class="col-6 col-md-3 col-lg-2 mb-3">

                        <input type="number"
                               name="min_price"
                               class="form-control"
                               placeholder="Min"
                               value="{{ request('min_price') }}">

                    </div>

                    <!-- Max Price -->
                    <div class="col-6 col-md-3 col-lg-2 mb-3">

                        <input type="number"
                               name="max_price"
                               class="form-control"
                               placeholder="Max"
                               value="{{ request('max_price') }}">

                    </div>

                    <!-- Sort -->
                    <div class="col-12 col-md-6 col-lg-2 mb-3">

                        <select name="sort"
                                class="form-select">

                            <option value="">
                                Sort Harga
                            </option>

                            <option value="murah"
                                {{ request('sort') == 'murah' ? 'selected' : '' }}>
                                Termurah
                            </option>

                            <option value="mahal"
                                {{ request('sort') == 'mahal' ? 'selected' : '' }}>
                                Termahal
                            </option>

                        </select>

                    </div>

                    <!-- Button -->
                    <div class="col-12 col-md-6 col-lg-2 mb-3">

                        <button class="btn btn-primary w-100">

                            Cari

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- Product -->
    <div class="row">

        @forelse($stok as $item)

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-4">

                <div class="card product-card border-0 shadow-sm h-100">

                   @if($item->foto)

    <img src="{{ asset('storage/' . $item->foto) }}"
         class="card-img-top product-img">

@else

    <div class="d-flex align-items-center justify-content-center bg-light product-img">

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

                    <div class="card-body d-flex flex-column">

                        <h5 class="fw-bold">

                            {{ $item->produk->nama }}

                        </h5>

                        <div class="small text-muted mb-2">

                            RAM:
                            {{ $item->ram }}

                            |

                            Storage:
                            {{ $item->storage }}

                        </div>

                        <div class="small text-muted mb-2">

                            Warna:
                            {{ $item->warna }}

                        </div>

                        <div class="small text-muted mb-3">

                            Kondisi:
                            {{ ucfirst($item->jenis_barang) }}

                        </div>

                        <h5 class="text-primary fw-bold mt-auto">

                            Rp {{ number_format($item->harga_jual) }}

                        </h5>

                        <a href="{{ route('shop.detail', $item->id) }}"
                          class="btn btn-dark w-100 mt-3">

                            Detail Produk

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-warning">

                    Produk tidak ditemukan

                </div>

            </div>

        @endforelse

    </div>

</div>

</body>
</html>