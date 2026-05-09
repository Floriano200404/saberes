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
        Schema::create('lesson_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('escola');
            $table->string('serie');
            $table->string('turma');
            $table->string('disciplina');

            $table->string('tema');
            $table->text('conteudo');
            $table->text('objetivos')->nullable();
            $table->text('metodologia')->nullable();
            $table->text('atividades')->nullable();
            $table->text('avaliacao')->nullable();
            $table->text('recursos')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_plans');
    }
};
