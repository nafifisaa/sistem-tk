<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;

class Rombel extends Model
{
    protected $table = 'rombel';

    protected $primaryKey = 'id_rombel';

    public $timestamps = false;

    protected $fillable = [
        'id_tahun_ajaran',
        'nama_rombel',
        'ruang_kelas',
        'tingkat',
        'kapasitas'
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'id_rombel');
    }

    public function galeri()
    {
        return $this->hasMany(
            Galeri::class, 'id_rombel'
        );
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(
            TahunAjaran::class,
            'id_tahun_ajaran'
        );
    }

    public function guruRombel(){
        return $this->hasMany(
            GuruRombel::class,
            'id_rombel'
        );
    }
}