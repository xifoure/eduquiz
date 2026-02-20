<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_banks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Pembuat
            $table->foreignId('question_category_id')->constrained('question_categories')->cascadeOnDelete(); // Kategori nempel di Bank

            $table->string('name');
            $table->string('slug')->unique(); // URL Cantik
            $table->text('description')->nullable();

            // Fitur Public/Private
            $table->enum('visibility', ['public', 'private'])->default('private');

            // Status Draft/Aktif
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_banks');
    }
};
