<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CriarPule extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pule', function (Blueprint $table) {
            $table->increments('id');
            $table->string('codigo', 5)->nullable(false);
            $table->decimal('valor', 10,2)->nullable(false);
            $table->integer('status')->nullable(false);
            $table->integer('concurso_id')->nullable(false)->unsigned();
            $table->foreign('concurso_id')->references('id')->on('concurso');
            $table->integer('cotacao_id')->nullable(false)->unsigned();
            $table->foreign('cotacao_id')->references('id')->on('cotacao');
            $table->integer('terminal_id')->nullable(false)->unsigned();
            $table->foreign('terminal_id')->references('id')->on('terminal');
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
        Schema::dropIfExists('pule');
    }
}
