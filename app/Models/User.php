<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Role;
use App\Models\Guru;
use App\Models\KepalaSekolah;

class User extends Model
{
    protected $table = 'login';

    protected $primaryKey = 'id_login';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'id_role',
        'id_guru',
        'id_kepsek'
    ];

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'id_guru');
    }

    public function kepsek()
    {
        return $this->belongsTo(KepalaSekolah::class, 'id_kepsek');
    }

    
}