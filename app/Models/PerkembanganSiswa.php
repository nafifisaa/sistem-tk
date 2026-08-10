<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerkembanganSiswa extends Model
{
    protected $table = 'perkembangan_siswa';

    protected $primaryKey = 'id_perkembangan_siswa';

    public $timestamps = false;

    protected $fillable = [
        'id_siswa',
        'id_guru',
        'id_elemen',
        'id_sub_elemen',
        'tanggal',
        'mood',
        'aktivitas',
        'catatan'
    ];

    public function elemen(){
        return $this->belongsTo(Elemen::class, 'id_elemen');
    }

    public function subElemen(){
        return $this->belongsTo(SubElemen::class, 'id_sub_elemen');
    }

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