@extends('layouts.kepsek')
@section('title', 'Pengaturan Sistem')

@section('content')

    <div class="card-container">

        <div class="card">
            <p>Total Siswa</p>
            <h2>{{ $totalSiswa }}</h2>
            <span>{{ $totalWaliKelas }} kelas</span>
        </div>

        <div class="card">
            <p>Total Guru</p>
            <h2>{{ $totalGuru }}</h2>
            <span>Wali kelas</span>
        </div>

        <div class="card">
            <p>Kehadiran Hari Ini</p>
            <h2>{{ $hadirHariIni }}</h2>
            <span>dari {{ $totalSiswa }} siswa</span>
        </div>

        <div class="card">
            <p>Laporan Guru Hari Ini</p>
            <h2>{{ $guruIsiLaporan }}</h2>
            <span>dari {{ $totalGuru }} guru</span>
        </div>
    </div>

    <div class="dashboard-row">

        <div class="dashboard-left">
            <div class="card">
                <h3>Kehadiran Mingguan</h3>
                <div class="chart-wrapper">
                    <canvas id="chartKehadiran"></canvas>
                </div>
             </div>

        </div>

        <div class="dashboard-right">
            <div class="card">
                <h3>Ringkasan Kelas</h3>
                    @foreach($ringkasanKelas as $kelas)
                        <div class="top">
                            <div class="kelas-icon">
                                {{ substr($kelas->nama_rombel,-1) }}
                            </div>

                            <div class="kelas-info">
                                <strong>{{ $kelas->nama_rombel }}</strong>
                                <p>
                                    {{ $kelas->siswa->count() }} siswa
                                    @if($kelas->guruRombel->first())
                                        •
                                        {{ $kelas->guruRombel->first()->guru->nama_lengkap }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endforeach
            </div>
        </div>
    </div>

    <div class="dashboard-row">
        <div class="dashboard-left">
            <div class="card">
                <h3>Performa Kegiatan Tiap Kelas Per Hari</h3>
                <div class="chart-wrapper">
                    <canvas id="chartPerforma"></canvas>
                </div>

            </div>
        </div>

        <div class="dashboard-right">
            <div class="card">
                <h3>Progress Pengisian Laporan</h3>

                @foreach($progressGuru as $guru)
                    <div class="progress-item">
                        <div class="progress-header">
                            <span>{{ $guru['nama'] }}</span>
                            <span>{{ $guru['progress'] }}%</span>
                        </div>

                        <div class="progress-track">
                            <div class="progress-fill" style="width: {{ $guru['progress'] }}%;"></div>
                        </div>

                        <small>
                            {{ $guru['jumlah'] }}/{{ $guru['total'] }} laporan siswa
                            kegiatan hari ini
                        </small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

<script>

window.dashboardData = {
    hari: @json($hari),
    hadir: @json($hadir),
    izin: @json($izin),
    sakit: @json($sakit),
    performa: @json($performaKelas)
};
</script>
@vite('resources/js/kepsek/dashboard.js')
@endsection