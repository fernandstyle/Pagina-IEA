<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSituacionesTable extends Migration
{
    public function up()
    {
        Schema::create('situaciones', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
        });
    }

    public function down()
    {
        Schema::dropIfExists('situaciones');
    }
}