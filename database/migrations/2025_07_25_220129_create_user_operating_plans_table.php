<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_operating_plans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('operating_plan_id')->constrained('operating_plans');

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['user_id', 'operating_plan_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_operating_plans');
    }
};
