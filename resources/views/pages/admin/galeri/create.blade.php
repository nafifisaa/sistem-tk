@extends('layouts.app')
@section('title', 'Upload Galeri')

@section('content')
    <div class="form-page">

        <div class="header">
            <div>
                <h1>Upload Foto Kegiatan</h1>
                <p>Tambahkan dokumentasi kegiatan sekolah</p>
            </div>
        </div>
    
        <div class="form-wrapper">
            <div class="form-card">
                @if($errors->any())
                    <div style="color:red; margin-bottom: 16px;">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="/admin/galeri/store" method="POST" enctype="multipart/form-data">
                    @csrf
    
                    <div class="form-group">
                        <label>Judul Kegiatan</label>
                        <input type="text" name="judul_kegiatan">
                    </div>

                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="id_rombel">
                            <option value="">Semua Kelas</option>
                            @foreach ($rombel as $r)
                                <option value="{{ $r->id_rombel }}">{{ $r->nama_rombel }}</option>
                            @endforeach
                        </select>
                    </div>
            
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal">
                    </div>

                    <div class="form-group">
                        <label>Foto</label>
                        <input type="file" name="foto">
                    </div>
            
                    <div class="form-actions">
                        <a href="/admin/galeri" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary">Upload Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection