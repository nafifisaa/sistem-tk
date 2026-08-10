@extends('layouts.app')
@section('title', 'Pengaturan Sistem')

@section('content')

<div class="settings-page">

    <div class="header">
        <div>
            <h1>Pengaturan Sistem</h1>
            <p>Konfigurasi informasi sekolah dan akun administrator</p>
        </div>
    </div>

    <form action="/admin/pengaturan/storeTahunAjaran" method="POST">
        @csrf

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="header">
                <h3>Tambah Tahun Ajaran</h3>
            </div>

            <div class="form-grid">
                <div class="settings-field">
                    <label>Tahun Ajaran</label>
                    <input
                        type="text"
                        name="tahun_ajaran"
                        value=""
                    >
                </div>

                <div class="settings-field">
                    <label>Semester</label>
                    <select name="semester">
                        <option value="genap">Genap</option>
                        <option value="ganjil">Ganjil</option>
                    </select>
                </div>

                <div class="actions-right">
                    <button type="submit" class="btn-primary">+ Tambah</button>
                </div>
            </div>
        </div>
    </form>

    <form action="/admin/pengaturan" method="POST">
        @csrf

        {{-- INFORMASI SEKOLAH --}}
        <div class="card">

            <div class="card-title">
                <h3>Informasi Sekolah</h3>
            </div>

            <div class="form-grid">

                <div class="settings-field">
                    <label>Nama Sekolah</label>
                    <input
                        type="text"
                        name="nama_sekolah"
                        value="{{ $pengaturan->nama_sekolah }}"
                    >
                </div>

                <div class="settings-field">
                    <label>Email Sekolah</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ $pengaturan->email }}"
                    >
                </div>

                <div class="settings-field settings-full">
                    <label>Alamat Sekolah</label>
                    <textarea
                        name="alamat"
                        rows="4"
                    >{{ $pengaturan->alamat }}</textarea>
                </div>

                <div class="settings-field">
                    <label>Nomor Telepon</label>
                    <input
                        type="text"
                        name="telepon"
                        value="{{ $pengaturan->telepon }}"
                    >
                </div>

                <div class="settings-field">
                    <label>Tahun Ajaran Aktif</label>
                    <select name="id_tahun_ajaran">

                        @foreach($tahun as $t)
                            <option
                                value="{{ $t->id_tahun_ajaran }}"
                                {{ $pengaturan->id_tahun_ajaran == $t->id_tahun_ajaran ? 'selected' : '' }}
                            >
                                {{ $t->tahun_ajaran }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>

        </div>

        {{-- AKUN ADMIN --}}
        <div class="card">

            <div class="card-title">
                <h3>Akun Administrator</h3>
            </div>

            <div class="form-grid">

                <div class="settings-field">
                    <label>Username</label>
                    <input
                        type="text"
                        name="username"
                        value="{{ $admin->username }}"
                    >
                </div>

                <div class="settings-field">
                    <label>Password Baru</label>
                    <input
                        type="password"
                        name="password_baru"
                        placeholder="Kosongkan jika tidak ingin mengubah password"
                    >
                </div>

                <div class="settings-field">
                    <label>Konfirmasi Password</label>
                    <input
                        type="password"
                        name="konfirmasi_password"
                    >
                </div>

            </div>

        </div>

        <div class="settings-actions">
            <button type="submit" class="btn-primary">
                Simpan Pengaturan
            </button>
        </div>

    </form>

</div>

@endsection