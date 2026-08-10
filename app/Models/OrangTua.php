<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Siswa;

class OrangTua extends Model
{
    protected $table = 'orang_tua';

    protected $primaryKey = 'id_orangtua';

    public $timestamps = false;
 
    protected $fillable = [
        'id_siswa',
        'nama_lengkap',
        'peran',
        'pekerjaan'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }
}