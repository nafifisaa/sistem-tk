@extends('layouts.app')
@section('title', 'Edit Pengguna')

@section('content')
    <div class="form-page">
        <h1>Edit Pengguna</h1>
        <p>Ubah Infromasi Pengguna</p>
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
            
            <form action="/admin/user/edit/{{ $user->id_login }}" method="POST">
                @csrf
            
                <div class="form-group">
                    <label for="">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->guru->nama_lengkap ?? $user->kepsek->nama_lengkap ?? '') }}">
                </div>

                <div class="form-group">
                    <label for="">Username</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}">
                </div>

                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" value="{{ old('nip', $user->guru->nip ?? $user->kepsek->nip ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Kelas</label>
                    <select name="id_rombel">
                        <option value="">Pilih Kelas</option>
                        @foreach ($rombels as $rombel)
                        <option value="{{ $rombel->id_rombel }}" {{ old('id_rombel', $guruRombel->id_rombel ?? '') == $rombel->id_rombel ? 'selected' : '' }}>
                            {{ $rombel->nama_rombel }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Peran Guru</label>
                    <select name="peran">
                        <option value="">Pilih Peran</option>
                        <option value="Utama" {{ old('peran', $guruRombel->peran ?? '') == 'Utama' ? 'selected' : '' }}>
                            Utama
                        </option>
                        <option value="Pendamping" {{ old('peran', $guruRombel->peran ?? '') == 'Pendamping' ? 'selected' : '' }}>
                            Pendamping
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">Role</label>
                    <select name="id_role">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id_role }}" {{ $user->id_role == $role->id_role ? 'selected' : '' }}>
                                {{ $role->nama_role }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="">Password</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                </div>

                <!-- Button -->
                <div class="form-actions">
                    <a href="/admin/user" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection