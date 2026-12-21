<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Daftar guru kandidat wali kelas untuk periode tertentu.
     * Admin memilih guru mana saja yang bisa dipilih oleh siswa.
     */
    public function up(): void
    {
        Schema::create('homeroom_survey_candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('homeroom_survey_periods')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade')->comment('Guru kandidat');
            $table->integer('max_capacity')->nullable()->comment('Optional: maximum students this teacher can mentor');
            $table->boolean('is_active')->default(true)->comment('Is this candidate currently available for selection');
            $table->timestamps();
            
            // Constraints
            $table->unique(['period_id', 'teacher_id'], 'unique_period_teacher');
            
            // Indexes
            $table->index('period_id');
            $table->index('teacher_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homeroom_survey_candidates');
    }
};
