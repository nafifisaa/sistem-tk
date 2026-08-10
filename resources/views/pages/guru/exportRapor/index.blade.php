@extends('layouts.guru')

@section('title','Export Rapor')

@section('content')

<div class="settings-page">

    <div class="header">

        <h1>Export Rapor</h1>

    </div>

    <form>

        <select
            name="id_tahun_ajaran"
            onchange="this.form.submit()"
        >

            @foreach($tahunAjaran as $item)

                <option
                    value="{{ $item->id_tahun_ajaran }}"
                    {{ $idTahunAjaran == $item->id_tahun_ajaran ? 'selected' : '' }}
                >

                    {{ $item->tahun_ajaran }}
                    -
                    {{ $item->semester }}

                </option>

            @endforeach

        </select>

    </form>

    <table class="table">

        <thead>

            <tr>

                <th>Nama</th>

                <th>Status</th>

                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

        @foreach($siswa as $item)

            <tr>

                <td>

                    {{ $item->nama_lengkap }}

                </td>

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

                    <a
                        class="btn-primary"
                        href="/guru/export-rapor/{{ $item->id_siswa }}/{{ $idTahunAjaran }}"
                    >

                        Export

                    </a>

                    @endif

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endsection