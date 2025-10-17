<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_programs', function (Blueprint $table) {
            $table->id();

            // Claves foráneas
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('program_id')->constrained('programs');

            $table->timestamps();
            $table->softDeletes();

            // Índice único compuesto
            $table->unique(['user_id', 'program_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_programs');
    }
};
