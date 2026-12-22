<?php

namespace App\Http\Controllers;

use App\Exports\GuruWaliMonevExport;
use App\Models\GwConsultation;
use App\Models\GwDevelopmentRecord;
use App\Models\GwJournal;
use App\Models\GwStudentProfile;
use App\Models\HomeroomSurveyAssignment;
use App\Models\HomeroomSurveyPeriod;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class GuruWaliReportController extends Controller
{
    protected function getKopSuratUrl(): ?string
    {
        $kopSuratRaw = Setting::getValue('kop_surat_rapor', '');
        if ($kopSuratRaw && Storage::disk('public')->exists($kopSuratRaw)) {
            return Storage::disk('public')->url($kopSuratRaw);
        }
        return null;
    }

    protected function getKopSuratDataUri(): ?string
    {
        $kopSuratRaw = Setting::getValue('kop_surat_rapor', '');
        if ($kopSuratRaw && Storage::disk('public')->exists($kopSuratRaw)) {
            $path = Storage::disk('public')->path($kopSuratRaw);
            $mime = @mime_content_type($path) ?: 'image/png';
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        }
        return null;
    }

    protected function getImageDataUri(?string $storagePath): ?string
    {
        if (!$storagePath || !Storage::disk('public')->exists($storagePath)) {
            return null;
        }
        $ext = strtolower(pathinfo($storagePath, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            return null;
        }
        $path = Storage::disk('public')->path($storagePath);
        $mime = @mime_content_type($path) ?: 'image/jpeg';
        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }

    protected function canMonitor(): bool
    {
        $user = auth()->user();
        return $user && in_array($user->role, ['admin', 'waka_kurikulum', 'kepala_sekolah'], true);
    }

    public function printJournal($journalId)
    {
        $journal = GwJournal::with([
            'period',
            'period.academicYear',
            'teacher',
            'attendances',
            'attendances.student',
            'attendances.student.schoolClass',
        ])->findOrFail($journalId);

        if ($journal->teacher_id !== auth()->id() && !$this->canMonitor()) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak jurnal ini.');
        }

        $kopSuratUrl = $this->getKopSuratUrl();
        $schoolName = Setting::getValue('school_name', 'SMK PGRI Blora');
        $principalName = Setting::getValue('principal_name', '........................................');
        $principalNiy = Setting::getValue('principal_niy', '........................');
        $signatureCity = Setting::getValue('signature_city', 'Blora');

        $attachmentUrl = $journal->attachment_path && Storage::disk('public')->exists($journal->attachment_path)
            ? Storage::disk('public')->url($journal->attachment_path)
            : null;

        return view('guru-wali.print-journal', compact(
            'journal',
            'kopSuratUrl',
            'schoolName',
            'principalName',
            'principalNiy',
            'signatureCity',
            'attachmentUrl'
        ));
    }

    public function printReport($periodId, $teacherId = null)
    {
        $period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);

        $targetTeacherId = $teacherId ? (int) $teacherId : auth()->id();
        if ($targetTeacherId !== auth()->id() && !$this->canMonitor()) {
            abort(403, 'Anda tidak memiliki akses untuk mencetak laporan ini.');
        }

        $teacher = User::findOrFail($targetTeacherId);

        $assignments = HomeroomSurveyAssignment::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->with(['student', 'student.schoolClass'])
            ->get()
            ->sortBy(fn ($a) => $a->student?->name ?? '')
            ->values();

        $profiles = GwStudentProfile::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->get()
            ->keyBy('student_id');

        $journals = GwJournal::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->with('attendances')
            ->orderBy('meeting_date')
            ->get();

        $devRecords = GwDevelopmentRecord::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->orderByDesc('record_date')
            ->get()
            ->groupBy('student_id');

        $consultations = GwConsultation::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->with('student')
            ->orderBy('consultation_date')
            ->get();

        $kopSuratUrl = $this->getKopSuratUrl();
        $schoolName = Setting::getValue('school_name', 'SMK PGRI Blora');
        $principalName = Setting::getValue('principal_name', '........................................');
        $principalNiy = Setting::getValue('principal_niy', '........................');
        $signatureCity = Setting::getValue('signature_city', 'Blora');

        return view('guru-wali.print-report', compact(
            'period',
            'teacher',
            'assignments',
            'profiles',
            'journals',
            'devRecords',
            'consultations',
            'kopSuratUrl',
            'schoolName',
            'principalName',
            'principalNiy',
            'signatureCity'
        ));
    }

    public function downloadSk($periodId)
    {
        $period = HomeroomSurveyPeriod::findOrFail($periodId);

        if (!$period->sk_file_path || !Storage::disk('public')->exists($period->sk_file_path)) {
            abort(404, 'File SK Penugasan belum tersedia.');
        }

        $filename = 'SK-Guru-Wali-' . Str::slug($period->name) . '.pdf';
        return Storage::disk('public')->download($period->sk_file_path, $filename);
    }

    public function exportMonev($periodId)
    {
        if (!$this->canMonitor()) {
            abort(403);
        }

        $period = HomeroomSurveyPeriod::findOrFail($periodId);
        $slug = Str::slug($period->name);

        return Excel::download(
            new GuruWaliMonevExport($period),
            "monev-guru-wali-{$slug}.xlsx"
        );
    }

    public function downloadJournalTemplateWord($periodId)
    {
        $period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);
        $teacher = auth()->user();

        $students = HomeroomSurveyAssignment::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->with(['student', 'student.schoolClass'])
            ->get()
            ->sortBy(fn ($a) => $a->student?->name ?? '')
            ->values();

        $kopDataUri = $this->getKopSuratDataUri();
        $schoolName = Setting::getValue('school_name', 'SMK PGRI Blora');
        $principalName = Setting::getValue('principal_name', '........................................');
        $principalNiy = Setting::getValue('principal_niy', '........................');
        $signatureCity = Setting::getValue('signature_city', 'Blora');

        $html = view('guru-wali.word-journal', [
            'isTemplate' => true,
            'journal' => null,
            'period' => $period,
            'teacher' => $teacher,
            'students' => $students,
            'attendances' => collect(),
            'kopDataUri' => $kopDataUri,
            'attachmentDataUri' => null,
            'schoolName' => $schoolName,
            'principalName' => $principalName,
            'principalNiy' => $principalNiy,
            'signatureCity' => $signatureCity,
        ])->render();

        $filename = 'Template-Jurnal-Guru-Wali-' . Str::slug($teacher->name) . '.doc';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function downloadJournalWord($journalId)
    {
        $journal = GwJournal::with([
            'period',
            'period.academicYear',
            'teacher',
            'attendances',
            'attendances.student',
            'attendances.student.schoolClass',
        ])->findOrFail($journalId);

        if ($journal->teacher_id !== auth()->id() && !$this->canMonitor()) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh jurnal ini.');
        }

        $kopDataUri = $this->getKopSuratDataUri();
        $attachmentDataUri = $this->getImageDataUri($journal->attachment_path);
        $schoolName = Setting::getValue('school_name', 'SMK PGRI Blora');
        $principalName = Setting::getValue('principal_name', '........................................');
        $principalNiy = Setting::getValue('principal_niy', '........................');
        $signatureCity = Setting::getValue('signature_city', 'Blora');

        $html = view('guru-wali.word-journal', [
            'isTemplate' => false,
            'journal' => $journal,
            'period' => $journal->period,
            'teacher' => $journal->teacher,
            'students' => collect(),
            'attendances' => $journal->attendances->sortBy(fn ($a) => $a->student?->name ?? '')->values(),
            'kopDataUri' => $kopDataUri,
            'attachmentDataUri' => $attachmentDataUri,
            'schoolName' => $schoolName,
            'principalName' => $principalName,
            'principalNiy' => $principalNiy,
            'signatureCity' => $signatureCity,
        ])->render();

        $filename = 'Jurnal-Guru-Wali-' . $journal->meeting_date->format('Y-m-d') . '-' . Str::slug($journal->teacher?->name ?? 'guru') . '.doc';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function downloadProfileTemplateWord($periodId)
    {
        $period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);
        $teacher = auth()->user();

        $kopDataUri = $this->getKopSuratDataUri();
        $schoolName = Setting::getValue('school_name', 'SMK PGRI Blora');
        $schoolAddress = Setting::getValue('school_address', '........................................');
        $principalName = Setting::getValue('principal_name', '........................................');
        $principalNiy = Setting::getValue('principal_niy', '........................');
        $signatureCity = Setting::getValue('signature_city', 'Blora');

        $html = view('guru-wali.word-profile', [
            'isTemplate' => true,
            'period' => $period,
            'teacher' => $teacher,
            'student' => null,
            'profile' => null,
            'kopDataUri' => $kopDataUri,
            'schoolName' => $schoolName,
            'schoolAddress' => $schoolAddress,
            'principalName' => $principalName,
            'principalNiy' => $principalNiy,
            'signatureCity' => $signatureCity,
        ])->render();

        $filename = 'Template-Profil-Awal-Guru-Wali.doc';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function downloadProfileWord($periodId, $studentId)
    {
        $period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);

        $assignment = HomeroomSurveyAssignment::where('period_id', $period->id)
            ->where('student_id', $studentId)
            ->with(['student', 'student.schoolClass', 'teacher'])
            ->firstOrFail();

        if ($assignment->teacher_id !== auth()->id() && !$this->canMonitor()) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh profil siswa ini.');
        }

        $profile = GwStudentProfile::where('period_id', $period->id)
            ->where('student_id', $studentId)
            ->first();

        $kopDataUri = $this->getKopSuratDataUri();
        $schoolName = Setting::getValue('school_name', 'SMK PGRI Blora');
        $schoolAddress = Setting::getValue('school_address', '........................................');
        $principalName = Setting::getValue('principal_name', '........................................');
        $principalNiy = Setting::getValue('principal_niy', '........................');
        $signatureCity = Setting::getValue('signature_city', 'Blora');

        $html = view('guru-wali.word-profile', [
            'isTemplate' => false,
            'period' => $period,
            'teacher' => $assignment->teacher,
            'student' => $assignment->student,
            'profile' => $profile,
            'kopDataUri' => $kopDataUri,
            'schoolName' => $schoolName,
            'schoolAddress' => $schoolAddress,
            'principalName' => $principalName,
            'principalNiy' => $principalNiy,
            'signatureCity' => $signatureCity,
        ])->render();

        $filename = 'Profil-Awal-' . Str::slug($assignment->student?->name ?? 'siswa') . '.doc';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function downloadDevelopmentTemplateWord($periodId)
    {
        $period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);
        $teacher = auth()->user();

        $html = view('guru-wali.word-development', [
            'isTemplate' => true,
            'period' => $period,
            'teacher' => $teacher,
            'record' => null,
            'kopDataUri' => $this->getKopSuratDataUri(),
            'schoolName' => Setting::getValue('school_name', 'SMK PGRI Blora'),
            'principalName' => Setting::getValue('principal_name', '........................................'),
            'principalNiy' => Setting::getValue('principal_niy', '........................'),
            'signatureCity' => Setting::getValue('signature_city', 'Blora'),
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Template-Pemantauan-5-Aspek-Guru-Wali.doc"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function downloadDevelopmentWord($id)
    {
        $record = GwDevelopmentRecord::with(['period', 'period.academicYear', 'student', 'student.schoolClass', 'teacher'])
            ->findOrFail($id);

        if ($record->teacher_id !== auth()->id() && !$this->canMonitor()) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh data ini.');
        }

        $html = view('guru-wali.word-development', [
            'isTemplate' => false,
            'period' => $record->period,
            'teacher' => $record->teacher,
            'record' => $record,
            'kopDataUri' => $this->getKopSuratDataUri(),
            'schoolName' => Setting::getValue('school_name', 'SMK PGRI Blora'),
            'principalName' => Setting::getValue('principal_name', '........................................'),
            'principalNiy' => Setting::getValue('principal_niy', '........................'),
            'signatureCity' => Setting::getValue('signature_city', 'Blora'),
        ])->render();

        $filename = 'Pemantauan-5-Aspek-' . Str::slug($record->student?->name ?? 'siswa') . '-' . $record->record_date->format('Y-m-d') . '.doc';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function downloadConsultationTemplateWord($periodId)
    {
        $period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);
        $teacher = auth()->user();

        $html = view('guru-wali.word-consultation', [
            'isTemplate' => true,
            'period' => $period,
            'teacher' => $teacher,
            'consultation' => null,
            'kopDataUri' => $this->getKopSuratDataUri(),
            'schoolName' => Setting::getValue('school_name', 'SMK PGRI Blora'),
            'principalName' => Setting::getValue('principal_name', '........................................'),
            'principalNiy' => Setting::getValue('principal_niy', '........................'),
            'signatureCity' => Setting::getValue('signature_city', 'Blora'),
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Template-Konsultasi-Tindak-Lanjut-Guru-Wali.doc"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function downloadConsultationWord($id)
    {
        $consultation = GwConsultation::with(['period', 'period.academicYear', 'student', 'student.schoolClass', 'teacher'])
            ->findOrFail($id);

        if ($consultation->teacher_id !== auth()->id() && !$this->canMonitor()) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh data ini.');
        }

        $html = view('guru-wali.word-consultation', [
            'isTemplate' => false,
            'period' => $consultation->period,
            'teacher' => $consultation->teacher,
            'consultation' => $consultation,
            'kopDataUri' => $this->getKopSuratDataUri(),
            'schoolName' => Setting::getValue('school_name', 'SMK PGRI Blora'),
            'principalName' => Setting::getValue('principal_name', '........................................'),
            'principalNiy' => Setting::getValue('principal_niy', '........................'),
            'signatureCity' => Setting::getValue('signature_city', 'Blora'),
        ])->render();

        $filename = 'Konsultasi-' . Str::slug($consultation->student?->name ?? 'siswa') . '-' . $consultation->consultation_date->format('Y-m-d') . '.doc';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function downloadStudentsWord($periodId, $teacherId = null)
    {
        $period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);

        $targetTeacherId = $teacherId ? (int) $teacherId : auth()->id();
        if ($targetTeacherId !== auth()->id() && !$this->canMonitor()) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh daftar binaan ini.');
        }

        $teacher = User::findOrFail($targetTeacherId);

        $assignments = HomeroomSurveyAssignment::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->with(['student', 'student.schoolClass'])
            ->get()
            ->sortBy(fn ($a) => $a->student?->name ?? '')
            ->values();

        $html = view('guru-wali.word-students', [
            'period' => $period,
            'teacher' => $teacher,
            'assignments' => $assignments,
            'kopDataUri' => $this->getKopSuratDataUri(),
            'schoolName' => Setting::getValue('school_name', 'SMK PGRI Blora'),
            'principalName' => Setting::getValue('principal_name', '........................................'),
            'principalNiy' => Setting::getValue('principal_niy', '........................'),
            'signatureCity' => Setting::getValue('signature_city', 'Blora'),
        ])->render();

        $filename = 'Daftar-Peserta-Didik-Binaan-' . Str::slug($teacher->name) . '.doc';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    public function downloadReportWord($periodId, $teacherId = null)
    {
        $period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);

        $targetTeacherId = $teacherId ? (int) $teacherId : auth()->id();
        if ($targetTeacherId !== auth()->id() && !$this->canMonitor()) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh laporan ini.');
        }

        $teacher = User::findOrFail($targetTeacherId);

        $assignments = HomeroomSurveyAssignment::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->with(['student', 'student.schoolClass'])
            ->get()
            ->sortBy(fn ($a) => $a->student?->name ?? '')
            ->values();

        $profiles = GwStudentProfile::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->get()
            ->keyBy('student_id');

        $journals = GwJournal::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->with('attendances')
            ->orderBy('meeting_date')
            ->get();

        $devRecords = GwDevelopmentRecord::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->orderByDesc('record_date')
            ->get()
            ->groupBy('student_id');

        $consultations = GwConsultation::where('period_id', $period->id)
            ->where('teacher_id', $teacher->id)
            ->with('student')
            ->orderBy('consultation_date')
            ->get();

        $html = view('guru-wali.print-report', [
            'isWord' => true,
            'period' => $period,
            'teacher' => $teacher,
            'assignments' => $assignments,
            'profiles' => $profiles,
            'journals' => $journals,
            'devRecords' => $devRecords,
            'consultations' => $consultations,
            'kopSuratUrl' => $this->getKopSuratDataUri(),
            'schoolName' => Setting::getValue('school_name', 'SMK PGRI Blora'),
            'principalName' => Setting::getValue('principal_name', '........................................'),
            'principalNiy' => Setting::getValue('principal_niy', '........................'),
            'signatureCity' => Setting::getValue('signature_city', 'Blora'),
        ])->render();

        $filename = 'Laporan-Akhir-Guru-Wali-' . Str::slug($teacher->name) . '.doc';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-word; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }
}
