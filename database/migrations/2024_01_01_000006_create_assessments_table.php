<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Оценки (прохождение тестов) - связывает военнослужащего с тестом
     */
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('military_personnel_id')->constrained()->onDelete('cascade');
            $table->foreignId('psychological_test_id')->constrained()->onDelete('cascade');
            $table->foreignId('conducted_by')->constrained('users')->onDelete('cascade'); // Кто проводил тест
            $table->datetime('started_at');
            $table->datetime('completed_at')->nullable();
            $table->integer('total_score')->nullable(); // Общий балл
            $table->decimal('percentage_score', 5, 2)->nullable(); // Процент
            $table->enum('stability_level', ['high', 'moderate', 'low', 'critical'])->nullable(); // Уровень устойчивости
            $table->text('ai_analysis')->nullable(); // AI-анализ результатов
            $table->text('recommendations')->nullable(); // Рекомендации
            $table->text('notes')->nullable(); // Заметки психолога
            $table->enum('status', ['in_progress', 'completed', 'cancelled'])->default('in_progress');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
