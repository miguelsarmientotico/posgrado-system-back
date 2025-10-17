<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('operating_plan_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operating_plan_id')->constrained('operating_plans');
            $table->foreignId('course_id')->constrained('courses');
            $table->tinyInteger('in_person_hours')->default(0);
            $table->tinyInteger('remote_hours')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['operating_plan_id', 'course_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('operating_plan_courses');
    }
};
