<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Вопросы тестов
     */
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psychological_test_id')->constrained()->onDelete('cascade');
            $table->text('question_text'); // Текст вопроса
            $table->enum('question_type', ['single_choice', 'multiple_choice', 'scale', 'text']);
            $table->integer('order')->default(0); // Порядок вопроса
            $table->integer('weight')->default(1); // Вес вопроса для расчета
            $table->string('category')->nullable(); // Категория (тревожность, стресс и т.д.)
            $table->boolean('is_reverse_scored')->default(false); // Обратная шкала
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
