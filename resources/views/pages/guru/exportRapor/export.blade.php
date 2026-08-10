<!DOCTYPE html>

<html>

<head>

<style>

body{

    font-family: DejaVu Sans;

}

h2{

    text-align:center;

}

</style>

</head>

<body>

<h2>

LAPORAN PERKEMBANGAN ANAK

</h2>

<hr>

<p>

Nama :

{{ $siswa->nama_lengkap }}

</p>

<p>

Kelas :

{{ $siswa->rombel->nama_rombel }}

</p>

<p>

Tahun :

{{ $tahunAjaran->tahun_ajaran }}

</p>

<p>

Semester :

{{ $tahunAjaran->semester }}

</p>

<hr>

@foreach($rapor as $item)

<h3>

{{ $item->elemen->nama_elemen }}

</h3>

@if($item->foto)

<img
    src="{{ public_path('storage/galeri/'.$item->foto) }}"
    width="250">

@endif

<p>

{{ $item->narasi }}

</p>

<br>

@endforeach

</body>

</html>