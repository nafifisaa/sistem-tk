<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Elemen;
use App\Models\SubElemen;
use App\Models\Guru;

class KegiatanPembelajaran extends Model
{
    protected $table = 'kegiatan_pembelajaran';

    protected $primaryKey = 'id_kegiatan';

    public $timestamps = false;

    protected $fillable = [
        'id_guru',
        'tanggal',
        'id_elemen',
        'id_sub_elemen',
        'kegiatan',
        'catatan'
    ];

    public function elemen()
    {
        return $this->belongsTo(
            Elemen::class,
            'id_elemen',
            'id_elemen'
        );
    }

    public function subElemen()
    {
        return $this->belongsTo(
            SubElemen::class,
            'id_sub_elemen',
            'id_sub_elemen'
        );
    }

    public function guru()
    {
        return $this->belongsTo(
            Guru::class,
            'id_guru',
            'id_guru'
        );
    }
}
