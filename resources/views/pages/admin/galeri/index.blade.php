@extends('layouts.app')
@section('title', 'Galeri Kelas')

@section('content')
@vite('resources/js/admin/galeri.js')
    <div class="header">
        <div>
            <h1>Galeri Kegiatan</h1>
            <p>Kelola foto-foto kegiatan yang dapat digunakan untuk rapor</p>
        </div>
    </div>

    <div class="stats-container">
        <div class="card">
            <p>Total Foto</p>
            <h2>{{ $galeri->count() }}</h2>
        </div>

        <div class="card">
            <p>Bulan Ini</p>
            <h2>{{ $bulanIni }}</h2>
        </div>
    </div>

    <div class="action-bar">

        <form method="GET" action="/admin/galeri" class="gallery-filter">
            <input type="text" name="search" placeholder="Cari judul kegiatan..." class="search-input" value="{{ request('search') }}">

            <select name="id_rombel" class="filter-select" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                    @foreach ($rombel as $r)
                        <option value="{{ $r->id_rombel }}" {{ request('id_rombel') == $r->id_rombel ? 'selected' : '' }}>
                            {{ $r->nama_rombel }}
                        </option>
                    @endforeach
            </select>
        </form>
        <div class="actions-right">
            <a href="/admin/galeri/create" class="btn-primary">⬆️ Unggah Foto</a>
        </div>
    </div>

    <div class="main-grid">

        @foreach ($galeri as $g)
            <div class="card">
                <div class="gallery-image">
                    <img src="{{ url('image/galeri/'.$g->foto) }}" alt="{{ $g->judul_kegiatan }}">
                </div>

                <div class="gallery-content">
                    <div class="header">
                        <h4>{{ $g->judul_kegiatan }}</h4>
                        <span class="edit-icon">
                            <a href="/admin/galeri/edit/{{ $g->id_galeri }}">✏️</a>
                            <button class="delete-icon" onclick="confirmDelete({{ $g->id_galeri }})">🗑️</button>
                        </span>
                    </div>

                    <div class="footer">
                        <span class="badge">
                            {{ $g->rombel->nama_rombel ?? 'Semua Kelas' }}
                        </span>

                        <span class="date">
                            {{ $g->tanggal }}
                        </span>
                    </div>
                </div>
            </div>            
        @endforeach

        <div class="modal" id="deleteModal">
            <div class="modal-content">
                <h3>Hapus Pengguna</h3>
                <p>Yakin ingin menghapus pengguna ini?</p>

                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <div class="modal-actions">
                        <button type="button" onclick="closeModal()" class="btn-secondary">Batal</button>
                        <button type="submit" class="btn-primary btn-delete">Hapus</button>
                </div>
                </form>
            </div>

        </div>
    </div>
@endsection