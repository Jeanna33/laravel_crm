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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Владелец (ОБЯЗАТЕЛЬНО для твоей логики)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Связь с контактом (client/contact)
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();

            // Основные поля
            $table->string('title');
            $table->text('description')->nullable();

            // Статус
            $table->enum('status', ['pending', 'in_progress', 'done'])
                ->default('pending');

            // Дедлайн
            $table->timestamp('due_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
