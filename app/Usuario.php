<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'users';
    protected $fillable = [
        'loja_id',
        'login',
        'password',
        'nome',
        'apelido',
        'super',
        'endereco',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'telefone',
        'super',
        'email',
        'status',
        'showprize',
        'manager_id'
    ];

    public function loja()
    {
    	return $this->belongsTo(Loja::class);
    } 

    public function terminais()
    {
    	return $this->hasMany(Terminal::class);
    }
}
