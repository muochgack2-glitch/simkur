<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Global configuration for homeroom survey questions.
     * Admin can edit these questions and they will apply to all periods.
     */
    public function up(): void
    {
        Schema::create('homeroom_survey_question_config', function (Blueprint $table) {
            $table->id();
            $table->string('setting_key', 50)->unique()->comment('question_1, question_2, question_3');
            $table->string('question_title', 255)->comment('Question title/heading');
            $table->text('question_description')->comment('Full question text that students will see');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homeroom_survey_question_config');
    }
};
