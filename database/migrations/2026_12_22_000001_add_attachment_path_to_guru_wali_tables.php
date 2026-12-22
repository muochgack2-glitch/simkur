<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gw_student_profiles', function (Blueprint $table) {
            $table->string('attachment_path')->nullable()->after('catatan_penting');
        });

        Schema::table('gw_development_records', function (Blueprint $table) {
            $table->string('attachment_path')->nullable()->after('overall_note');
        });

        Schema::table('gw_consultations', function (Blueprint $table) {
            $table->string('attachment_path')->nullable()->after('resolved_at');
        });
    }

    public function down(): void
    {
        Schema::table('gw_student_profiles', function (Blueprint $table) {
            $table->dropColumn('attachment_path');
        });

        Schema::table('gw_development_records', function (Blueprint $table) {
            $table->dropColumn('attachment_path');
        });

        Schema::table('gw_consultations', function (Blueprint $table) {
            $table->dropColumn('attachment_path');
        });
    }
};
