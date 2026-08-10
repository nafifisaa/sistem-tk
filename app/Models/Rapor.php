<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rapor extends Model
{
    protected $table = 'rapor';

    protected $primaryKey = 'id_rapor';

    protected $fillable = [
        'id_siswa',
        'id_tahun_ajaran',
        'id_elemen',
        'narasi',
        'foto',
    ];

    public function siswa()
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa'
        );
    }

    public function elemen()
    {
        return $this->belongsTo(
            Elemen::class,
            'id_elemen'
        );
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(
            TahunAjaran::class,
            'id_tahun_ajaran'
        );
    }
}