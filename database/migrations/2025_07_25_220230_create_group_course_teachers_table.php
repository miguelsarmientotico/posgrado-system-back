<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('group_course_teachers', function (Blueprint $table) {
            $table->id();

            // Claves foráneas
            $table->foreignId('group_course_id')->constrained('group_courses');
            $table->foreignId('teacher_id')->constrained('teachers');

            // Enum convertido a string con valores permitidos
            $table->enum('state', ['ACTIVO', 'INACTIVO', 'PENDIENTE'])->default('ACTIVO');

            $table->timestamps();
            $table->softDeletes();

            // Índice único compuesto
            $table->unique(['group_course_id', 'teacher_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('group_course_teachers');
    }
};
