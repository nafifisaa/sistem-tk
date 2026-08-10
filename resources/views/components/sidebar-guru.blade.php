<div class="sidebar">

    <div class="logo">
        <img src="{{ url('/logo/logo-tk.png') }}" alt="Logo Sekolah">
        <h2>TK Sultan Agung YBW</h2>
    </div>

    <div class="user">
        <strong>{{ $guru->nama_lengkap }}</strong>
        <p> Guru</p>
    </div>

    <ul class="menu">

        <li class="{{ request()->is('guru/laporan*') ? 'active' : '' }}">
            <a href="/guru/laporan">Laporan Harian</a>
        </li>

        <li class="{{ request()->is('guru/riwayat-laporan') ? 'active' : '' }}">
            <a href="/guru/riwayat-laporan">
                Riwayat Laporan
            </a>
        </li>

        <li class="{{ request()->is('guru/presensi*') ? 'active' : '' }}">
            <a href="/guru/presensi">Presensi QR</a>
        </li>

        <li class="{{ request()->is('guru/kegiatan*') ? 'active' : '' }}">
            <a href="/guru/kegiatan">Kegiatan Pembelajaran</a>
        </li>

        <li class="{{ request()->is('guru/riwayat-kegiatan') ? 'active' : '' }}">
            <a href="/guru/riwayat-kegiatan">
                Riwayat Kegiatan
            </a>
        </li>

        <li class="{{ request()->is('guru/rapor*') ? 'active' : '' }}">
            <a href="/guru/rapor">Generate Rapor</a>
        </li>

        <li class="{{ request()->is('guru/data-siswa*') ? 'active' : '' }}">
            <a href="/guru/data-siswa">Data Siswa</a>
        </li>

    </ul>

    <a href="/logout" class="logout">
        Keluar
    </a>

</div>