<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Loja extends Model
{
    protected $table = 'loja';
    protected $fillable = [
        'codigo',
        'nome',
        'apelido'
    ];

    public function usuarios()
    {
    	return $this->hasMany(Usuario::class);
    }
}
