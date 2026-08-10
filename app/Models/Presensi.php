<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;
use App\Models\Guru;

class Presensi extends Model
{
    protected $table = 'presensi';

    protected $primaryKey = 'id_presensi';

    public $timestamps = false;

    protected $fillable = [
        'id_siswa',
        'id_guru',
        'tanggal',
        'status',
        'metode',
        'jam_presensi'
    ];

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa'
        );
    }

    public function guru()
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru'
        );
    }
}