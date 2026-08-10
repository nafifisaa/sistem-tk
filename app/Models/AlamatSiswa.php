<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;

class AlamatSiswa extends Model
{
    protected $table = 'alamat_siswa';
    protected $primaryKey = 'id_alamat';
    public $timestamps = false;

    protected $fillable = [
        'id_siswa',
        'jalan',
        'desa',
        'kecamatan',
        'kabupaten',
        'provinsi'
    ];

    public function siswa(){
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }
}