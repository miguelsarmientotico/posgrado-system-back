<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Primero necesitamos definir los enums como constantes
        Schema::create('group_courses', function (Blueprint $table) {
            $table->id();

            // Clave foránea
            $table->foreignId('operating_plan_course_id')->constrained('operating_plan_courses');

            // Enums convertidos a string con valores permitidos
            $table->enum('group', ['A', 'B', 'C', 'D'])->default('A');
            $table->enum('state', ['PENDIENTE', 'APROBADO', 'RECHAZADO'])->default('PENDIENTE');

            $table->timestamps();
            $table->softDeletes();

            // Índice único compuesto
            $table->unique(['operating_plan_course_id', 'group']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('group_courses');
    }
};
