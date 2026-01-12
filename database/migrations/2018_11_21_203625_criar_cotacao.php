<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CriarCotacao extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cotacao', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('quantidade_numeros')->nullable(false);
            $table->decimal('valor_normal', 10,2)->nullable(false);
            $table->decimal('aceite_normal', 10,2)->nullable(false);
            $table->decimal('valor_especial', 10,2)->nullable(false);
            $table->decimal('aceite_especial', 10,2)->nullable(false);
            $table->decimal('min_aposta', 10,2)->nullable(false);
            $table->decimal('max_aposta', 10,2)->nullable(false);
            $table->integer('tipo_aposta_id')->nullable(false)->unsigned();
            $table->foreign('tipo_aposta_id')->references('id')->on('tipo_aposta');
            $table->unique('tipo_aposta_id', 'quantidade_numeros');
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
        Schema::dropIfExists('cotacao');
    }
}
