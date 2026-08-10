<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\AlamatSiswa;
use App\Models\OrangTua;
use App\Models\Rombel;

class Siswa extends Model{

    protected $table = 'siswa';
    protected $primaryKey = 'id_siswa';
    public $timestamps = false;
    protected $fillable = [
        'nomor_induk',
        'nama_lengkap',
        'nama_panggilan',
        'id_rombel',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'anak_ke',
        'foto'
    ];

    public function rombel()
    {
        return $this->belongsTo(Rombel::class, 'id_rombel');
    }

    public function orangTua()
    {
        return $this->hasMany(OrangTua::class, 'id_siswa');
    }

    public function alamat()
    {
        return $this->hasOne(AlamatSiswa::class, 'id_siswa');
    }

    public function presensi()
    {
        return $this->hasMany(
            Presensi::class,
            'id_siswa'
        );
    }

    public function rapor()
    {
        return $this->hasMany(
            Rapor::class,
            'id_siswa'
        );
    }

    public function perkembangan()
    {
        return $this->hasMany(
            PerkembanganSiswa::class,
            'id_siswa',
            'id_siswa'
        );
    }
}