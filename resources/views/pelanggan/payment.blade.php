<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Pembayaran
    </title>

    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}">
    </script>

</head>

<body>

<script>

snap.pay(

    '{{ $pesanan->snap_token }}',

    {

        onSuccess: function(result){

            window.location.href =
            "{{ route('pelanggan.pesanan') }}";

        },



        onPending: function(result){

            window.location.href =
            "{{ route('pelanggan.pesanan') }}";

        },



        onError: function(result){

            window.location.href =
            "{{ route('pelanggan.pesanan') }}";

        },



        onClose: function(){

            window.location.href =
            "{{ route('pelanggan.pesanan') }}";

        }

    }

);

</script>

</body>
</html>