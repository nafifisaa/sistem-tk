<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\GuruRombel;

class Guru extends Model
{
    protected $table = 'guru';
    protected $primaryKey = 'id_guru';
    public $timestamps = false;

    protected $fillable = [
        'nip',
        'nama_lengkap'
    ];

    public function user(){
        return $this->hasOne(User::class, 'id_guru');
    }

    public function guruRombel(){
        return $this->hasMany(GuruRombel::class, 'id_guru');
    }

    public function perkembangan(){
        return $this->hasMany(PerkembanganSiswa::class, 'id_guru', 'id_guru');
    }

    public function kegiatanPembelajaran(){
        return $this->hasMany(KegiatanPembelajaran::class, 'id_guru', 'id_guru');
    }

}