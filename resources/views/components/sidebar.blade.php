<div class="sidebar">

    <div class="logo">
        <img src="{{ url('/logo/logo-tk.png') }}" alt="Logo Sekolah">
        <h2>TK Sultan Agung YBW</h2>
    </div>

    <div class="user">
        <h2>Admin Utama</h2>
    </div>
    
    <ul class="menu">

        <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <a href="/admin/dashboard">Dashboard</a>
        </li>

        <li class="{{ request()->is('admin/user*') ? 'active' : '' }}">
            <a href="/admin/user">Manajemen Pengguna</a>
        </li>

        <li class="{{ request()->is('admin/siswa*') ? 'active' : '' }}">
            <a href="/admin/siswa">Manajemen Siswa</a>
        </li>

        <li class="{{ request()->is('admin/kelas*') ? 'active' : '' }}">
            <a href="/admin/kelas">Manajemen Kelas</a>
        </li>

        <li class="{{ request()->is('admin/galeri*') ? 'active' : '' }}">
            <a href="/admin/galeri">Galeri Kegiatan</a>
        </li>

        <li class="{{ request()->is('admin/pengaturan*') ? 'active' : '' }}">
            <a href="/admin/pengaturan">Pengaturan Sistem</a>
        </li>

    </ul>

    <a href="/logout" class="logout">
        Keluar
    </a>
</div>