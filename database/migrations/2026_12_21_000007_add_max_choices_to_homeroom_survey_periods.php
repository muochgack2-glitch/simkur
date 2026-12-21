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
        Schema::table('homeroom_survey_periods', function (Blueprint $table) {
            $table->tinyInteger('max_choices_per_question')
                  ->unsigned()
                  ->default(3)
                  ->after('end_date')
                  ->comment('Number of teacher choices per question (3, 5, 7, etc). Dynamic scoring.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('homeroom_survey_periods', function (Blueprint $table) {
            $table->dropColumn('max_choices_per_question');
        });
    }
};
