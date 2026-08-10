<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruRombel extends Model
{
    protected $table = 'guru_rombel';
    protected $primaryKey = 'id_guru_rombel';

    public $timestamps = false;

    protected $fillable = [
        'id_guru',
        'id_rombel',
        'peran'
    ];

    public function rombel()
    {
        return $this->belongsTo(Rombel::class, 'id_rombel');
    }

    public function guru()
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru'
        );
    }
}