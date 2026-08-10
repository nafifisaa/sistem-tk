@extends('layouts.app')
@section('title', 'Manajemen Siswa')

@section('content')
@vite('resources/js/admin/siswa.js')
    <div class="header">
        <div>
            <h1>Manajemen Siswa</h1>
            <p>Kelola data siswa</p>
        </div>
    </div>

    <div class="stats-container">
        <div class="card">
            <p>Total Siswa</p>
            <h2>{{ $totalSiswa }}</h2>
        </div>

        <div class="card">
            <p>Laki-laki</p>
            <h2>{{ $totalLaki }}</h2>
        </div>

        <div class="card">
            <p>Perempuan</p>
            <h2>{{ $totalPerempuan }}</h2>
        </div>
    </div>

    <div class="action-bar">
        <form method="GET" action="/admin/siswa">
            <input type="text" name="search" placeholder="Cari nama atau username.." class="search-input" value="{{ request('search') }}">
        </form>
        <div class="actions-right">
            <a href="/admin/siswa/create" class="btn-primary">+ Tambah Siswa</a>
        </div>
    </div>

    <div class="bulk-toolbar" id="bulkToolbar">

        <span id="selectedCount">
            0 siswa dipilih
        </span>

        <div class="bulk-actions">

            <button type="button" id="btnMove" class="btn-secondary">
                <i class="fa-solid fa-right-left"></i>
                Pindah Kelas
            </button>

            <button class="btn-secondary">
                <i class="fa-solid fa-file-export"></i>
                Export
            </button>

            <button class="btn-primary btn-delete" type="button" id="btnDelete">
                <i class="fa-solid fa-trash"></i>
                Hapus
            </button>

        </div>

    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th width="40"><input type="checkbox" id="checkAll"></th>
                    <th>Nomor Induk</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas</th>
                    <th>L/P</th>
                    <th>Usia</th>
                    <th>Aksi</th>
                    <th>QR Code</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($siswa as $item)
                <tr>
                    <td>
                        <input
                            type="checkbox"
                            class="checkItem"
                            value="{{ $item->id_siswa }}" name="ids[]">
                    </td>
                    <td>{{ $item->nomor_induk }}</td>
                    <td>{{ $item->nama_lengkap }}</td>

                    <td>
                        <span class="badge">{{ $item->rombel->nama_rombel ?? '-' }}</span>
                    </td>

                    <td>
                        {{ $item->jenis_kelamin =='Laki-laki' ? 'L' :'P' }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($item->tanggal_lahir)->age }} tahun
                    </td>

                    <td>
                        <a href="/admin/siswa/edit/{{ $item->id_siswa }}"><i class="fa-solid fa-pen-to-square"></i></a>
                        <button class="delete-icon" onclick="confirmDelete({{ $item->id_siswa }})"><i class="fa-solid fa-trash"></i></button>
                        <a href="/admin/siswa/export/{{ $item->id_siswa }}" target="_blank"><i class="fa-solid fa-file-export"></i></a>
                    </td>
                    
                    <td>
                        <a href="/admin/siswa/qr/{{ $item->id_siswa }}" class="btn-qr">
                            <i class="fa-solid fa-qrcode"></i>
                        </a>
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

        <div class="modal" id="moveModal">
            <div class="modal-content">
                <h3>Pindahkan Siswa</h3>
                <p>Pilih kelas tujuan.</p>

                <form id="moveForm">
                    @csrf
                    <select name="id_rombel" id="moveClass" required>
                        <option value="">Pilih Kelas</option>

                        @foreach($rombel as $r)
                            <option value="{{ $r->id_rombel }}">
                                {{ $r->nama_rombel }}
                            </option>
                        @endforeach
                    </select>

                    <div class="modal-actions">

                        <button type="button" onclick="closeMoveModal()" class="btn-secondary">
                            Batal
                        </button>

                        <button type="submit" class="btn-primary">
                            Simpan
                        </button>

                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection