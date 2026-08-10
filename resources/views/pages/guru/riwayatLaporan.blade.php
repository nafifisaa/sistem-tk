@extends('layouts.guru')

@section('title', 'Riwayat Laporan')

@section('content')
@vite('resources/js/riwayat-laporan.js')

<div class="settings-page">
    <div class="header">
        <div>
            <h1>Riwayat Laporan Harian</h1>
            <p>{{ $rombel->nama_rombel }} - Lihat dan kelola semua laporan yang telah dibuat</p>
        </div>
    </div>

    <form method="GET" action="/guru/riwayat-laporan">

        <div class="filter-grid">

            <div class="filter-group">
                <label>Cari Laporan</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa, aktivitas, atau catatan...">
            </div>

            <div class="filter-group">
                <label>Filter Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}">
            </div>

            <button type="submit" class="btn-search">
                Cari
            </button>

        </div>

        <div class="footer">
            <span>Menampilkan {{ $totalLaporan }} laporan</span>
        </div>

    </form>

    {{-- CARD TANGGAL --}}

    @if($laporanPerTanggal->count() == 0)

        <div class="empty-card">
            Belum ada laporan yang tersimpan
        </div>

    @else

        @foreach($laporanPerTanggal as $tanggal => $items)

            <div class="card">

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

                            <div class="laporan-preview">
                                {{ $laporan->elemen->nama_elemen }}
                            </div>

                            <div class="laporan-preview">
                                Aktivitas:
                                {{ $laporan->aktivitas }}
                            </div>

                            <div class="laporan-preview">
                                Catatan:
                                {{ $laporan->catatan }}
                            </div>

                        </div>

                        <div class="laporan-actions">

                            <button onclick="editLaporan({{ $laporan->id_perkembangan_siswa }})">✏️</button>

                            <button onclick="hapusLaporan({{ $laporan->id_perkembangan_siswa }})">🗑️</button>

                        </div>

                    </div>

                @endforeach

                <div id="modalEditLaporan" class="modal">
                    <div class="modal-content form-card">

                        <h2>Edit Laporan Harian</h2>

                        <div class="form-group">
                            <label>Tanggal</label>

                            <input
                                type="date"
                                id="editTanggal"
                            >
                        </div>

                        <div class="form-group">
                            <label>Mood</label>

                            <select id="editMood">
                                <option value="Sangat Ceria">
                                    Sangat Ceria
                                </option>

                                <option value="Ceria">
                                    Ceria
                                </option>

                                <option value="Biasa">
                                    Biasa
                                </option>

                                <option value="Kurang Ceria">
                                    Kurang Ceria
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Elemen</label>
                            <select id="editElemen" name="id_elemen" required>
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

                            <select id="editSubElemen" name="id_sub_elemen" required>
                                <option value="">Pilih Sub Elemen</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Aktivitas</label>

                            <textarea
                                id="editAktivitas"
                            ></textarea>
                        </div>

                        <div class="form-group">
                            <label>Catatan</label>

                            <textarea
                                id="editCatatan"
                            ></textarea>
                        </div>

                        <div class="form-actions">

                            <button
                                type="button"
                                id="btnBatalModal"
                                class="btn-secondary"
                            >
                                Batal
                            </button>

                            <button
                                type="button"
                                id="btnSimpanModal"
                                class="btn-primary"
                            >
                                Simpan Perubahan
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        @endforeach

    @endif
</div>

@endsection