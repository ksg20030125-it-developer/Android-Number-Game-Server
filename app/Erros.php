<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Erros extends Model
{
    protected $table = 'erros_app';
    protected $fillable = [
        'id',
        'tipo',
        'erro',
        'descricao',
        'data',
        'usuario'
    ];

}
