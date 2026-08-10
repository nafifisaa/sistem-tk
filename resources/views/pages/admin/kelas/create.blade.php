@extends('layouts.app')
@section('title', 'Tambah Kelas')

@section('content')
    <div class="form-page">

        <div class="header">
            <div>
                <h1>Tambah Kelas</h1>
                <p>Isi data kelas baru</p>
            </div>
        </div>
    
        <div class="form-wrapper">
            <div class="form-card">
                @if(session('error'))
                    <div style="color:red">
                        {{ session('error') }}
                    </div>
                @endif
                
                <form action="/admin/kelas/store" method="POST">
                    @csrf
    
                    <div class="form-group">
                        <label>Nama Kelas</label>
                        <input type="text" name="nama_rombel" placeholder="Kelas A" value="{{ old('nama_rombel') }}">
                    </div>

                    <div class="form-group">
                        <label>Ruang Kelas</label>
                            <input type="text" name="ruang_kelas" placeholder="Ruang 01" value="{{ old('ruang_kelas') }}">
                    </div>
            
                    <div class="form-group">
                        <label>Tingkat</label>
                            <select name="tingkat">
                                <option value="A" {{ old('tingkat') == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ old('tingkat') == 'B' ? 'selected' : '' }}>B</option>
                            </select>
                    </div>

                    <div class="form-group">
                        <label>Kapasitas</label>
                        <input type="number" name="kapasitas" placeholder="30" value="{{ old('kapasitas') }}">
                    </div>
            
                    <div class="form-group">
                        <label>Tahun Ajaran</label>
                            <select name="id_tahun_ajaran">
                                @foreach ($tahun as $t)
                                    <option value="{{ $t->id_tahun_ajaran }}" {{ old('id_tahun_ajaran') == $t->id_tahun_ajaran ? 'selected' : '' }}>
                                        {{ $t->tahun_ajaran }}
                                    </option>
                                @endforeach
                            </select>
                    </div>
            
                    <div class="form-group">
                        <label>Guru Utama (Wali Kelas)</label>
                        <select name="guru_utama">
                            <option value="">Pilih Guru</option>
                                @foreach ($guru as $g)
                                    <option value="{{ $g->id_guru }}" {{ old('guru_utama') == $g->id_guru ? 'selected' : '' }}>
                                    {{ $g->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                    </div>
            
                    <div class="form-group">
                        <label>Guru Pendamping</label>
                        <select name="guru_pendamping">
                            <option value="">Pilih Guru</option>
                                @foreach ($guru as $g)
                                    <option value="{{ $g->id_guru }}" {{ old('guru_pendamping') == $g->id_guru ? 'selected' : '' }}>
                                    {{ $g->nama_lengkap }}
                                    </option>
                                @endforeach
                        </select>
                    </div>
            
                    <div class="form-actions">
                        <a href="/admin/kelas" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary">Tambah Kelas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection