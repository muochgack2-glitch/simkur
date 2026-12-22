<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\EffectiveDaysValidationController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\PublicCalendarController;
use App\Http\Controllers\AssessmentSubmitController;
use App\Http\Controllers\CredentialsController;
use App\Livewire\AcademicYear\Create as AcademicYearCreate;
use App\Livewire\AcademicYear\Edit as AcademicYearEdit;
use App\Livewire\AcademicYear\Index as AcademicYearIndex;
use App\Livewire\Activity\Create as ActivityCreate;
use App\Livewire\Activity\Edit as ActivityEdit;
use App\Livewire\Activity\Export as ActivityExport;
use App\Livewire\Activity\Import as ActivityImport;
use App\Livewire\Activity\Index as ActivityIndex;
use App\Livewire\ActivityType\Create as ActivityTypeCreate;
use App\Livewire\ActivityType\Edit as ActivityTypeEdit;
use App\Livewire\ActivityType\Index as ActivityTypeIndex;
use App\Livewire\Auth\ChangePassword;
use App\Livewire\Auth\Login;
use App\Livewire\WhatsAppMonitor;
use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\Dashboard\KepsekIndex;
use App\Livewire\Dashboard\GuruIndex;
use App\Livewire\Dashboard\SiswaIndex;
use App\Livewire\EffectiveDay\Index as EffectiveDayIndex;
use App\Livewire\Settings\Index as SettingsIndex;
use App\Livewire\Settings\TimeSlots;
use App\Livewire\User\Create as UserCreate;
use App\Livewire\User\Edit as UserEdit;
use App\Livewire\User\Import as UserImport;
use App\Livewire\User\Index as UserIndex;
use App\Livewire\Assessment\Index as AssessmentIndex;
use App\Livewire\Assessment\Create as AssessmentCreate;
use App\Livewire\Assessment\Edit as AssessmentEdit;
use App\Livewire\Assessment\Monitoring as AssessmentMonitoring;
use App\Livewire\Assessment\ManageQuestions as AssessmentManageQuestions;
use App\Livewire\Assessment\ClassReport as AssessmentClassReport;
use App\Livewire\Assessment\StudentProfile as AssessmentStudentProfile;
use App\Livewire\StudentAssessment\Index as StudentAssessmentIndex;
use App\Livewire\StudentAssessment\QuizTake as StudentQuizTake;
use App\Livewire\StudentAssessment\Take as StudentAssessmentTake;
use App\Livewire\StudentAssessment\Result as StudentAssessmentResult;
use App\Livewire\Subject\Index as SubjectIndex;
use App\Livewire\Subject\Create as SubjectCreate;
use App\Livewire\Subject\Edit as SubjectEdit;
use App\Livewire\SchoolClass\Index as SchoolClassIndex;
use App\Livewire\SchoolClass\Create as SchoolClassCreate;
use App\Livewire\SchoolClass\Edit as SchoolClassEdit;
use App\Livewire\TeachingJournal\Index as TeachingJournalIndex;
use App\Livewire\TeachingJournal\Create as TeachingJournalCreate;
use App\Livewire\TeachingJournal\Edit as TeachingJournalEdit;
use App\Livewire\ClassPromotion\Index as ClassPromotionIndex;
use App\Livewire\ClassPromotion\History as ClassPromotionHistory;
use App\Livewire\Users\Alumni as UsersAlumni;
use App\Livewire\Arsip\Index as ArsipIndex;
use Illuminate\Support\Facades\Route;
use App\Livewire\TeacherAssessment\Index as TeacherAssessmentIndex;
use App\Livewire\TeacherAssessment\CreateEdit as TeacherAssessmentCreateEdit;
use App\Livewire\TeacherAssessment\ManageQuestions as TeacherAssessmentManageQuestions;
use App\Livewire\TeacherAssessment\Results as TeacherAssessmentResults;
use App\Livewire\TeacherAssessment\GradeEssay as TeacherAssessmentGradeEssay;
use App\Livewire\TeacherAssessment\Preview as TeacherAssessmentPreview;
use App\Livewire\TeacherAssessment\RaporAsts as TeacherAssessmentRaporAsts;
use App\Http\Controllers\RaporAstsCetakController;
use App\Http\Controllers\AdminRaporAstsCetakController;
use App\Http\Controllers\AstsMonitoringController;
use App\Livewire\Admin\AstsMonitoring;
use App\Livewire\Assessment\AdminRaporAsts as AssessmentAdminRaporAsts;

/*
|--------------------------------------------------------------------------
| Debug/Test Routes (REMOVE IN PRODUCTION!)
|--------------------------------------------------------------------------
*/

Route::get('/test-session', function () {
    $output = [];
    
    // Session info
    $output['session_id'] = session()->getId();
    $output['session_driver'] = config('session.driver');
    $output['session_all'] = session()->all();
    
    // Test write
    session(['test_time' => time()]);
    $output['test_written'] = session('test_time');
    
    // Auth info
    $output['auth_check'] = Auth::check();
    $output['auth_id'] = Auth::id();
    
    return response()->json($output, 200, [], JSON_PRETTY_PRINT);
})->name('test.session');

Route::match(['get', 'post'], '/test-login-controller', function () {
    if (request()->isMethod('post')) {
        $credentials = [
            'username' => request('username'),
            'password' => request('password'),
        ];
        
        $result = Auth::attempt($credentials);
        
        if ($result) {
            request()->session()->regenerate();
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'user_id' => Auth::id(),
                'session_id' => session()->getId(),
                'redirect' => route('dashboard'),
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials',
        ], 401);
    }
    
    return view('test-login');
})->name('test.login');

Route::match(['get', 'post'], '/test-login-simple', function () {
    if (request()->isMethod('post')) {
        $credentials = [
            'username' => request('username'),
            'password' => request('password'),
        ];
        
        $debug = "Attempting login with username: " . request('username') . "\n";
        
        $result = Auth::attempt($credentials);
        $debug .= "Auth::attempt() result: " . ($result ? 'true' : 'false') . "\n";
        
        if ($result) {
            $debug .= "User ID: " . Auth::id() . "\n";
            $debug .= "User name: " . Auth::user()->name . "\n";
            $debug .= "Session ID before regenerate: " . session()->getId() . "\n";
            
            request()->session()->regenerate();
            
            $debug .= "Session ID after regenerate: " . session()->getId() . "\n";
            $debug .= "Auth::check() after regenerate: " . (Auth::check() ? 'true' : 'false') . "\n";
            
            return redirect()->route('test.login.simple')
                ->with('success', 'Login berhasil! User ID: ' . Auth::id())
                ->with('debug', $debug);
        }
        
        $debug .= "Login failed - invalid credentials\n";
        
        return redirect()->route('test.login.simple')
            ->with('error', 'Username atau password salah')
            ->with('debug', $debug);
    }
    
    return view('test-login-simple-form');
})->name('test.login.simple');

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

/*
|--------------------------------------------------------------------------
| Public Routes (No Authentication Required)
|--------------------------------------------------------------------------
*/

// New: Kalender Pendidikan Public Routes
Route::get('/kaldik', [PublicCalendarController::class, 'index'])->name('kaldik.index');
Route::get('/kaldik/download', [PublicCalendarController::class, 'downloadPdf'])->name('kaldik.download');

// New: Monitoring Jurnal Public Route
Route::get('/monitoring/jurnal-hari-ini', \App\Livewire\JournalMonitoring\Index::class)->name('monitoring.journal.today');

// New: Homeroom Survey Public Routes (for students to fill survey)
Route::view('/guru-wali', 'guru-wali.info')->name('public.guru-wali.info');
Route::get('/survey/wali', \App\Livewire\HomeroomSurvey\Public\Landing::class)->name('public.homeroom-survey.landing');
Route::get('/survey/wali/form', \App\Livewire\HomeroomSurvey\Public\Form::class)->name('public.homeroom-survey.form');

// Credentials Page - Password Protected (untuk distribusi akun)
Route::get('/user', [CredentialsController::class, 'index'])->name('credentials');
Route::post('/user/verify', [CredentialsController::class, 'verify'])->name('credentials.verify');

// Legacy: Redirect old URLs to new ones
Route::get('/calendar/official', function () {
    return redirect()->route('kaldik.index', [], 301);
});
Route::get('/calendar/official/download', function () {
    return redirect()->route('kaldik.download', [], 301);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'check.role'])->group(function () {
    // Root redirect to dashboard based on role
    Route::get('/', function () {
        $user = auth()->user();
        
        if ($user->isKepalaSekolah()) {
            return redirect()->route('dashboard.kepsek');
        } elseif ($user->isGuru()) {
            return redirect()->route('dashboard.guru');
        } elseif ($user->role === 'siswa') {
            return redirect()->route('dashboard.siswa');
        }
        
        return redirect()->route('dashboard');
    });
    
    // Dashboard - Redirect based on role
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        if ($user->isKepalaSekolah()) {
            return redirect()->route('dashboard.kepsek');
        } elseif ($user->isGuru()) {
            return redirect()->route('dashboard.guru');
        } elseif ($user->role === 'siswa') {
            return redirect()->route('dashboard.siswa');
        }
        
        // Admin and Waka Kurikulum
        return redirect()->route('dashboard.admin');
    })->name('dashboard');
    
    // Dashboard - Admin/Waka Kurikulum
    Route::get('/whatsapp', WhatsAppMonitor::class)->name('whatsapp.monitor');

    Route::get('/dashboard/admin', DashboardIndex::class)
        ->middleware('check.role:admin,waka_kurikulum')
        ->name('dashboard.admin');
    
    // Kepala Sekolah Dashboard
    Route::get('/dashboard/kepsek', KepsekIndex::class)
        ->middleware('check.role:kepala_sekolah')
        ->name('dashboard.kepsek');
    
    // Guru Dashboard
    Route::get('/dashboard/guru', GuruIndex::class)
        ->middleware('check.role:guru')
        ->name('dashboard.guru');
    
    // Siswa Dashboard
    Route::get('/dashboard/siswa', SiswaIndex::class)
        ->middleware('check.role:siswa')
        ->name('dashboard.siswa');
    
    // Academic Years
    Route::prefix('academic-years')->name('academic-years.')->group(function () {
        Route::get('/', AcademicYearIndex::class)->name('index');
        Route::get('/create', AcademicYearCreate::class)->name('create');
        Route::get('/{id}/edit', AcademicYearEdit::class)->name('edit');
    });
    
    // Activity Types
    Route::prefix('activity-types')->name('activity-types.')->group(function () {
        Route::get('/', ActivityTypeIndex::class)->name('index');
        Route::get('/create', ActivityTypeCreate::class)->name('create');
        Route::get('/{id}/edit', ActivityTypeEdit::class)->name('edit');
    });
    
    // Activities (Calendar)
    Route::prefix('activities')->name('activities.')->group(function () {
        Route::get('/', ActivityIndex::class)->name('index');
        Route::get('/create', ActivityCreate::class)->name('create');
        Route::get('/import', ActivityImport::class)->name('import');
        Route::get('/export', ActivityExport::class)->name('export');
        
        // Export download routes
        Route::get('/export/yearly', [ExportController::class, 'yearly'])->name('export.yearly');
        Route::get('/export/monthly', [ExportController::class, 'monthly'])->name('export.monthly');
        Route::get('/export/list', [ExportController::class, 'list'])->name('export.list');
        Route::get('/export/excel', [ExportController::class, 'excel'])->name('export.excel');
        
        Route::get('/{id}/edit', ActivityEdit::class)->name('edit');
    });
    
    // Effective Days
    Route::get('/effective-days', EffectiveDayIndex::class)->name('effective-days.index');
    Route::get('/effective-days/validation', [EffectiveDaysValidationController::class, 'index'])->name('effective-days.validation');
    
    // Settings (Admin Only)
    Route::middleware('check.role:admin')->group(function () {
        Route::get('/settings', SettingsIndex::class)->name('settings.index');
        Route::get('/settings/time-slots', TimeSlots::class)->name('settings.time-slots');
    });
    
    // Teaching Schedule (Admin & Kepala Sekolah & Waka Kurikulum)
    Route::middleware('check.role:admin,kepala_sekolah,waka_kurikulum')->group(function () {
        Route::get('/teaching-schedule', \App\Livewire\TeachingSchedule\Index::class)->name('teaching-schedule.index');
        Route::get('/teaching-schedule/pkl-management', \App\Livewire\TeachingSchedule\PklManagement::class)->name('teaching-schedule.pkl-management');
    });
    
    // Jenis Asesmen (Admin & Waka Kurikulum)
    Route::middleware('check.role:admin,waka_kurikulum')->get('/assessment-labels', \App\Livewire\AssessmentLabel\Index::class)->name('assessment-labels.index');

        // Master Data - Mata Pelajaran (Admin & Kepala Sekolah)
    Route::middleware('check.role:admin,kepala_sekolah')->prefix('subjects')->name('subjects.')->group(function () {
        Route::get('/', SubjectIndex::class)->name('index');
        Route::get('/create', SubjectCreate::class)->name('create');
        Route::get('/export', [ExportController::class, 'subjects'])->name('export');
        Route::get('/{id}/edit', SubjectEdit::class)->name('edit');
    });
    
    // Master Data - Kelas (Admin & Kepala Sekolah)
    Route::middleware('check.role:admin,kepala_sekolah')->prefix('classes')->name('classes.')->group(function () {
        Route::get('/', SchoolClassIndex::class)->name('index');
        Route::get('/create', SchoolClassCreate::class)->name('create');
        Route::get('/{id}/edit', SchoolClassEdit::class)->name('edit');
    });
    
    // Users (Admin & Kepala Sekolah)
    Route::middleware('check.role:admin,kepala_sekolah')->prefix('users')->name('users.')->group(function () {
        Route::get('/', UserIndex::class)->name('index');
        Route::get('/create', UserCreate::class)->name('create');
        Route::get('/import', UserImport::class)->name('import');
        Route::get('/{id}/edit', UserEdit::class)->name('edit');
        
        // Alumni - Tab khusus untuk alumni
        Route::get('/alumni', UsersAlumni::class)->name('alumni');
    });
    
    // Arsip Tahun Ajaran (Admin, Kepala Sekolah, Waka Kurikulum)
    Route::middleware('check.role:admin,kepala_sekolah,waka_kurikulum')->get('/arsip', ArsipIndex::class)->name('arsip.index');

    // Homeroom Survey / Pemetaan Guru Wali (Admin & Waka Kurikulum)
    Route::middleware('check.role:admin,waka_kurikulum')->prefix('admin/pemetaan-wali')->name('homeroom-survey.admin.')->group(function () {
        // Periods Management
        Route::get('/periode', \App\Livewire\HomeroomSurvey\Admin\Periods\Index::class)->name('periods.index');
        Route::get('/periode/create', \App\Livewire\HomeroomSurvey\Admin\Periods\Create::class)->name('periods.create');
        Route::get('/periode/{id}/edit', \App\Livewire\HomeroomSurvey\Admin\Periods\Edit::class)->name('periods.edit');
        
        // Candidates Management
        Route::get('/periode/{periodId}/kandidat', \App\Livewire\HomeroomSurvey\Admin\Candidates\Manage::class)->name('candidates.manage');

        // Global Questions Settings
        Route::get('/pengaturan-pertanyaan', \App\Livewire\HomeroomSurvey\Admin\Questions\Settings::class)->name('questions.settings');

        // Monitoring & Results
        Route::get('/periode/{periodId}/responden', \App\Livewire\HomeroomSurvey\Admin\Monitoring\Responders::class)->name('monitoring.responders');
        Route::get('/periode/{periodId}/hasil', \App\Livewire\HomeroomSurvey\Admin\Monitoring\Results::class)->name('monitoring.results');

        // Excel Exports
        Route::get('/periode/{periodId}/responden/export', [\App\Http\Controllers\HomeroomSurveyExportController::class, 'exportResponders'])->name('monitoring.responders.export');
        Route::get('/periode/{periodId}/hasil/export', [\App\Http\Controllers\HomeroomSurveyExportController::class, 'exportResults'])->name('monitoring.results.export');
        Route::get('/periode/{periodId}/penetapan/export', [\App\Http\Controllers\HomeroomSurveyExportController::class, 'exportAssignments'])->name('monitoring.assignments.export');
    });

    // Guru Wali — Pendampingan (Guru, Waka Kurikulum, Kepala Sekolah, Admin)
    Route::middleware('check.role:guru,waka_kurikulum,kepala_sekolah,admin')->prefix('guru-wali')->name('guru-wali.')->group(function () {
        Route::get('/administrasi', \App\Livewire\GuruWali\Administration::class)->name('administration');
        Route::get('/binaan', \App\Livewire\GuruWali\MyStudents::class)->name('students');
        Route::get('/binaan/{periodId}/daftar-word/{teacherId?}', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadStudentsWord'])->name('students.word');
        Route::get('/binaan/{periodId}/profil-template-word', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadProfileTemplateWord'])->name('profiles.template-word');
        Route::get('/binaan/{periodId}/profil-word/{studentId}', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadProfileWord'])->name('profiles.word');
        Route::get('/jurnal', \App\Livewire\GuruWali\Journals::class)->name('journals');
        Route::get('/jurnal/template-word/{periodId}', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadJournalTemplateWord'])->name('journals.template-word');
        Route::get('/jurnal/{journalId}/cetak', [\App\Http\Controllers\GuruWaliReportController::class, 'printJournal'])->name('journals.print');
        Route::get('/jurnal/{journalId}/word', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadJournalWord'])->name('journals.word');
        Route::get('/perkembangan', \App\Livewire\GuruWali\Progress::class)->name('progress');
        Route::get('/perkembangan/template-word/{periodId}', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadDevelopmentTemplateWord'])->name('development.template-word');
        Route::get('/perkembangan/{id}/word', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadDevelopmentWord'])->name('development.word');
        Route::get('/konsultasi/template-word/{periodId}', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadConsultationTemplateWord'])->name('consultations.template-word');
        Route::get('/konsultasi/{id}/word', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadConsultationWord'])->name('consultations.word');
        Route::get('/laporan/{periodId}/{teacherId?}', [\App\Http\Controllers\GuruWaliReportController::class, 'printReport'])->name('report.print');
        Route::get('/laporan-word/{periodId}/{teacherId?}', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadReportWord'])->name('report.word');
        Route::get('/sk/{periodId}/download', [\App\Http\Controllers\GuruWaliReportController::class, 'downloadSk'])->name('sk.download');
    });

    // Guru Wali — Monev (Admin, Waka Kurikulum, Kepala Sekolah)
    Route::middleware('check.role:admin,waka_kurikulum,kepala_sekolah')->prefix('admin/pemetaan-wali')->name('guru-wali.')->group(function () {
        Route::get('/monev', \App\Livewire\GuruWali\Monitoring::class)->name('monev');
        Route::get('/monev/{periodId}/export', [\App\Http\Controllers\GuruWaliReportController::class, 'exportMonev'])->name('monev.export');
    });

    // Class Promotion / Kenaikan Kelas (Admin & Waka Kurikulum)
    Route::middleware('check.role:admin,waka_kurikulum')->prefix('class-promotion')->name('class-promotion.')->group(function () {
        Route::get('/', ClassPromotionIndex::class)->name('index');
        Route::get('/history', ClassPromotionHistory::class)->name('history');
    });
    
    // Teaching Journal (Guru, Waka, Kepsek, Admin)
    Route::middleware('check.role:admin,waka_kurikulum,kepala_sekolah,guru')->prefix('teaching-journal')->name('teaching-journal.')->group(function () {
        Route::get('/', TeachingJournalIndex::class)->name('index');
        Route::get('/create', TeachingJournalCreate::class)->name('create');
        Route::get('/{id}/edit', TeachingJournalEdit::class)->name('edit');
    });
    
    // Teaching Materials / Perangkat Ajar (Guru, Waka, Kepsek, Admin)
    Route::middleware('check.role:admin,waka_kurikulum,kepala_sekolah,guru')->prefix('teaching-materials')->name('teaching-materials.')->group(function () {
        Route::get('/', \App\Livewire\TeachingMaterial\Index::class)->name('index');
        Route::get('/create', \App\Livewire\TeachingMaterial\Create::class)->name('create');
        
        // Approval (Waka & Admin only)
        Route::middleware('check.role:admin,waka_kurikulum')->group(function () {
            Route::get('/approval', \App\Livewire\TeachingMaterial\Approval::class)->name('approval');
        });
        
        // Monitoring (Admin, Waka, Kepsek)
        Route::middleware('check.role:admin,waka_kurikulum,kepala_sekolah')->group(function () {
            Route::get('/monitoring', \App\Livewire\TeachingMaterial\Monitoring::class)->name('monitoring');
        });
        
        Route::get('/{id}', \App\Livewire\TeachingMaterial\Show::class)->name('show');
        Route::get('/{id}/edit', \App\Livewire\TeachingMaterial\Edit::class)->name('edit');
        Route::get('/{id}/versions', \App\Livewire\TeachingMaterial\VersionHistory::class)->name('versions');
        
        // Downloads
        Route::get('/{id}/download', [\App\Http\Controllers\TeachingMaterialController::class, 'download'])->name('download');
        Route::get('/{materialId}/attachments/{attachmentId}/download', [\App\Http\Controllers\TeachingMaterialController::class, 'downloadAttachment'])->name('attachment.download');
        Route::get('/{id}/attachments/download-all', [\App\Http\Controllers\TeachingMaterialController::class, 'downloadAllAttachments'])->name('attachments.download-all');
        
        // Preview
        Route::get('/preview', [\App\Http\Controllers\TeachingMaterialController::class, 'preview'])->name('preview');
    });
    
    // Profile & Password
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/edit', \App\Livewire\Profile\Edit::class)->name('edit');
        Route::get('/change-password', ChangePassword::class)->name('change-password');
    });
    
    // Assessments - Admin/Waka Kurikulum Only
    Route::middleware('check.role:admin,waka_kurikulum')->prefix('assessments')->name('assessment.')->group(function () {
        Route::get('/', AssessmentIndex::class)->name('index');
        Route::get('/create', AssessmentCreate::class)->name('create');
        Route::get('/{id}/edit', AssessmentEdit::class)->name('edit');
        Route::get('/{id}/questions', AssessmentManageQuestions::class)->name('questions');
        Route::get('/{id}/monitoring', AssessmentMonitoring::class)->name('monitoring');
    });
    
    // Assessment Class Report - Teachers, Waka, Kepsek, Admin
    Route::middleware('check.role:admin,waka_kurikulum,kepala_sekolah,guru')->group(function () {
        Route::get('/assessment/class-report', AssessmentClassReport::class)->name('assessment.class-report');
        Route::get('/assessment/student-profile/{userId}/{assessmentId}', AssessmentStudentProfile::class)->name('assessment.student-profile');
    });
    
    // Teacher Assessment — Guru + Admin + Waka Kurikulum
    Route::middleware('check.role:guru,admin,waka_kurikulum')->prefix('teacher/assessment')->name('teacher.assessment.')->group(function () {
        Route::get('/', TeacherAssessmentIndex::class)->name('index');
        Route::get('/create', TeacherAssessmentCreateEdit::class)->name('create');
        Route::get('/{id}/edit', TeacherAssessmentCreateEdit::class)->name('edit');
        Route::get('/{id}/questions', TeacherAssessmentManageQuestions::class)->name('questions');
        Route::get('/{id}/results', TeacherAssessmentResults::class)->name('results');
        Route::get('/{assessmentId}/grade/{studentId}', TeacherAssessmentGradeEssay::class)->name('grade');
        Route::get('/{id}/input-nilai', \App\Livewire\TeacherAssessment\InputNilaiDirect::class)->name('input-nilai');
        Route::get('/{assessmentId}/template-nilai/{classId}', \App\Http\Controllers\NilaiTemplateController::class)->name('template-nilai');
        Route::get('/rapor-asts', TeacherAssessmentRaporAsts::class)->name('rapor-asts');
        Route::get('/rapor-asts/cetak/{studentId}', RaporAstsCetakController::class)->name('rapor-asts.cetak');
    });
    // Admin Rapor ASTS - Admin & Waka Kurikulum Only
    Route::middleware('check.role:admin,waka_kurikulum')->prefix('admin/rapor-asts')->name('admin.rapor-asts.')->group(function () {
        Route::get('/', AssessmentAdminRaporAsts::class)->name('index');
        Route::get('/cetak/{classId}/{studentId}', AdminRaporAstsCetakController::class)->name('cetak');
    });

    // ASTS Schedule Monitoring
    Route::middleware('check.role:admin,waka_kurikulum')->group(function () {
        Route::get('/admin/asts-monitoring', AstsMonitoring::class)->name('admin.asts-monitoring.index');
        Route::get('/admin/asts-monitoring/template', [AstsMonitoringController::class, 'downloadTemplate'])->name('admin.asts-monitoring.template');
    });


    // Student Assessment - Siswa Only
    Route::middleware('check.role:siswa')->prefix('student/assessment')->name('student.assessment.')->group(function () {
        Route::get('/', StudentAssessmentIndex::class)->name('index');
        // Route::get('/{id}/take', StudentAssessmentTake::class)->name('take'); // OLD Livewire version
        Route::get('/{id}/take', [AssessmentSubmitController::class, 'show'])->name('take'); // VARK/Diagnostic
        Route::get('/{id}/quiz', StudentQuizTake::class)->name('quiz'); // Quiz Guru
        Route::post('/{id}/submit', [AssessmentSubmitController::class, 'submit'])->name('submit');
        Route::get('/{id}/result', StudentAssessmentResult::class)->name('result');
        Route::get('/{id}/preview', TeacherAssessmentPreview::class)->name('preview');
    });
    
    // Logout
    Route::post('/logout', LogoutController::class)->name('logout');
});

// =====================================================
// Public API endpoints (no auth required)
// Used by Absensi system for integration
// =====================================================
Route::prefix('api')->group(function () {
    Route::get('/holidays', [\App\Http\Controllers\Api\HolidayApiController::class, 'index']);
});
    // =====================================================
    // Pembelajaran PKL (LMS selama masa PKL)
    // =====================================================
    
    // Guru: Dashboard & Course Management
    Route::middleware('check.role:admin,guru,kepala_sekolah,waka_kurikulum')->group(function () {

                Route::get('/pkl-learning', \App\Livewire\PklLearning\Dashboard::class)->name('pkl-learning.dashboard');
        Route::get('/pkl-learning/{course}/edit', App\Livewire\PklLearning\CourseEdit::class)->whereNumber('course')->name('pkl-learning.edit');
        Route::get('/pkl-learning/create', \App\Livewire\PklLearning\CourseCreate::class)->name('pkl-learning.create');
        Route::get('/pkl-learning/{course}', \App\Livewire\PklLearning\CourseShow::class)->whereNumber('course')->name('pkl-learning.show');
        Route::post('/pkl-learning/{course}/toggle-publish', [\App\Http\Controllers\PklCourseActionController::class, 'togglePublish'])->name('pkl-learning.toggle-publish');
        Route::delete('/pkl-learning/{course}/delete', [\App\Http\Controllers\PklCourseActionController::class, 'destroy'])->name('pkl-learning.destroy');
        Route::get('/pkl-learning/quiz-grading/{quiz}', App\Livewire\PklLearning\QuizGrading::class)->name('pkl-learning.quiz-grading');
        Route::get('/pkl-learning/grading/{assignment}', \App\Livewire\PklLearning\AssignmentGrading::class)->name('pkl-learning.grading');
    });

    // Wali Kelas Monitoring
    Route::middleware('check.role:guru,admin,kepala_sekolah,waka_kurikulum')->group(function () {
        Route::get('/pkl-learning-wali-monitoring', \App\Livewire\PklLearning\WaliKelasMonitoring::class)->name('pkl-learning.wali-monitoring');

        // PKL Lapangan (Guru + Admin)
        Route::get('/pkl-field/visits', \App\Livewire\PklField\VisitMonitoring::class)->name('pkl-field.visits');
        Route::get('/pkl-field/journal-review', \App\Livewire\PklField\StudentJournal::class)->name('pkl-field.journal-review');
        Route::get('/pkl-field/assessment-grading', \App\Livewire\PklField\AssessmentGrading::class)->name('pkl-field.assessment-grading');
    });

    // Admin/Kepsek: Monitoring
    Route::middleware('check.role:admin,kepala_sekolah,waka_kurikulum')->group(function () {
        Route::get('/pkl-learning-periods', \App\Livewire\PklLearning\PeriodManager::class)->name('pkl-learning.periods');
        Route::get('/pkl-learning-monitoring', \App\Livewire\PklLearning\Monitoring::class)->name('pkl-learning.monitoring');

        // PKL Lapangan (DU/DI)
        Route::get('/pkl-field/companies', \App\Livewire\PklField\CompanyManager::class)->name('pkl-field.companies');
        Route::get('/pkl-field/placements', \App\Livewire\PklField\PlacementManager::class)->name('pkl-field.placements');
        Route::get('/pkl-field/supervisors', \App\Livewire\PklField\SupervisorAssignment::class)->name('pkl-field.supervisors');
        Route::get('/pkl-field/assessment-setting', \App\Livewire\PklField\AssessmentSetting::class)->name('pkl-field.assessment-setting');
    });

    // Siswa: Akses Pembelajaran PKL
    Route::middleware('check.role:siswa')->group(function () {
        Route::get('/pkl-learning/student', \App\Livewire\PklLearning\StudentDashboard::class)->name('pkl-learning.student.dashboard');
        Route::get('/pkl-learning/student/course/{course}', \App\Livewire\PklLearning\StudentCourse::class)->name('pkl-learning.student.course');
        Route::get('/pkl-learning/student/submission/{assignment}', \App\Livewire\PklLearning\StudentSubmission::class)->name('pkl-learning.student.submission');
        Route::get('/pkl-learning/student/quiz/{quiz}', \App\Livewire\PklLearning\StudentQuiz::class)->name('pkl-learning.student.quiz');
        Route::get('/pkl-field/journal', \App\Livewire\PklField\StudentJournal::class)->name('pkl-field.journal');
    });

