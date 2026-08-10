@extends('layouts.app')
@section('title', 'Edit Foto Kegiatan')

@section('content')
    <div class="form-page">
        <h1>Edit Foto Kegiatan</h1>
        <p>Ubah informasi foto kegiatan</p>
    </div>

    <div class="form-wrapper">
        <div class="form-card">
            <form action="/admin/galeri/edit/{{ $galeri->id_galeri }}" method="POST" enctype="multipart/form-data">
                @csrf
            
                <div class="form-group">
                    <label>Judul Kegiatan</label>
                    <input type="text" name="judul_kegiatan" value="{{ $galeri->judul_kegiatan }}">
                </div>

                <div class="form-group">
                    <label>Kelas</label>

                    <select name="id_rombel">
                        <option value="">Semua Kelas</option>
                            @foreach ($rombel as $r)
                                <option value="{{ $r->id_rombel }}" {{ $galeri->id_rombel == $r->id_rombel ? 'selected' : '' }}>
                                    {{ $r->nama_rombel }}
                                </option>
                            @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $galeri->tanggal }}">
                </div>

                <div class="form-group">
                    <label>Foto</label>
                    <input type="file" name="foto">
                    @if($galeri->foto)
                        <img src="{{ url('/galeri/foto/' . urlencode($galeri->foto)) }}" width="150" style="margin-top:10px; border-radius:10px;">
                    @endif
                </div>

                <!-- Button -->
                <div class="form-actions">
                    <a href="/admin/galeri" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection