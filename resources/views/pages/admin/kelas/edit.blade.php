@extends('layouts.app')
@section('title', 'Edit data kelas')

@section('content')
    <div class="form-page">
        <h1>Edit Data Kelas</h1>
        <p>Ubah informasi data kelas</p>
    </div>

    <div class="form-wrapper">
        <div class="form-card">
            
            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/admin/kelas/edit/{{ $kelas->id_rombel }}" method="POST">
                @csrf
            
                <div class="form-group">
                    <label>Nama Kelas</label>
                    <input type="text" name="nama_rombel" value="{{ $kelas->nama_rombel}}">
                </div>

                <div class="form-group">
                    <label>Ruang Kelas</label>
                    <input type="text" name="ruang_kelas" value="{{ $kelas->ruang_kelas }}">
                </div>

                <div class="form-group">
                    <label>Tingkat</label>
                    <select name="tingkat">
                        <option value="A" {{ $kelas->tingkat == 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ $kelas->tingkat == 'B' ? 'selected' : '' }}>B</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Kapasitas</label>
                    <input type="number" name="kapasitas" value="{{ $kelas->kapasitas }}">
                </div>

                <div class="form-group">
                    <label>Tahun Ajaran</label>
                    <select name="id_tahun_ajaran">
                        @foreach ($tahun as $t)
                            <option value="{{ $t->id_tahun_ajaran }}" {{ $kelas->id_tahun_ajaran == $t->id_tahun_ajaran ? 'selected' : '' }}>{{ $t->tahun_ajaran }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Guru Utama (Wali Kelas)</label>
                    <select name="guru_utama">
                        <option value="">Pilih Guru</option>
                        @foreach ($guru as $g)
                            <option value="{{ $g->id_guru }}" {{ old('guru_utama', $guru_utama->id_guru ?? '') == $g->id_guru ? 'selected' : '' }}>{{ $g->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Guru Pendamping</label>
                    <select name="guru_pendamping">
                        <option value="">Pilih Guru</option>
                        @foreach ($guru as $g)
                            <option value="{{ $g->id_guru }}" {{ old('guru_pendamping', $guru_pendamping->id_guru ?? '') == $g->id_guru ? 'selected' : '' }}>{{ $g->nama_lengkap }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Button -->
                <div class="form-actions">
                    <a href="/admin/kelas" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection