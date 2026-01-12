<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cotacao extends Model
{
    protected $table = 'cotacao';
    protected $fillable = [
        'quantidade_numeros',
        'valor_normal',
        'aceite_normal',
        'valor_especial',
        'aceite_especial',
        'min_aposta',
        'max_aposta',
        'tipo_aposta_id'
    ];

    public function tipoAposta()
    {
    	return $this->belongsTo(TipoAposta::class);
    }
}
