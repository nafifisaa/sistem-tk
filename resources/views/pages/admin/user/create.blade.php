@extends('layouts.app')
@section('title', 'Tambah Pengguna')

@section('content')
    <div class="form-page">

        <div class="header">
            <div>
                <h1>Tambah Pengguna</h1>
                <p>Isi data pengguna baru</p>
            </div>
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

                <form action="/admin/user/store" method="POST">
                    @csrf
    
                    <div class="form-group">
                        <label for="">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Masukkan Nama Lengkap">
                    </div>
            
                    <div class="form-group">
                        <label for="">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan Username">
                    </div>

                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Masukkan NIP">
                    </div>

                    {{-- <div class="form-group">
                        <label>Kelas</label>
                        <select name="id_rombel">
                            <option value="">Pilih Kelas</option>
                            @foreach ($rombels as $rombel)
                                <option value="{{ $rombel->id_rombel }}" {{ old('id_rombel') == $rombel->id_rombel ? 'selected' : '' }}> 
                                    {{ $rombel->nama_rombel }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}
            
                    <div class="form-group">
                        <label for="">Role</label>
                        <select name="id_role">
                            @foreach ($roles as $role)
                                <option value="{{ $role->id_role }}" {{ old('id_role') == $role->id_role ? 'selected' : '' }}> 
                                    {{ $role->nama_role }}</option>
                            @endforeach
                        </select>
                    </div>
            
                    <div class="form-group">
                        <label for="">Password</label>
                        <input type="password" name="password" placeholder="Minimal 6 Karakter">
                    </div>
            
                    <div class="form-group">
                        <label for="">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi Password">
                    </div>
            
                    <div class="form-actions">
                        <a href="/admin/user" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary">Tambah Pengguna</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection