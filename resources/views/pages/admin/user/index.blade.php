@extends('layouts.app')
@section('title', 'Manajemen Pengguna')

@section('content')
@vite('resources/js/admin/user.js')
    <div class="header">
        <div>
            <h1>Manajemen Pengguna</h1>
            <p>Kelola akun pengguna sistem</p>
        </div>
    </div>

    <div class="action-bar">
        <form method="GET" action="/admin/user">
            <input type="text" name="search" placeholder="Cari nama atau username.." class="search-input" value="{{ request('search') }}">
        </form>
        <div class="actions-right">
            <a href="/admin/user/create" class="btn-primary">+ Tambah Pengguna</a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>NIP</th>
                    <th>Role</th>
                    <th>Kelas</th>
                    <th>Peran</th>
                    <th>Login Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->guru->nama_lengkap ?? $user->kepsek->nama_lengkap ?? '-' }}</td>
                    <td>{{ $user->guru->nip ?? $user->kepsek->nip ?? '-' }}</td>
                    <td>
                        <span class="badge">
                            {{ $user->role->nama_role ?? '-'}}
                        </span>
                    </td>
                    <td>
                        @if ($user->guru && $user->guru->guruRombel->count())
                            @foreach ($user->guru->guruRombel as $gr)
                                {{ $gr->rombel->nama_rombel }}
                            @endforeach
                        @endif
                    </td>
                    <td>
                        @if ($user->guru && $user->guru->guruRombel->count())
                            @foreach ($user->guru->guruRombel as $gr)
                                {{ $gr->peran }}
                            @endforeach
                        @endif
                    </td>
                    <td></td>
                    <td>
                        <a href="/admin/user/edit/{{ $user->id_login }}">✏️</a>
                        <button class="delete-icon" onclick="confirmDelete({{ $user->id_login }})">🗑️</button>
                    </td>
                </tr>  
                @endforeach
            </tbody>
        </table>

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