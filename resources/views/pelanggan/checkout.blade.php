<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f6fa;
        }

        .card-custom{
            border-radius:15px;
        }

    </style>

</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow-sm">

    <div class="container">

        <a href="{{ route('cart.index') }}"
           class="navbar-brand">

            ← Kembali ke Keranjang

        </a>

    </div>

</nav>

<div class="container py-4">

    <form action="{{ route('checkout.store') }}"
          method="POST">

        @csrf

        <div class="row">

            <!-- FORM -->
            <div class="col-lg-7 mb-4">

                <div class="card border-0 shadow-sm card-custom">

                    <div class="card-body p-4">

                        <h4 class="mb-4">

                            Data Penerima

                        </h4>

                        <!-- Nama -->
                        <div class="mb-3">

                            <label class="form-label">

                                Nama Penerima

                            </label>

                            <input type="text"
                                   name="nama_penerima"
                                   class="form-control"
                                   value="{{ $detail->nama_penerima ?? auth()->user()->name }}">

                        </div>

                        <!-- HP -->
                        <div class="mb-3">

                            <label class="form-label">

                                Nomor HP

                            </label>

                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ $detail->no_hp ?? '' }}">

                        </div>

                        <!-- Metode -->
                        <div class="mb-3">

                            <label class="form-label">

                                Metode Pengambilan

                            </label>

                            <select class="form-select"
                                    id="metode_pengambilan"
                                    name="metode_pengambilan">

                                <option value="ambil_konter">

                                    Ambil di Konter

                                </option>

                                <option value="dikirim">

                                    Dikirim

                                </option>

                            </select>

                        </div>

                        <!-- SECTION ALAMAT -->
                        <div id="alamatSection">

                            <div class="mb-3">

                                <label class="form-label">

                                    Alamat Pengiriman

                                </label>

                                <textarea
                                    name="alamat"
                                    class="form-control"
                                    rows="6"
                                    readonly>{{

                                    ($detail->alamat_lengkap ?? '') .

                                    "\nKode Pos : " . ($detail->kode_pos ?? '-') .

                                    "\nKecamatan : " . ($detail->kecamatan ?? '-') .

                                    "\nKota : " . ($detail->kota ?? '-') .

                                    "\nProvinsi : " . ($detail->provinsi ?? '-') .

                                    "\nPatokan : " . ($detail->patokan ?? '-')

                                    }}</textarea>

                            </div>

                        </div>

                        <!-- SECTION KONTER -->
                        <div id="konterSection"
                             class="alert alert-dark">

                            <strong>

                                Barang akan diambil langsung di konter.

                            </strong>

                            <hr>

                            <div>

                                Alamat Konter:
                                Sinar Sagita Phone, Blok CC no. 2 City Mall, Cilegon, Banten

                            </div>

                        </div>

                        <!-- Catatan -->
                        <div class="mb-3">

                            <label class="form-label">

                                Catatan

                            </label>

                            <textarea name="catatan"
                                      class="form-control"
                                      rows="3"></textarea>

                        </div>

                    </div>

                </div>

            </div>

            <!-- SUMMARY -->
            <div class="col-lg-5">

                <div class="card border-0 shadow-sm card-custom">

                    <div class="card-body p-4">

                        <h4 class="mb-4">

                            Ringkasan Pesanan

                        </h4>

                        @foreach($cart as $item)

                            <div class="d-flex justify-content-between mb-3">

                                <div>

                                    <strong>

                                        {{ $item['nama'] }}

                                    </strong>

                                    <br>

                                    <small class="text-muted">

                                        Qty:
                                        {{ $item['qty'] }}

                                    </small>

                                </div>

                                <div>

                                    Rp {{ number_format($item['harga'] * $item['qty']) }}

                                </div>

                            </div>

                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between mb-2">

                            <span>

                                Subtotal

                            </span>

                            <strong>

                                <span id="subtotal">

                                    Rp {{ number_format($total) }}

                                </span>

                            </strong>

                        </div>

                        <div class="d-flex justify-content-between mb-2">

                            <span>

                                Biaya Bungkus

                            </span>

                            <strong>

                                <span id="biaya_bungkus">

                                    Rp 0

                                </span>

                            </strong>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-4">

                            <h5>Total</h5>

                            <h5 class="text-primary">

                                <span id="grand_total">

                                    Rp {{ number_format($total) }}

                                </span>

                            </h5>

                        </div>

                        <button type="submit"
                                class="btn btn-success btn-lg w-100">

                            Lanjut Pembayaran

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<script>

    const metode = document.getElementById(
        'metode_pengambilan'
    );

    const alamatSection = document.getElementById(
        'alamatSection'
    );

    const konterSection = document.getElementById(
        'konterSection'
    );

    const biayaElement = document.getElementById(
        'biaya_bungkus'
    );

    const totalElement = document.getElementById(
        'grand_total'
    );

    const subtotal = {{ $total }};

    function toggleMetode()
    {

        if(metode.value == 'ambil_konter'){

            alamatSection.style.display = 'none';

            konterSection.style.display = 'block';

            biayaElement.innerHTML =
                'Rp 0';

            totalElement.innerHTML =
                'Rp ' + subtotal.toLocaleString(
                    'id-ID'
                );

        }

        else{

            alamatSection.style.display = 'block';

            konterSection.style.display = 'none';

            biayaElement.innerHTML =
                'Rp 15.000';

            totalElement.innerHTML =
                'Rp ' + (
                    subtotal + 15000
                ).toLocaleString(
                    'id-ID'
                );

        }

    }

    // pertama kali load
    toggleMetode();

    // saat metode berubah
    metode.addEventListener(
        'change',
        toggleMetode
    );

</script>

</body>
</html>