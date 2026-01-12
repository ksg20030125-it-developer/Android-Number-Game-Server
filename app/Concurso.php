<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Concurso extends Model
{
    protected $table = 'concurso';
    protected $fillable = [
        'numero_identificacao',
        'data_fim',
        'status',
        'tipo_aposta_id'
    ];

    public function tipoAposta()
    {
    	return $this->belongsTo(TipoAposta::class);
    }
}
