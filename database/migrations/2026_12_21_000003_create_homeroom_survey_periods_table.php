<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Periode angket pemetaan guru wali.
     * Hanya 1 periode yang bisa aktif di satu waktu.
     */
    public function up(): void
    {
        Schema::create('homeroom_survey_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Period name, e.g., "Pemetaan Wali Kelas 2026/2027"');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->date('start_date')->comment('Survey open date');
            $table->date('end_date')->comment('Survey close date');
            $table->boolean('is_active')->default(false)->comment('Only one period can be active at a time');
            $table->text('description')->nullable()->comment('Instructions or description for students');
            $table->foreignId('created_by')->constrained('users')->comment('Admin who created this period');
            $table->timestamps();
            
            // Indexes
            $table->index('academic_year_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homeroom_survey_periods');
    }
};
