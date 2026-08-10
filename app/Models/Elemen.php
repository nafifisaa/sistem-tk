<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Elemen extends Model
{
    protected $table = 'elemen';
    protected $primaryKey = 'id_elemen';

    public $timestamps = false;

    protected $fillable = ['nama_elemen'];
}
