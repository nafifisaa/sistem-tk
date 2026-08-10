@extends('layouts.app')
@section('title', 'Manajemen Kelas')

@section('content')
@vite('resources/js/admin/kelas.js')
    <div class="header">
        <div>
            <h1>Manajemen Kelas</h1>
            <p>Kelola Kelas</p>
        </div>
        <div class="actions-right">
            <a href="/admin/kelas/create" class="btn-primary">+ Tambah Kelas</a>
        </div>
        
    </div>

    <div class="stats-container">
        <div class="card">
            <p>Total Kelas</p>
            <h2>{{ $totalKelas }}</h2>
        </div>

        <div class="card">
            <p>Total Siswa</p>
            <h2>{{ $totalSiswa }}</h2>
        </div>

        <div class="card">
            <p>Rata-rata/ Kelas</p>
            <h2>{{ $rataRata }}</h2>
        </div>
    </div>

    <div class="main-grid">

        @foreach($kelas as $k)
            <div class="card">
                <div class="header">
                    <h3>{{ $k->nama_rombel }}</h3>
                    <span class="edit-icon">
                        <a href="/admin/kelas/edit/{{ $k->id_rombel }}">✏️</a>
                        <button class="delete-icon" onclick="confirmDelete({{ $k->id_rombel }})">🗑️</button>
                    </span>
                </div>

                <div class="kelas-info">
                    <div class="kelas-icon">
                        {{ $k->tingkat }}
                    </div>
                    <div>
                        <p>Tingkat {{ $k->tingkat }}</p>
                        <small>{{ $k->ruang_kelas }}</small>
                    </div>
                </div>

                <div class="kelas-kapasitas">
                    <div class="header">
                        <span>Kapasitas Siswa</span>
                        <span>{{ $k->siswa->count() }}/{{ $k->kapasitas ?? 30 }}</span>
                    </div>

                    <div class="progress-bar">
                        <div class="progress"
                            style="width: {{ ($k->siswa->count() / ($k->kapasitas ?? 30)) * 100 }}%">
                        </div>
                    </div>
                </div>

                <div class="kelas-guru">
                    @forelse($k->guruRombel as $g)
                        <p>
                            👩‍🏫 {{ $g->guru->nama_lengkap }}
                            <small>({{ $g->peran }})</small>
                        </p>
                    @empty
                            <p><small>Belum ada guru</small></p>
                        @endforelse
                    </div>

                    <div class="kelas-jadwal">
                        📅 Senin - Jumat, 07:30 - 11:00
                    </div>

                    {{-- <a href="/admin/kelas/detail/{{ $k->id_rombel }}" class="btn-detail">
                        Lihat Detail Siswa
                    </a> --}}
                </div>
        @endforeach

        <div class="modal" id="deleteModal">
            <div class="modal-content">
                <h3>Hapus Kelas</h3>
                <p>Yakin ingin menghapus kelas ini?</p>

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