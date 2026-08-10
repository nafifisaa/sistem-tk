@extends('layouts.guru')

@section('title', 'Presensi QR')

@section('content')
@vite('resources/js/presensi.js')
@vite('resources/js/qr-scanner.js')

<div class="settings-page">
    <div class="header">
        <div>
            <h1>Absensi QR Code</h1>
            <p>{{ $rombel->nama_rombel }} - {{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="main-grid">

        <div class="card">
            <h2>{{ $hadir }}</h2>
            <p>Hadir</p>
        </div>

        <div class="card">
            <h2>{{ $tidakHadir }}</h2>
            <p>Tidak Hadir</p>
        </div>

        <div class="card">
            <h2>{{ $sakit }}</h2>
            <p>Sakit</p>
        </div>

    </div>

    <div class="wrapper">

        {{-- KIRI --}}
        <div class="scanner-section">

            <div class="header">
                <h3>QR Code Scanner</h3>
            </div>

            <div class="scanner-box">

                <div id="reader"></div>

            </div>

            <div class="manual-input">

                <input
                    type="text"
                    placeholder="Masukkan kode siswa"
                >

                <button>
                    Submit
                </button>

            </div>

        </div>

        {{-- KANAN --}}
        <div class="presensi-section">

            <h3>Presensi Manual</h3>

            @foreach($siswa as $item)

                <div class="siswa-card">

                    <div>

                        <strong>
                            {{ $item->nama_lengkap }}
                        </strong>

                    </div>

                    <div class="aksi-presensi" data-siswa="{{ $item->id_siswa }}">

                        <button
                            onclick="setStatus({{ $item->id_siswa }},'hadir',this)"
                        >
                            ✓
                        </button>

                        <button
                            onclick="setStatus({{ $item->id_siswa }},'tidak_hadir',this)"
                        >
                            ✕
                        </button>

                        <button
                            onclick="setStatus({{ $item->id_siswa }},'sakit',this)"
                        >
                            🕒
                        </button>

                    </div>

                </div>

            @endforeach

            <button class="btn-primary" onclick="simpanPresensi()">
                Simpan Presensi
            </button>

        </div>

    </div>

    <script>
        window.dataSiswa = @json(
            $siswa->map(function($s){

                return [
                    'id' => $s->id_siswa,
                    'nama' => $s->nama_lengkap
                ];

            })
        );
    </script>
</div>

@endsection