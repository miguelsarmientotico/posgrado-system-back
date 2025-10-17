<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_units', function (Blueprint $table) {
            $table->id();

            // Clave foránea a users con restricción única
            $table->foreignId('user_id')->constrained('users')->unique();

            // Clave foránea a units
            $table->foreignId('unit_id')->constrained('units');

            $table->timestamps();
            $table->softDeletes();

            // Índice único compuesto (aunque user_id ya es único por sí solo)
            $table->unique(['user_id', 'unit_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_units');
    }
};
