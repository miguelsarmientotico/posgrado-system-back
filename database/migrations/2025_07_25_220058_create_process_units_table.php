<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('process_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('process_id')->constrained('processes');
            $table->foreignId('unit_id')->constrained('units');
            $table->enum('state', ['PENDIENTE', 'EN_REVISION', 'OBSERVADO', 'CORREGIDO', 'APROBADO', 'RECHAZADO'])->default('PENDIENTE');
            $table->text('observation')->default('Sin observaciones');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['process_id', 'unit_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('process_units');
    }
};
