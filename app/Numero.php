<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Numero extends Model
{
    protected $table = 'numero';
    protected $fillable = [
        'id_numero',
        'numero',
        'id_pule',
        'id_concurso',
    ];

}
