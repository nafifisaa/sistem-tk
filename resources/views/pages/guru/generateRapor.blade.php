@extends('layouts.guru')

@section('title', 'Generate Rapor')

@section('content')
@vite('resources/js/generate-rapor.js')

<div class="settings-page">

    <div class="header">
        <div>
            <h1>Generate Rapor</h1>
            <p>
                {{ $rombelGuru->nama_rombel }} - Rangkum laporan harian menjadi narasi rapor
            </p>
        </div>
    </div>

    <form method="GET" action="/guru/generate-rapor">

        <div class="filter-grid">
            <div class="filter-group">
                <label>Siswa</label>
                <select name="id_siswa" required>
                    <option value="">
                        Pilih Siswa
                    </option>

                    @foreach($siswa as $item)
                        <option value="{{ $item->id_siswa }}" {{ isset($idSiswaDipilih) && $idSiswaDipilih == $item->id_siswa ? 'selected' : '' }}>
                            {{ $item->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="filter-group">
                <label>Pilih Periode</label>
                <select name="id_tahun_ajaran" required>
                    @foreach($tahunAjaran as $item)
                        <option
                            value="{{ $item->id_tahun_ajaran }}"
                            {{
                                request('id_tahun_ajaran', optional($tahunAjaranAktif)->id_tahun_ajaran)
                                == $item->id_tahun_ajaran
                                ? 'selected'
                                : ''
                            }}
                        >
                            {{ $item->tahun_ajaran }} - {{ $item->semester }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <button type="submit" class="btn-primary">
            Muat Data
        </button>

        @if(isset($pesan))
            <div class="alert-warning">
                {{ $pesan }}
            </div>
        @endif
    </form>


    <form action="/guru/rapor/simpan" method="POST">
        @csrf
        <input type="hidden" id="id_siswa_generate" name="id_siswa" value="{{ $idSiswaDipilih }}">
        <input type="hidden" id="id_tahun_ajaran_generate" name="id_tahun_ajaran" value="{{ request('id_tahun_ajaran') }}">

        @if(isset($laporanPerElemen) && count($laporanPerElemen) > 0)

            @foreach($laporanPerElemen as $idElemen => $items)
                <div class="card">
                    <div class="top">
                        <div>
                            <h3>
                                {{ $items->first()->elemen->nama_elemen }}
                            </h3>
                            <p>
                                {{ count($items) }}
                                aktivitas
                            </p>
                        </div>
                    </div>

                    @foreach($items as $laporan)
                        <div class="item">
                            <div>
                                <strong>
                                    {{ $laporan->subElemen->nama_sub_elemen }}
                                </strong>

                                <div class="laporan-preview">
                                    {{ $laporan->aktivitas }}
                                </div>

                                <div class="laporan-preview">
                                    {{ $laporan->catatan }}
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="form-group">
                        <label>
                            Narasi Rapor
                        </label>
                        <textarea id="narasi-{{ $idElemen }}" name="narasi[{{ $idElemen }}]" rows="5">{{ $rapor[$idElemen]->narasi ?? '' }}</textarea>
                    </div>

                    <div class="form-group">

                        <label>Foto Kegiatan</label>
                        <div id="preview-{{ $idElemen }}" class="preview-foto">
                            @if(isset($rapor[$idElemen]) && $rapor[$idElemen]->foto)
                                <img src="/galeri/foto/{{ $rapor[$idElemen]->foto }}">
                            @else
                                Belum ada foto dipilih
                            @endif
                        </div>
                        
                        <input type="hidden" id="foto-{{ $idElemen }}" name="foto[{{ $idElemen }}]" value="{{ $rapor[$idElemen]->foto ?? '' }}">
                    </div>

                    <div class="form-actions">
                        <button type="button" class="btn-secondary btn-pilih-foto" data-elemen="{{ $idElemen }}">
                            Pilih Foto
                        </button>
                        <button type="button" class="btn-primary btn-generate-ai" data-elemen="{{ $idElemen }}">
                            Generate AI
                        </button>
                    </div>
                </div>
            @endforeach
        

        <button
            type="submit" class="btn-primary">
            Simpan Rapor
        </button>

        @else

        <div class="empty-state">
            Pilih siswa terlebih dahulu
        </div>
        @endif
    </form>

    </div>
</div>

<div id="modalFoto" class="modal">
    <div class="modal-content modal-galeri">
        <div class="header">
            <div>
                <h3>Pilih Foto Kegiatan</h3>
                <p>Pilih foto dari galeri atau unggah foto baru</p>
            </div>
            <button type="button" id="btnTutupModal" class="close-modal"> ✕ </button>
        </div>

        <div class="modal-tab">
            <button type="button" id="tabGaleri" class="tab-btn active">
                Galeri Admin
            </button>

            <button type="button" id="tabUpload" class="tab-btn">
                Upload Baru
            </button>
        </div>

        <div id="panelGaleri">
            <div class="action-bar">
                <input type="text" id="searchFoto" placeholder="Cari foto..." class="search-input">
                <select id="filterKelas">
                    <option value="">Semua Kelas</option>

                    @foreach($rombel as $r)
                        <option value="{{ strtolower($r->nama_rombel) }}">
                            {{ $r->nama_rombel }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="galeriContainer" class="main-grid" >

                <!-- nanti diisi JS -->

            </div>
        </div>

        <div id="panelUpload" style="display:none;">

            <div class="preview-foto" id="previewUpload">
                Belum ada foto dipilih
            </div>

            <button
                type="button"
                class="btn-secondary"
                id="btnUploadBaru"
            >
                Pilih dari Komputer
            </button>

            <input
                type="file"
                id="uploadFile"
                hidden
                accept="image/*"
            >

        </div>

        <div class="footer">
            <button type="button" id="btnBatalFoto" class="btn-secondary">
                Batal
            </button>

            <button type="button" id="btnPilihFoto" class="btn-primary">
                Pilih Foto
            </button>
        </div>
    </div>

</div>

@endsection