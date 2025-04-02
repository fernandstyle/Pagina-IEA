<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEquiposTable extends Migration
{
    public function up()
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->unsignedBigInteger('ambiente_id');
            $table->foreign('ambiente_id')->references('id')->on('ambientes')->onDelete('cascade');
            $table->unsignedBigInteger('estado_id');
            $table->foreign('estado_id')->references('id')->on('estados')->onDelete('cascade');

            $table->string('placa')->nullable();
            $table->string('codigo_anterior')->nullable();
            $table->string('placa_anterior')->nullable();
            $table->text('descripcion');

            // Clave foránea para Situación
            $table->unsignedBigInteger('situacion_id')->nullable();
            $table->foreign('situacion_id')->references('id')->on('situaciones')->onDelete('cascade');

            // Clave foránea para Encargado
            $table->unsignedBigInteger('encargado_id')->nullable();
            $table->foreign('encargado_id')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('equipos');
    }
}
