<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TipoAposta extends Model
{
    protected $table = 'tipo_aposta';
    protected $fillable = [
        'nome',
        'abreviacao',
        'encerramento',
        'apuracao',
        'domingo',
        'segunda',
        'terca',
        'quarta',
        'quinta',
        'sexta',
        'sabado'
    ];

    public function concursos()
    {
    	return $this->hasMany(Concurso::class);
    }
}
