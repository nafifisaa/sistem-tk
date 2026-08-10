@extends('layouts.kepsek')

@section('title','Kinerja Guru')

@section('content')

<div class="header">
    <div>
        <h1>Monitoring Kinerja Guru</h1>
        <p>Pantau produktivitas guru berdasarkan laporan yang diinput.</p>
    </div>
</div>

<div class="periode-filter">

    <a href="?periode=minggu"
       class="periode-btn {{ $periode=='minggu' ? 'active' : '' }}">
        Minggu Ini
    </a>

    <a href="?periode=bulan"
       class="periode-btn {{ $periode=='bulan' ? 'active' : '' }}">
        Bulan Ini
    </a>

    <a href="?periode=semester"
       class="periode-btn {{ $periode=='semester' ? 'active' : '' }}">
        Semester Ini
    </a>

</div>

<div class="stats-container">

    <div class="card">
        <p>Laporan Harian</p>
        <h2>{{ $totalLaporan }}</h2>
        <span>Total laporan perkembangan</span>
    </div>

    <div class="card">
        <p>Kegiatan Pembelajaran</p>
        <h2>{{ $totalKegiatan }}</h2>
        <span>Total kegiatan guru</span>
    </div>

    <div class="card">
        <p>Guru Aktif</p>
        <h2>{{ $guruAktif }}</h2>
        <span>dari {{ $totalGuru }} guru</span>
    </div>

</div>

<div class="card">

    <h2>Kelengkapan Administrasi Rombel</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Kelas</th>
                    <th>Guru</th>
                    <th>Laporan</th>
                    <th>Kegiatan</th>
                    <th>Presensi</th>
                    <th>Kelengkapan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
            @foreach($rincianAdministrasi as $item)
                <tr>

                    <td>
                        <span class="badge">
                            {{ $item['kelas'] }}
                        </span>
                    </td>

                    <td>
                        @foreach($item['guru'] as $guru)
                            {{ $guru }}

                            @if(!$loop->last)
                                <br>
                            @endif
                        @endforeach    
                    </td>

                    <td>
                        {{ $item['laporan'] }}%
                    </td>

                    <td>
                        {{ $item['kegiatan'] }}%
                    </td>

                    <td>
                        {{ $item['presensi'] }}%
                    </td>

                    <td>
                        <div class="progress-bar">
                            <div
                                class="progress-fill"
                                style="width: {{ $item['total'] }}%;">
                            </div>
                        </div>
                        {{ $item['total'] }}%
                    </td>

                    <td>
                        <span class="status">
                            {{ $item['status'] }}
                        </span>
                    </td>
                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>

<div class="card">

        <h2>Kontribusi Guru</h2>

        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>Kelas</th>

                        <th>Guru</th>

                        <th>Laporan</th>

                        <th>Kegiatan</th>

                        <th>Presensi</th>

                        <th>Total</th>

                    </tr>

                </thead>

                <tbody>

                @foreach($kontribusiGuru as $kelas)

                    @foreach($kelas['guru'] as $guru)

                    <tr>
                        <td>

                            {{ $guru['nama'] }}

                        </td>

                        <td>

                            {{ $kelas['kelas'] }}

                        </td>


                        <td>

                            {{ $guru['laporan'] }}

                        </td>

                        <td>

                            {{ $guru['kegiatan'] }}

                        </td>

                        <td>

                            {{ $guru['presensi'] }}

                        </td>

                        <td>

                            {{ $guru['total'] }}

                        </td>

                    </tr>

                    @endforeach

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endsection