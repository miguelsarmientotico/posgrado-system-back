<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('code', 4);
            $table->string('plan_year', 4);
            $table->string('name');
            $table->string('grade_name')->default('Sin nombre de grado');
            $table->enum('grade_type', ['MAESTRIA', 'DOCTORADO'])->default('MAESTRIA');
            $table->enum('type', ['PRESENCIAL', 'VIRTUAL', 'HIBRIDO'])->default('PRESENCIAL');
            $table->enum('state', ['PENDIENTE', 'EN_REVISION', 'OBSERVADO', 'CORREGIDO','APROBADO', 'INACTIVO', 'RECHAZADO'])->default('PENDIENTE');
            $table->string('file_path')->nullable();
            $table->text('observation')->nullable();
            $table->foreignId('unit_id')->constrained('units');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['code', 'plan_year', 'name', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('programs');
    }
};
