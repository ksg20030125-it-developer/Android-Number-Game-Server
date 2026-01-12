<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CriarLoja extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loja', function (Blueprint $table) {
            $table->increments('id');
            $table->string('codigo', 10)->nullable(false);
            $table->string('nome', 60)->nullable(false);
            $table->string('apelido', 30)->nullable(false);
            $table->timestamps();
        });

        DB::table('loja')->insert(
            array(
                'codigo' => 'TESTE',
                'nome' => 'Loja teste',
                'apelido' => 'teste'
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
        Schema::dropIfExists('loja');
    }
}
