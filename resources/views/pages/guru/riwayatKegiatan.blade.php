@extends('layouts.guru')

@section('title', 'Riwayat Kegiatan')

@section('content')
@vite('resources/js/riwayat-kegiatan.js')

<div class="settings-page">
    <div class="header">
        <div>
            <h1>Riwayat Kegiatan</h1>
            <p>{{ $rombel->nama_rombel }} - Lihat dan kelola semua kegiatan yang telah dibuat</p>
        </div>
    </div>

    <form method="GET" action="/guru/riwayat-kegiatan">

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
            <span>Menampilkan {{ $totalKegiatan }} laporan</span>
        </div>
    </form>

    @if($kegiatanPerTanggal->count() == 0)
            <div class="empty-card">
                Belum ada laporan yang tersimpan
            </div>
        @else
        @foreach($kegiatanPerTanggal as $tanggal => $items)

                <div class="tanggal-card">

                    <div class="tanggal-header">
                        <h3>
                            {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, j F Y') }}
                        </h3>

                        <span>
                            {{ count($items) }} kegiatan
                        </span>

                    </div>

                    @foreach($items as $kegiatan)

                        <div class="item">
                            <div class="info">

                                <div class="top">
                                    <h4>
                                        {{ $kegiatan->elemen->nama_elemen }} - {{ $kegiatan->subElemen->nama_sub_elemen }}
                                    </h4>
                                </div>

                                <div class="laporan-preview">
                                    Aktivitas: {{ $kegiatan->kegiatan }}
                                </div>

                                <div class="laporan-preview">
                                    Catatan: {{ $kegiatan->catatan }}
                                </div>

                            </div>

                            <div class="actions">
                                <button onclick="editKegiatan({{ $kegiatan->id_kegiatan }})">✏️</button>
                                <button onclick="hapusKegiatan({{ $kegiatan->id_kegiatan }})">🗑️</button>
                            </div>

                        </div>

                    @endforeach

                </div>

            @endforeach

            <div id="modalEditKegiatan" class="modal">
                    <div class="modal-content form-card">

                        <h2>Edit Kegiatan</h2>

                        <div class="form-group">
                            <label>Tanggal</label>

                            <input
                                type="date"
                                id="editTanggal"
                            >
                        </div>

                        <div class="form-group">
                            <label>Elemen</label>

                            <select id="editElemen" name="id_elemen">
                                <option value="">
                                    Pilih Elemen
                                </option>

                                @foreach($elemen as $item)

                                    <option value="{{ $item->id_elemen }}">
                                        {{ $item->nama_elemen }}
                                    </option>

                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Sub Elemen</label>

                            <select id="editSubElemen" name="id_sub_elemen">

                                <option value="">
                                    Pilih Sub Elemen
                                </option>

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Kegiatan</label>
                            <textarea rows="5" id="editKegiatanInput" name="kegiatan" placeholder="Jelaskan kegiatan yang dilakukan..."></textarea>
                        </div>

                        <div class="form-group">

                            <label>Catatan</label>

                            <textarea
                                rows="4"
                                id="editCatatan"
                                name="catatan"
                                placeholder="Catatan tambahan..."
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

                            <button type="button" id="btnSimpanModal" class="btn-primary">
                                Simpan Perubahan
                            </button>

                        </div>

                    </div>

                </div>

        @endif

</div>
@endsection