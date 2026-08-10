<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Rombel;

class Galeri extends Model
{
    protected $table = 'galeri';
    protected $primaryKey = 'id_galeri';
    public $timestamps = false;

    protected $fillable = [
        'id_rombel',
        'judul_kegiatan',
        'tanggal',
        'foto'
    ];

    public function rombel(){
        return $this->belongsTo(Rombel::class, 'id_rombel');
    }
}