<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CriarUsuario extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('login', 10)->unique()->nullable(false);
            $table->string('password', 60)->nullable(false);
            $table->string('nome', 60);
            $table->string('apelido', 30);
            $table->string('super', 1)->default('N');
            $table->string('endereco', 60);
            $table->string('bairro', 45);
            $table->string('cidade', 45);
            $table->string('estado', 20);
            $table->string('cep', 20);
            $table->string('telefone', 20);
            $table->string('email', 50)->unique()->nullable(false);
            $table->integer('status');
            $table->integer('loja_id')->unsigned();
            $table->foreign('loja_id')->references('id')->on('loja');
            $table->rememberToken();
            $table->timestamps();
        });

        DB::table('users')->insert(
            array(
                'login' => 'admin',
                'password' => bcrypt('admin'),
                'nome' => 'Administrador',
                'apelido' => 'admin',
                'super' => 'S',
                'endereco' => '',
                'bairro' => '',
                'cidade' => '',
                'estado' => '',
                'cep' => '',
                'telefone' => '',
                'email' => '',
                'status' => 0,
                'loja_id' => 1
            )
        );

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
