<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Военнослужащие (Military Personnel) - основная сущность для оценки
     */
    public function up(): void
    {
        Schema::create('military_personnel', function (Blueprint $table) {
            $table->id();
            $table->string('service_number')->unique(); // Личный номер
            $table->string('full_name'); // ФИО
            $table->string('rank'); // Звание
            $table->string('unit'); // Подразделение
            $table->date('birth_date');
            $table->date('service_start_date'); // Дата начала службы
            $table->enum('gender', ['male', 'female']);
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('notes')->nullable();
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
        Schema::dropIfExists('military_personnel');
    }
};
