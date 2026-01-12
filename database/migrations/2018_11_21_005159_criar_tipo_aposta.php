<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CriarTipoAposta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tipo_aposta', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nome', 40)->nullable(false);
            $table->string('abreviacao', 5)->nullable(false);
            $table->time('encerramento')->nullable(false);
            $table->time('apuracao')->nullable(false);
            $table->boolean('domingo')->nullable(false);
            $table->boolean('segunda')->nullable(false);
            $table->boolean('terca')->nullable(false);
            $table->boolean('quarta')->nullable(false);
            $table->boolean('quinta')->nullable(false);
            $table->boolean('sexta')->nullable(false);
            $table->boolean('sabado')->nullable(false);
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
        Schema::dropIfExists('tipo_aposta');
    }
}
