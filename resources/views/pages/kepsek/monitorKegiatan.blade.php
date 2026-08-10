@extends('layouts.kepsek')

@section('title','Monitoring Kegiatan')

@section('content')

<div class="header">
    <div>
        <h1>Monitoring Kegiatan Guru</h1>
        <p>Pantau aktivitas guru berdasarkan kegiatan yang diinput.</p>
    </div>
</div>

<div class="card-container">

    <div class="card">
        <p>Kegiatan Hari Ini</p>
        <h2>{{ $totalKegiatan }}</h2>
        <span>Total kegiatan pembelajaran</span>
    </div>

    <div class="card">
        <p>Guru Menginput</p>
        <h2>{{ $guruAktif }}</h2>
        <span>Guru aktif hari ini</span>
    </div>

    <div class="card">
        <p>Kelas Aktif</p>
        <h2>{{ $kelasAktif }}</h2>
        <span>Kelas yang memiliki kegiatan</span>
    </div>
</div>

<div class="action-bar">
        <form method="GET" action="/kepsek/monitor-kegiatan" class="gallery-filter">
            <input type="text" name="search" placeholder="Cari kegiatan..." class="search-input" value="{{ request('search') }}">

            <div class="filter-group">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="filter-select" onchange="this.form.submit()">
            </div>
        </form>
</div>

<div class="table-container">
    <table>

        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Guru</th>
                <th>Kelas</th>
                <th>Elemen</th>
                <th>Sub Elemen</th>
                <th>Kegiatan</th>
                <th>Catatan</th>
            </tr>
        </thead>

        <tbody>

            @forelse($kegiatan as $item)

            <tr>

                <td>
                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                </td>

                <td>
                    {{ $item->guru->nama_lengkap }}
                </td>

                <td>
                    {{ optional($item->guru->guruRombel->first()->rombel)->nama_rombel ?? '-' }}
                </td>

                <td>
                    {{ $item->elemen->nama_elemen }}
                </td>

                <td>
                    {{ $item->subElemen->nama_sub_elemen }}
                </td>

                <td>
                    {{ \Illuminate\Support\Str::limit($item->kegiatan, 50) }}
                </td>

                <td>
                    {{ \Illuminate\Support\Str::limit($item->catatan, 50) }}
                </td>

            </tr>

            @empty

            <tr>
                <td colspan="7" style="text-align:center">
                    Belum ada kegiatan.
                </td>
            </tr>

            @endforelse

        </tbody>

    </table>
</div>
@endsection

