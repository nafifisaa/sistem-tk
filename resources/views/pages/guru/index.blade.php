@extends('layouts.guru')
@section('title', 'Laporan Harian')

@section('content')
@vite('resources/js/guru-laporan.js')

<div class="settings-page">
    <div class="header">
        <div>
            <h1>Laporan Harian Siswa</h1>
            <p>{{ $rombel->nama_rombel }} - Catat perkembangan siswa setiap hari</p>
        </div>
    </div>

    <div class="wrapper">

        {{-- FORM KIRI --}}
        <div class="form-card">

            <h3>Tambah Laporan</h3>

            <div class="form-group">
                <label>Tanggal</label>
                <input
                    type="date"
                    id="tanggal"
                    value="{{ date('Y-m-d') }}"
                >
            </div>

            <div class="form-group">
                <label>Pilih Siswa</label>

                <select id="id_siswa">
                    <option value="">Pilih Siswa</option>

                    @foreach($siswa as $s)
                        <option value="{{ $s->id_siswa }}">
                            {{ $s->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>

            

            <div id="detail-form" style="display:none;">

                <div class="form-group">
                    <label>Elemen</label>
                    <select id="elemen" name="id_elemen" required>
                        <option value="">Pilih Elemen</option>

                        @foreach($elemen as $item)
                            <option value="{{ $item->id_elemen }}">
                                {{ $item->nama_elemen }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Sub Elemen</label>

                    <select id="subElemen" name="id_sub_elemen" required>
                        <option value="">Pilih Sub Elemen</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Mood / Suasana Hati</label>

                    <select id="mood">
                        <option>Sangat Ceria</option>
                        <option>Ceria</option>
                        <option>Biasa</option>
                        <option>Sedih</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Aktivitas Hari Ini</label>

                    <textarea
                        id="aktivitas"
                        rows="4"
                        placeholder="Contoh: Bermain puzzle, menggambar"
                    ></textarea>
                </div>

                <div class="form-group">
                    <label>Catatan Tambahan</label>

                    <textarea
                        id="catatan"
                        rows="3"
                        placeholder="Catatan khusus tentang anak..."
                    ></textarea>
                </div>

                <button type="button" class="btn-primary" id="tambahDraft">
                    Tambahkan ke Daftar
                </button>
                <button type="button" id="batalEdit" class="btn-secondary" style="display:none;">
                    Batal Edit
                </button>

            </div>

        </div>

        {{-- PANEL KANAN --}}
        <div class="card">

            <div class="header">
                <h3>Laporan Hari Ini</h3>

                <span id="jumlahDraft">
                    0 siswa
                </span>
            </div>

            <div id="draftContainer"></div>

                <div class="empty-state" id="emptyState">
                    Belum ada laporan ditambahkan
                </div>

            <button class="btn-primary" id="simpanSemua" style="display:none;">
                Simpan Semua Laporan
            </button>

        </div>

    </div>

        {{-- RIWAYAT
        <div class="riwayat">

        
            <div class="riwayat-header">
                <h1>Riwayat Laporan Harian</h1>
            </div>

            <form method="GET" action="/guru/laporan/riwayat" class="filter-card">

                <div class="filter-grid">

                    <div class="filter-group">
                        <label>Cari Laporan</label>
                        <input
                            type="text" name="search" placeholder="Cari nama siswa, aktivitas, atau catatan...">
                    </div>

                    <div class="filter-group">
                        <label>Filter Tanggal</label>
                        <input type="date" name="tanggal">
                    </div>

                    <button type="submit" class="btn-search">
                        Cari
                    </button>

                </div>

                <div class="filter-footer">
                    <span>Menampilkan {{ $totalLaporan }} laporan</span>
                </div>

            </form>

            @if($laporanPerTanggal->count() == 0)

                <div class="empty-card">
                    Belum ada laporan yang tersimpan
                </div>

            @else

                @foreach($laporanPerTanggal as $tanggal => $items)

                    <div class="tanggal-card">

                        <div class="tanggal-header">

                            <h3>
                                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, j F Y') }}
                            </h3>

                            <span>
                                {{ count($items) }} laporan
                            </span>

                        </div>

                        @foreach($items as $laporan)

                            <div class="item">

                                <div class="info">

                                    <div class="top">

                                        <h4>
                                            {{ $laporan->siswa->nama_lengkap }}
                                        </h4>

                                        <span class="badge-mood">
                                            {{ $laporan->mood }}
                                        </span>

                                    </div>

                                    <div class="preview">
                                        Aktivitas:
                                        {{ $laporan->aktivitas }}
                                    </div>

                                    <div class="preview">
                                        Catatan:
                                        {{ $laporan->catatan }}
                                    </div>

                                </div>

                                <div class="actions">
                                    <button onclick="editLaporan({{ $laporan->id_perkembangan_siswa }})">✏️</button>

                                    <button onclick="hapusLaporan({{ $laporan->id_perkembangan_siswa }})">🗑️</button>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @endforeach

            @endif
        </div> --}}
</div>
@endsection