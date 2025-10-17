<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 7)->unique(); // varchar(7) único
            $table->string('name');
            $table->integer('credits');
            $table->integer('total_hours');
            $table->integer('semester');
            $table->foreignId('program_id')->constrained('programs'); // Clave foránea
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['code', 'program_id']);
        });
        Schema::create('course_prerequisites', function (Blueprint $table) {
            $table->foreignId('course_id')->constrained('courses');
            $table->foreignId('prerequisite_id')->constrained('courses');
            $table->primary(['course_id', 'prerequisite_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('course_prerequisites');
        Schema::dropIfExists('courses');
    }
};
