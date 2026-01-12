<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CriarConcurso extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('concurso', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('numero_identificacao')->nullable(false);
            $table->date('data_fim')->nullable(false);
            $table->boolean('status')->nullable(false);
            $table->integer('tipo_aposta_id')->nullable(false)->unsigned();
            $table->foreign('tipo_aposta_id')->references('id')->on('tipo_aposta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('concurso');
    }
}
