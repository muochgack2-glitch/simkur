<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homeroom_survey_periods', function (Blueprint $table) {
            $table->string('access_pin', 20)->nullable()->after('max_choices_per_question');
        });
    }

    public function down(): void
    {
        Schema::table('homeroom_survey_periods', function (Blueprint $table) {
            $table->dropColumn('access_pin');
        });
    }
};
