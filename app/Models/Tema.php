<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tema extends Model
{
    protected $table = 'tema';
    protected $primaryKey = 'id_tema';

    public $timestamps = false;

    protected $fillable = [
        'nama_tema'
    ];
}