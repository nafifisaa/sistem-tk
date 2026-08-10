@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
    <div class="dashboard">

        {{-- Header --}}
        <div class="header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Analitik dan monitoring sistem secara menyeluruh.</p>
            </div>
        </div>

        {{-- Cards --}}
        <div class="card-container">
            <div class="card">
                <p>Total Siswa</p>
                <h2>{{ $totalSiswa }}</h2>
                <span>{{ $totalKelas }} Kelas</span>
            </div>

            <div class="card">
                <p>Total Guru</p>
                <h2>{{ $totalGuru }}</h2>
            </div>

            <div class="card">
                <p>Laporan Bulan Ini</p>
                <h2>{{ $totalLaporan }}</h2>
                <span>Laporan dibuat bulan ini</span>
            </div>

            <div class="card">
                <p>Rata-rata Kehadiran</p>
                <h2>{{ $rataKehadiran }}%</h2>
            </div>
        </div>

        {{-- Chart --}}
        <div class="chart-container">
            <div class="card">
                <h3>Kehadiran Mingguan</h3>
                <canvas id="chartKehadiran"></canvas>
            </div>
    
            <div class="card">
                <h3>Distribusi Siswa Per Kelas</h3>
                <canvas class="chart-wrapper" id="chartDistribusi"></canvas>
            </div>
        </div>

        <div class="chart-container">
            <div class="card">
                <h3>Laporan Harian Bulanan</h3>
                <canvas id="chartLaporan"></canvas>
            </div>

            <div class="card">
                <h3>Kinerja Guru (Top 6)</h3>
                <canvas id="chartGuru"></canvas>
            </div>
        </div>
    </div>

    <script>
        const kehadiran = @json($kehadiranMingguan);
        const distribusi = @json($distribusiSiswa);
        const laporanBulanan = @json($laporanBulanan);
        const kinerjaGuru = @json($kinerjaGuru);
    </script>

    @vite('resources/js/admin/dashboard.js')
@endsection