<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('program_students', function (Blueprint $table) {
            $table->id();

            // Claves foráneas con eliminación en cascada
            $table->foreignId('student_id')->constrained('students')
                  ->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('program_id')->constrained('programs')
                  ->onDelete('cascade')->onUpdate('cascade');

            // Enum convertido a string con valores permitidos
            $table->enum('state', ['INGRESANTE', 'REGULAR', 'EGRESADO', 'RETIRADO'])->default('INGRESANTE');

            $table->timestamps();
            $table->softDeletes();

            // Índice único compuesto
            $table->unique(['student_id', 'program_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('program_students');
    }
};
