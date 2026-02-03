<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Психологические тесты
     */
    public function up(): void
    {
        Schema::create('psychological_tests', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Название теста
            $table->string('code')->unique(); // Код теста
            $table->text('description')->nullable();
            $table->text('instructions')->nullable(); // Инструкции для прохождения
            $table->integer('time_limit')->nullable(); // Лимит времени в минутах
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('psychological_tests');
    }
};
