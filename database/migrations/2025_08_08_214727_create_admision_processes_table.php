<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admision_processes', function (Blueprint $table) {
            $table->id();
            $table->date('exam_date');
            $table->text('detail');
            $table->foreignId('process_id')->constrained('processes');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['process_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admision_processes');
    }
};
