<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Record siswa yang sudah mengisi angket.
     * Setiap siswa hanya bisa mengisi 1x per periode.
     */
    public function up(): void
    {
        Schema::create('homeroom_survey_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('homeroom_survey_periods')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade')->comment('Siswa yang mengisi');
            $table->timestamp('submitted_at')->comment('Waktu submit angket');
            $table->string('ip_address', 45)->nullable()->comment('IP address for tracking/security');
            $table->timestamps();
            
            // Constraints: One student can only submit once per period
            $table->unique(['period_id', 'student_id'], 'unique_period_student');
            
            // Indexes
            $table->index('period_id');
            $table->index('student_id');
            $table->index('submitted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homeroom_survey_responses');
    }
};
