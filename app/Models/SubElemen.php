<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubElemen extends Model
{
    protected $table = 'sub_elemen';

    protected $primaryKey = 'id_sub_elemen';

    public $timestamps = false;

    protected $fillable = [
        'id_elemen',
        'nama_sub_elemen'
    ];
}
