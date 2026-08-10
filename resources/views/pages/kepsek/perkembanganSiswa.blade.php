@extends('layouts.kepsek')
@section('title','Perkembangan Siswa')

@section('content')
<div class="header">
    <div>
        <h1>Monitoring Perkembangan Siswa</h1>
        <p>Pantau perkembangan siswa berdasarkan laporan observasi guru</p>
    </div>
</div>


<div class="card-container">

    <div class="card">
        <p>Total Siswa</p>
        <h2>{{ $totalSiswa }}</h2>
    </div>

    <div class="card">
        <p>Sudah Lengkap</p>
        <h2>{{ $sudahLengkap }}</h2>
    </div>

    <div class="card">
        <p>Perlu Dilengkapi</p>
        <h2>{{ $perluDilengkapi }}</h2>
    </div>

    <div class="card">
        <p>Belum Ada Observasi</p>
        <h2>{{ $belumObservasi }}</h2>
    </div>

</div>

<div class="action-bar">

        <form method="GET" action="/kepsek/perkembangan-siswa" class="gallery-filter">
            <input type="text" name="search" placeholder="Cari nama siswa..." class="search-input" value="{{ request('search') }}">

            <select name="id_rombel" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                    @foreach ($rombel as $r)
                        <option value="{{ $r->id_rombel }}" {{ request('id_rombel') == $r->id_rombel ? 'selected' : '' }}>
                            {{ $r->nama_rombel }}
                        </option>
                    @endforeach
            </select>
        </form>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nomor Induk</th>
                <th>Nama Lengkap</th>
                <th>Kelas</th>
                <th>Observasi</th>
                <th>Progress</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @foreach($siswa as $item)

            @php

                $jumlahElemen = $item->perkembangan
                    ->pluck('id_elemen')
                    ->unique()
                    ->count();

                $persen = $totalElemen > 0
                    ? round(($jumlahElemen / $totalElemen) * 100)
                    : 0;

                if($persen == 0){
                    $status = 'Belum';
                    $class = 'danger';
                }elseif($persen < 100){
                    $status = 'Proses';
                    $class = 'warning';
                }else{
                    $status = 'Lengkap';
                    $class = 'success';
                }

            @endphp

            <tr>

                <td>{{ $item->nomor_induk }}</td>

                <td>{{ $item->nama_lengkap }}</td>

                <td>
                    <span class="badge">
                        {{ $item->rombel->nama_rombel }}
                    </span>
                </td>

                <td>
                    {{ $jumlahElemen }} / {{ $totalElemen }}
                    Elemen
                </td>

                <td>

                    <div class="progress-bar">
                        <div
                            class="progress-fill"
                            style="width: {{ $persen }}%;"
                        ></div>
                    </div>

                    <small>{{ $persen }}%</small>

                </td>

                <td>
                    <span class="status {{ $class }}">
                        {{ $status }}
                    </span>
                </td>

            </tr>

            @endforeach
        </tbody>
    </table>
</div>

@endsection