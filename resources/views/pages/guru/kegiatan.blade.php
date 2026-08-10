@extends('layouts.guru')

@section('title','Kegiatan Pembelajaran')

@section('content')
@vite('resources/js/kegiatan.js')

<div class="settings-page">
    <div class="header">
        <div>
            <h1>Kegiatan Pembelajaran</h1>
            <p>{{ $rombel->nama_rombel }} - Catat kegiatan sesuai CPMK</p>
        </div>
    </div>

    <div class="wrapper">
        {{-- FORM KIRI --}}
        <div class="form-card">
            <h3>Tambah Kegiatan</h3>

            <form>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ date('Y-m-d') }}">
                </div>

                <div class="form-group">

                    <label>Elemen</label>
                    <select id="id_elemen" name="id_elemen">
                        <option>Pilih Elemen</option>
                        @foreach($elemen as $item)
                            <option value="{{ $item->id_elemen }}"> {{ $item->nama_elemen }} </option>
                        @endforeach
                    </select>

                </div>

                <div class="form-group">

                    <label>Sub Elemen</label>
                    <select id="id_sub_elemen" name="id_sub_elemen">
                        <option>
                            Pilih Sub Elemen
                        </option>
                    </select>

                </div>

                <div class="form-group">
                    <label>Kegiatan</label>
                    <textarea rows="5" id="kegiatan" name="kegiatan" placeholder="Jelaskan kegiatan yang dilakukan..."></textarea>
                </div>

                <div class="form-group">
                    <label>Catatan</label>
                    <textarea rows="4" id="catatan" name="catatan" placeholder="Catatan tambahan..."> </textarea>
                </div>

                <button type="button" class="btn-primary" id="tambahDraft">
                    Tambahkan ke Daftar
                </button>

                <button type="button" id="batalEdit" class="btn-secondary" style="display:none;">
                    Batal Edit
                </button>

            </form>
        </div>

        {{-- RIWAYAT KANAN --}}
        <div class="card">

            <div class="header">

                <h3>Riwayat Kegiatan</h3>

                <span id="jumlahDraft">
                    0 kegiatan
                </span>

            </div>

            <div id="draftContainer"></div>
                <div class="empty-state" id="emptyState">

                    Belum ada kegiatan

                </div>

            <button class="btn-primary" id="simpanSemua" style="display:none;">
                Simpan Semua Laporan
            </button>

        </div>

    </div>
</div>

@endsection