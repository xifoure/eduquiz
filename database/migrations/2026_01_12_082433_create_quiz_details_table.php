<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up()
        {
            Schema::create('quiz_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_quiz_id')->constrained('user_quizzes')->onDelete('cascade');
                $table->foreignId('question_id')->constrained('questions')->onDelete('cascade');
                $table->foreignId('answer_id')->nullable();
                $table->string('user_answer');
                $table->datetime('start_limit');
                $table->datetime('end_limit');
                $table->boolean('score');
                $table->integer('point');
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_details');
    }
};
