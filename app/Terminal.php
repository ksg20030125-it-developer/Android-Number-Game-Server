<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Terminal extends Model
{
    protected $table = 'terminal';
    protected $fillable = [
        'codigo',
        'usuario_id',
        'status',
        'comissao'
    ];

    public function usuario()
    {
    	return $this->belongsTo(Usuario::class);
    }

    public function pules()
    {
    	return $this->hasMany(Pule::class);
    }
}
