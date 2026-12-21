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
}
