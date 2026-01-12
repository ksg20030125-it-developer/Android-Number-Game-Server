<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Pule extends Model
{
    protected $table = 'pule';
    protected $fillable = [
        'codigo',
        'valor',
        'status',
        'concurso_id',
        'cotacao_id',
        'terminal_id'
    ];

    public function terminal()
    {
    	return $this->belongsTo(Terminal::class);
    }

    public function concurso()
    {
    	return $this->belongsTo(Concurso::class);
    }

    public function cotacao()
    {
    	return $this->belongsTo(Cotacao::class);
    }

    public function numeros()
    {
    	return $this->hasMany(Numero::class, 'id_pule', 'id');
    }

    public function geraCodigo($tipo_aposta){
        return $tipo_aposta.mt_rand(00000000, 99999999);
    }
}