<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Ответы на вопросы в рамках оценки
     */
    public function up(): void
    {
        Schema::create('assessment_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            $table->foreignId('answer_option_id')->nullable()->constrained()->onDelete('cascade');
            $table->text('text_answer')->nullable(); // Для текстовых ответов
            $table->integer('scale_value')->nullable(); // Для шкальных ответов
            $table->integer('score')->default(0); // Начисленные баллы
            $table->timestamps();

            $table->unique(['assessment_id', 'question_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessment_answers');
    }
};
