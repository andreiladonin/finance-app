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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Если удалим пользователя — удалятся и его категории

            $table->string('name');
            $table->string('type'); // income или expense
            $table->string('icon')->nullable(); // например, "cart", "car"
            $table->string('color')->nullable(); // HEX-код для графиков

            // Для подкатегорий (само-ссылающаяся связь)
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            // Если удалим родительскую категорию — у детей parent_id станет null

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
