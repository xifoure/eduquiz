<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_xx_xx_xxxxxx_create_quizzes_table.php

    public function up()
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // PENTING: quiz_category_id diarahkan ke question_categories (Mata Pelajaran)
            $table->foreignId('quiz_category_id')->constrained('question_categories')->onDelete('cascade');

            // quiz_type_id diarahkan ke quiz_categories (UTS, UAS, dll)
            $table->foreignId('quiz_type_id')->constrained('quiz_categories')->onDelete('cascade');

            $table->string('quiz_name');
            $table->json('question_bank_id');
            $table->datetime('start_limit');
            $table->datetime('end_limit');
            $table->integer('question_count');
            $table->string('quiz_status')->default('active');
            $table->integer('point_setting')->default(100);
            $table->integer('retry')->default(1);
            $table->string('question_order')->default('random');
            $table->string('token');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
