<!DOCTYPE html>
<html>
<head>
<style>
    body {
        font-family: "Times New Roman", serif;
        font-size: 14px;
        line-height: 1.6;
    }

    h2 {
        text-align: center;
        font-weight: bold;
        margin-bottom: 5px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    td {
        vertical-align: top;
        padding: 2px 0;
    }

    .no {
        width: 25px;
    }

    .label {
        width: 250px;
    }

    .colon {
        width: 10px;
    }

    .sub {
        padding-left: 20px;
    }
</style>
</head>

<body>

<h2>KETERANGAN DIRI ANAK DIDIK</h2>

<table>
<tr>
    <td class="no">1.</td>
    <td class="label">Nama Anak Didik</td>
    <td class="colon">:</td>
    <td></td>
</tr>

<tr>
    <td></td>
    <td class="sub">a. Nama lengkap</td>
    <td class="colon">:</td>
    <td>{{ $siswa->nama_lengkap }}</td>
</tr>

<tr>
    <td></td>
    <td class="sub">b. Nama panggilan</td>
    <td class="colon">:</td>
    <td>{{ $siswa->nama_panggilan }}</td>
</tr>

<tr>
    <td class="no">2.</td>
    <td class="label">Nomor Induk</td>
    <td class="colon">:</td>
    <td>{{ $siswa->nomor_induk }}</td>
</tr>

<tr>
    <td class="no">3.</td>
    <td class="label">Jenis Kelamin</td>
    <td class="colon">:</td>
    <td>{{ $siswa->jenis_kelamin }}</td>
</tr>

<tr>
    <td class="no">4.</td>
    <td class="label">Tempat, Tanggal Lahir</td>
    <td class="colon">:</td>
    <td>{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir }}</td>
</tr>

<tr>
    <td class="no">5.</td>
    <td class="label">Agama</td>
    <td class="colon">:</td>
    <td>{{ $siswa->agama }}</td>
</tr>

<tr>
    <td class="no">6.</td>
    <td class="label">Anak ke</td>
    <td class="colon">:</td>
    <td>{{ $siswa->anak_ke }}</td>
</tr>

<tr>
    <td class="no">7.</td>
    <td class="label">Nama orang tua/wali</td>
    <td class="colon">:</td>
    <td></td>
</tr>

<tr>
    <td></td>
    <td class="sub">a. Ayah</td>
    <td class="colon">:</td>
    <td>{{ $ayah->nama_lengkap ?? '-' }}</td>
</tr>

<tr>
    <td></td>
    <td class="sub">b. Ibu</td>
    <td class="colon">:</td>
    <td>{{ $ibu->nama_lengkap ?? '-' }}</td>
</tr>

<tr>
    <td class="no">8.</td>
    <td class="label">Pekerjaan orang tua/wali</td>
    <td class="colon">:</td>
    <td></td>
</tr>

<tr>
    <td></td>
    <td class="sub">a. Ayah</td>
    <td class="colon">:</td>
    <td>{{ $ayah->pekerjaan ?? '-' }}</td>
</tr>

<tr>
    <td></td>
    <td class="sub">b. Ibu</td>
    <td class="colon">:</td>
    <td>{{ $ibu->pekerjaan ?? '-' }}</td>
</tr>

<tr>
    <td class="no">9.</td>
    <td class="label">Alamat orang tua/wali</td>
    <td class="colon">:</td>
    <td></td>
</tr>

<tr>
    <td></td>
    <td class="sub">a. Jalan</td>
    <td class="colon">:</td>
    <td>{{ $alamat->jalan ?? '-' }}</td>
</tr>

<tr>
    <td></td>
    <td class="sub">b. Desa</td>
    <td class="colon">:</td>
    <td>{{ $alamat->desa ?? '-' }}</td>
</tr>

<tr>
    <td></td>
    <td class="sub">c. Kecamatan</td>
    <td class="colon">:</td>
    <td>{{ $alamat->kecamatan ?? '-' }}</td>
</tr>

<tr>
    <td></td>
    <td class="sub">d. Kabupaten</td>
    <td class="colon">:</td>
    <td>{{ $alamat->kabupaten ?? '-' }}</td>
</tr>

<tr>
    <td></td>
    <td class="sub">e. Provinsi</td>
    <td class="colon">:</td>
    <td>{{ $alamat->provinsi ?? '-' }}</td>
</tr>

</table>

<br><br>

<table width="100%">
<tr>
    <td>@if($siswa->foto)

        <img
            src="{{ public_path($siswa->foto) }}"
            width="110"
            height="140">

        @else

        <div style="
        width:110px;
        height:140px;
        border:1px solid black;
        text-align:center;
        line-height:140px;
        ">
            Foto 3x4
        </div>

        @endif
    </td>
    <td style="text-align:center;">
        Kepala Sekolah<br><br><br><br>
        (____________________)
    </td>
</tr>
</table>

</body>
</html>