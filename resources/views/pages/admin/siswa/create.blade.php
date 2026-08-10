@extends('layouts.app')
@section('title', 'Tambah Data Siswa')

@section('content')

<div class="form-page">

    <div class="header">
        <div>
            <h1>Tambah Siswa Baru</h1>
            <p class="form-subtitle">Isi form di bawah untuk menambahkan siswa baru</p>
        </div>
    </div>

    <div class="form-wrapper">
        <div class="form-card">
            @if(session('error'))
                <div style="color:red">
                    {{ session('error') }}
                </div>
            @endif

            <form action="/admin/siswa/store" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">

                    <!-- NISN -->
                    <div class="form-group">
                        <label>Nomor Induk</label>
                        <input type="text" name="nomor_induk">
                    </div>

                    <!-- Nama -->
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap">
                    </div>

                    <div class="form-group">
                        <label>Nama Panggilan</label>
                        <input type="text" name="nama_panggilan">
                    </div>

                    <!-- Kelas -->
                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="id_rombel">
                            <option value="">Pilih Kelas</option>
                            @foreach ($rombel as $r)
                                <option value="{{ $r->id_rombel }}">{{ $r->nama_rombel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir">
                    </div>

                    <!-- Tanggal -->
                    <div class="form-group">
                        <label>Tanggal Lahir <span>*</span></label>
                        <input type="date" name="tanggal_lahir"  min="{{ now()->subYears(7)->format('Y-m-d') }}" max="{{ now()->subYears(4)->format('Y-m-d') }}" value="{{ old('tanggal_lahir') }}">
                    </div>

                    <div class="form-group">
                        <label>Agama</label> 
                        <input type="text" name="agama">
                    </div>

                    <div class="form-group">
                        <label>Anak ke</label>
                        <input type="number" name="anak_ke">
                    </div>

                    <div class="form-group">
                        <label>Foto Siswa</label>
                        <input type="file" name="foto" accept="image/*">
                    </div>
                </div>
                
                <hr>

                <h2>Data Orang Tua</h2>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Ayah</label>
                        <input type="text" name="ayah_nama">
                    </div>

                    <div class="form-group">
                        <label>Pekerjaan Ayah</label>
                        <input type="text" name="ayah_pekerjaan">
                    </div>

                    <div class="form-group">
                        <label>Nama Ibu</label>
                        <input type="text" name="ibu_nama">
                    </div>

                    <div class="form-group">
                        <label>Pekerjaan Ibu</label>
                        <input type="text" name="ibu_pekerjaan">
                    </div>
                </div>

                <hr>

                <h4>Alamat</h4>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Jalan</label>
                        <input type="text" name="jalan">
                    </div>

                    <div class="form-group">
                        <label>Desa</label>
                        <input type="text" name="desa">
                    </div>

                    <div class="form-group">
                        <label>Kecamatan</label>
                        <input type="text" name="kecamatan">
                    </div>

                    <div class="form-group">
                        <label>Kabupaten</label>
                        <input type="text" name="kabupaten">
                    </div>

                    <div class="form-group">
                        <label>Provinsi</label>
                        <input type="text" name="provinsi">
                    </div>
                </div>



                <div class="form-actions">
                    <a href="/admin/siswa" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Tambah Siswa</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection