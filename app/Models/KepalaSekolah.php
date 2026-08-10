<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class KepalaSekolah extends Model
{
    protected $table = 'kepala_sekolah';

    protected $primaryKey = 'id_kepsek';

    public $timestamps = false;

    protected $fillable = [
        'nip',
        'nama_lengkap'
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'id_kepsek');
    }
}