<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Detail jawaban siswa untuk setiap pertanyaan.
     * Setiap response memiliki 9 jawaban (3 pertanyaan × 3 pilihan).
     * 
     * Bobot scoring:
     * - Pilihan ke-1 (choice_rank = 1) = 3 poin
     * - Pilihan ke-2 (choice_rank = 2) = 2 poin
     * - Pilihan ke-3 (choice_rank = 3) = 1 poin
     */
    public function up(): void
    {
        Schema::create('homeroom_survey_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('response_id')->constrained('homeroom_survey_responses')->onDelete('cascade');
            $table->tinyInteger('question_number')->unsigned()->comment('Question number: 1, 2, or 3');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade')->comment('Guru yang dipilih');
            $table->tinyInteger('choice_rank')->unsigned()->comment('Choice ranking: 1 (first), 2 (second), 3 (third)');
            $table->tinyInteger('weight')->unsigned()->comment('Point weight: 3, 2, or 1 based on choice_rank');
            $table->timestamps();
            
            // Constraints: Each question can only have one teacher at each rank
            $table->unique(['response_id', 'question_number', 'choice_rank'], 'unique_response_question_rank');
            
            // Indexes for scoring queries
            $table->index('response_id');
            $table->index('teacher_id');
            $table->index('question_number');
            $table->index(['teacher_id', 'choice_rank']); // For counting how many times teacher chosen at each rank
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homeroom_survey_answers');
    }
};
