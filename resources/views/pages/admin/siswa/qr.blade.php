<!DOCTYPE html>
<html>
<head>
    <title>Cetak QR</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            text-align:center;
            padding:40px;
        }

        .qr{
            margin:20px 0;
        }

        @media print{
            .btn-print{
                display:none;
            }
        }

    </style>

</head>
<body>

<div class="card">

    <h2>TK Sultan Agung YBW</h2>

    <h3>
        {{ $siswa->nama_lengkap }}
    </h3>

    <p>
        NIS :
        {{ $siswa->nomor_induk }}
    </p>

    {!! QrCode::size(250)->generate($siswa->id_siswa) !!}

      <br> 

</div>

<br>

<button
    class="btn-print"
    onclick="window.print()"
>
    Cetak QR
</button>

</body>
</html>