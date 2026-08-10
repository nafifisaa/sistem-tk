@extends('layouts.app')
@section('title', 'Edit data siswa')

@section('content')

<div class="form-card">

    <h2>Edit Data Siswa</h2>
    <p class="form-subtitle">Ubah informasi data siswa</p>

    <form action="/admin/siswa/edit/{{ $siswa->id_siswa }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">

            <!-- NISN -->
            <div class="form-group">
                <label>Nomor Induk</label>
                <input type="text" name="nomor_induk" value="{{ $siswa->nomor_induk }}">
            </div>

            <!-- Nama -->
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ $siswa->nama_lengkap }}">
            </div>

            <div class="form-group">
                <label>Nama Panggilan</label>
                <input type="text" name="nama_panggilan" value="{{ $siswa->nama_panggilan }}">
            </div>

            <!-- Kelas -->
            <div class="form-group">
                <label>Kelas</label>
                <select name="id_rombel">
                    <option value="">Pilih Kelas</option>
                    @foreach ($rombel as $r)
                        <option value="{{ $r->id_rombel }}" {{ $siswa->id_rombel == $r->id_rombel ? 'selected' : '' }}>{{ $r->nama_rombel }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Jenis Kelamin -->
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin">
                    <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ $siswa->tempat_lahir }}">
            </div>

            <!-- Tanggal -->
            <div class="form-group">
                <label>Tanggal Lahir <span>*</span></label>
                <input type="date" name="tanggal_lahir" value="{{ $siswa->tanggal_lahir }}" min="{{ now()->subYears(7)->format('Y-m-d') }}" max="{{ now()->subYears(4)->format('Y-m-d') }}" value="{{ old('tanggal_lahir') }}">
            </div>

            <div class="form-group">
                <label>Agama</label>
                <input type="text" name="agama" value="{{ $siswa->agama }}">
            </div>

            <div class="form-group">
                <label>Anak ke</label>
                <input type="number" name="anak_ke" value="{{ $siswa->anak_ke }}">
            </div>

            <div class="form-group">
                <label>Foto Siswa</label>
                <input type="file" name="foto" accept="image/*">
            </div>
        </div>
        
        <hr>

        <h4>Data Orang Tua</h4>

        <div class="form-grid">
            <div class="form-group">
                <label>Nama Ayah</label>
                <input type="text" name="ayah_nama" value="{{ $ayah->nama_lengkap ?? '' }}">
            </div>

            <div class="form-group">
                <label>Pekerjaan Ayah</label>
                <input type="text" name="ayah_pekerjaan" value="{{ $ayah->pekerjaan ?? ''}}">
            </div>

            <div class="form-group">
                <label>Nama Ibu</label>
                <input type="text" name="ibu_nama" value="{{ $ibu->nama_lengkap ?? ''}}">
            </div>

            <div class="form-group">
                <label>Pekerjaan Ibu</label>
                <input type="text" name="ibu_pekerjaan" value="{{ $ibu->pekerjaan ?? ''}}">
            </div>
        </div>

        <hr>

        <h4>Alamat</h4>

        <div class="form-grid">
            <div class="form-group">
                <label>Jalan</label>
                <input type="text" name="jalan" value="{{ $alamat->jalan ?? ''}}">
            </div>

            <div class="form-group">
                <label>Desa</label>
                <input type="text" name="desa" value="{{ $alamat->desa ?? ''}}">
            </div>

            <div class="form-group">
                <label>Kecamatan</label>
                <input type="text" name="kecamatan" value="{{ $alamat->kecamatan ?? ''}}">
            </div>

            <div class="form-group">
                <label>Kabupaten</label>
                <input type="text" name="kabupaten" value="{{ $alamat->kabupaten ?? ''}}">
            </div>

            <div class="form-group">
                <label>Provinsi</label>
                <input type="text" name="provinsi" value="{{ $alamat->provinsi ?? ''}}">
            </div>
        </div>



        <div class="form-actions">
            <a href="/admin/siswa" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
        </div>
    </form>

</div>

@endsection