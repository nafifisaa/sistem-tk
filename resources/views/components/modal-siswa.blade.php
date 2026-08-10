<div class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <div class="">
                <h2>{{ $title }}</h2>
                <p>{{ $subtitle }}</p>
            </div>
            <span class="close-btn">&times;</span>
        </div>

        <form action="{{ $action }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>NISN</label>
                    <input type="text" name="nisn" value="{{ $siswa->nisn ?? ''}}">
                </div>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ $siswa->nama ?? ''}}">
                </div>

                <div class="form group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" value="{{ $siswa->kelas ?? '' }}">
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <select name="jk">
                        <option value="">Pilih</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir">
                </div>

                <div class="form-group">
                    <label>Nama Orang Tua</label>
                    <input type="text" name="ortu">
                </div>

                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="telepon">
                </div>

                <div class="form-group full">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat"></textarea>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ $cancel }}" class="btn-secondary"></a>
                <button type="submit" class="btn-primary">{{ $button }}</button>
            </div>
        </form>
    </div>
</div>