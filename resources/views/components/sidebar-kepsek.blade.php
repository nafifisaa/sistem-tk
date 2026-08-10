<div class="sidebar">

    <div class="logo">
        <img src="{{ url('/logo/logo-tk.png') }}" alt="Logo Sekolah">
        <h2>TK Sultan Agung YBW</h2>
    </div>

    <div class="user">
        <strong>Kepala Sekolah</strong>
    </div>

    <ul class="menu">

        <li class="{{ request()->is('kepsek/dashboard') ? 'active' : '' }}">
            <a href="/kepsek/dashboard">Dashboard</a>
        </li>

        <li class="{{ request()->is('kepsek/perkembangan-siswa') ? 'active' : '' }}">
            <a href="/kepsek/perkembangan-siswa">
                Perkembangan Siswa
            </a>
        </li>

        <li class="{{ request()->is('kepsek/kinerja-guru') ? 'active' : '' }}">
            <a href="/kepsek/kinerja-guru">Kinerja Guru</a>
        </li>

        <li class="{{ request()->is('kepsek/monitor-kegiatan') ? 'active' : '' }}">
            <a href="/kepsek/monitor-kegiatan">Monitor Kegiatan</a>
        </li>
    </ul>

    <a href="/logout" class="logout">
        Keluar
    </a>

</div>