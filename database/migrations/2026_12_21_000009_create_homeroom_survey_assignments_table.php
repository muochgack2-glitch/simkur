<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homeroom_survey_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')
                ->constrained('homeroom_survey_periods')
                ->onDelete('cascade');
            $table->foreignId('student_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->foreignId('teacher_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->integer('score')->default(0);
            $table->string('assignment_method', 30)->default('auto_score');
            $table->timestamps();

            $table->unique(['period_id', 'student_id'], 'unique_assignment_period_student');
            $table->index(['period_id', 'teacher_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homeroom_survey_assignments');
    }
};
