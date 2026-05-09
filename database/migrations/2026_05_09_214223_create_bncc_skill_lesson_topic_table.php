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
        Schema::create('bncc_skill_lesson_topic', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_topic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bncc_skill_id')->constrained()->cascadeOnDelete();
            $table->unique(['lesson_topic_id', 'bncc_skill_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bncc_skill_lesson_topic');
    }
};
