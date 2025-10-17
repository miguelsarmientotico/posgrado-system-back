<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('processes', function (Blueprint $table) {
            $table->id();
            $table->string('phase');
            $table->string('year', 4);
            $table->date('opening_date');
            $table->date('closing_date');
            $table->text('details')->default('Sin detalles');
            $table->enum('state', ['EN_REVISION', 'ACTIVO', 'INACTIVO'])->default('EN_REVISION');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['phase', 'year']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('processes');
    }
};
