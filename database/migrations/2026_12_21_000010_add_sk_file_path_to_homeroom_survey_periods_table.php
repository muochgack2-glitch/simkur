<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homeroom_survey_periods', function (Blueprint $table) {
            $table->string('sk_file_path')->nullable()->after('access_pin');
        });
    }

    public function down(): void
    {
        Schema::table('homeroom_survey_periods', function (Blueprint $table) {
            $table->dropColumn('sk_file_path');
        });
    }
};
