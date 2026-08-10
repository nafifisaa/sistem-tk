@extends('layouts.guru')

@section('title','Data Siswa')

@section('content')
@vite('resources/js/data-siswa.js')

<div class="settings-page">

    <div class="header">

        <div>
            <h1>Data Siswa</h1>

            <p>
                Rekap data siswa dan rapor
            </p>
        </div>

    </div>

    <form method="GET" action="/guru/data-siswa">

        <div class="action-bar">

            <input
                type="text"
                id="searchSiswa"
                placeholder="Cari siswa..."
                class="search-input"
            >

            <select
                name="id_tahun_ajaran"
                onchange="this.form.submit()"
            >

                @foreach($tahunAjaran as $tahun)

                    <option
                        value="{{ $tahun->id_tahun_ajaran }}"
                        {{ $idTahunAjaran == $tahun->id_tahun_ajaran ? 'selected' : '' }}
                    >

                        {{ $tahun->tahun_ajaran }}
                        -
                        {{ $tahun->semester }}

                    </option>

                @endforeach

            </select>

        </div>

    </form>

    <table class="table">

        <thead>

            <tr>

                <th>Siswa</th>

                <th>Kehadiran</th>

                <th>Laporan</th>

                <th>Status</th>

                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

            @foreach($siswa as $item)

                <tr class="row-siswa" data-nama="{{ strtolower($item->nama_lengkap) }}">

                    <td>

                        <strong>
                            {{ $item->nama_lengkap }}
                        </strong>

                    </td>

                    <td>
                        <strong>
                            {{ $item->persenHadir }}%
                        </strong>

                        <div class="presensi-detail">
                            {{ $item->hadir }} hadir
                            • {{ $item->izin }} izin
                            • {{ $item->alfa }} alfa
                        </div>
                    </td>

                    <td>{{ $item->perkembangan_count }} laporan</td>

                    <td>
                        @if($item->statusRapor)
                            <span class="badge-success">
                                Sudah Generate
                            </span>
                        @else
                            <span class="badge-warning">
                                Belum Generate
                            </span>
                        @endif
                    </td>

                    <td>

                        @if($item->statusRapor)

                            <a href="/guru/generate-rapor?id_siswa={{ $item->id_siswa }}&id_tahun_ajaran={{ $idTahunAjaran }}"class="btn-primary">
                                Edit Rapor
                            </a>

                            <a
                                href="/guru/export-rapor/{{ $item->id_siswa }}/{{ $idTahunAjaran }}"
                                class="btn-primary">
                                Export
                            </a>

                        @else

                            <a href="/guru/generate-rapor?id_siswa={{ $item->id_siswa }}&id_tahun_ajaran={{ $idTahunAjaran }}" class="btn-primary">
                                Generate
                            </a>

                        @endif

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection