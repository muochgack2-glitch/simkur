<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gw_student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('homeroom_survey_periods')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->text('kondisi_awal')->nullable();
            $table->text('minat_bakat')->nullable();
            $table->text('harapan')->nullable();
            $table->text('catatan_penting')->nullable();
            $table->timestamps();

            $table->unique(['period_id', 'student_id'], 'gw_profile_period_student_unique');
            $table->index(['period_id', 'teacher_id']);
        });

        Schema::create('gw_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('homeroom_survey_periods')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->string('meeting_type', 20)->default('rutin'); // perdana, rutin, khusus
            $table->string('meeting_mode', 20)->default('kelompok'); // individu, kelompok
            $table->date('meeting_date');
            $table->string('month_period', 7); // YYYY-MM
            $table->string('topic', 255);
            $table->text('summary');
            $table->text('follow_up')->nullable();
            $table->string('attachment_path')->nullable();
            $table->timestamps();

            $table->index(['period_id', 'teacher_id', 'month_period'], 'gw_journals_lookup_idx');
        });

        Schema::create('gw_journal_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_id')->constrained('gw_journals')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->string('status', 20)->default('hadir'); // hadir, izin, sakit, alpha
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->unique(['journal_id', 'student_id'], 'gw_attendance_journal_student_unique');
        });

        Schema::create('gw_development_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('homeroom_survey_periods')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->date('record_date');
            $table->string('month_period', 7); // YYYY-MM
            $table->unsignedTinyInteger('aspek_akademik')->default(3);
            $table->string('catatan_akademik', 255)->nullable();
            $table->unsignedTinyInteger('aspek_kedisiplinan')->default(3);
            $table->string('catatan_kedisiplinan', 255)->nullable();
            $table->unsignedTinyInteger('aspek_sosial')->default(3);
            $table->string('catatan_sosial', 255)->nullable();
            $table->unsignedTinyInteger('aspek_pribadi')->default(3);
            $table->string('catatan_pribadi', 255)->nullable();
            $table->unsignedTinyInteger('aspek_pengembangan')->default(3);
            $table->string('catatan_pengembangan', 255)->nullable();
            $table->text('overall_note')->nullable();
            $table->timestamps();

            $table->index(['period_id', 'teacher_id', 'student_id'], 'gw_dev_lookup_idx');
            $table->index(['period_id', 'month_period']);
        });

        Schema::create('gw_consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('homeroom_survey_periods')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade');
            $table->date('consultation_date');
            $table->string('category', 30)->default('pribadi'); // akademik, kedisiplinan, sosial, pribadi, pengembangan_diri, lainnya
            $table->text('issue_summary');
            $table->text('action_taken')->nullable();
            $table->string('coordination_with', 100)->nullable();
            $table->string('status', 30)->default('dipantau'); // dipantau, rujukan_bk, koordinasi_ortu, selesai
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['period_id', 'teacher_id', 'status'], 'gw_consult_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gw_consultations');
        Schema::dropIfExists('gw_development_records');
        Schema::dropIfExists('gw_journal_attendances');
        Schema::dropIfExists('gw_journals');
        Schema::dropIfExists('gw_student_profiles');
    }
};
