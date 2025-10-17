<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('operating_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('process_unit_id')->constrained('process_units');
            $table->foreignId('program_id')->nullable()->constrained('programs');
            $table->text('details')->default('Sin detalles');
            $table->enum('state', ['PENDIENTE', 'EN_REVISION', 'OBSERVADO', 'CORREGIDO', 'PRE_APROBADO', 'APROBADO', 'RECHAZADO'])->default('PENDIENTE');
            $table->enum('update_state', ['ACTIVO', 'INACTIVO'])->default('INACTIVO');
            $table->text('observation')->default('Sin Observaciones');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('operating_plans');
    }
};
