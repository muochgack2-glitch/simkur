<?php

namespace App\Livewire\GuruWali;

use App\Livewire\BaseComponent;
use App\Models\GwConsultation;
use App\Models\GwDevelopmentRecord;
use App\Models\GwJournal;
use App\Models\GwStudentProfile;
use App\Models\HomeroomSurveyAssignment;
use App\Models\HomeroomSurveyPeriod;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Monitoring extends BaseComponent
{
    public $periodId;
    public $monthPeriod;

    // Detail modal for full read access (Waka / Admin / Kepsek)
    public $showDetailModal = false;
    public $detailTeacher = null;
    public $detailTab = 'journals'; // journals | profiles | development | consultations

    public function mount()
    {
        $period = HomeroomSurveyPeriod::orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->first();

        $this->periodId = $period?->id;
        $this->monthPeriod = now()->format('Y-m');
    }

    public function openTeacherDetail($teacherId)
    {
        $this->detailTeacher = User::findOrFail($teacherId);
        $this->detailTab = 'journals';
        $this->showDetailModal = true;
    }

    public function closeTeacherDetail()
    {
        $this->showDetailModal = false;
        $this->detailTeacher = null;
    }

    #[Layout('components.layouts.app')]
    #[Title('Monev Guru Wali')]
    public function render()
    {
        $periods = HomeroomSurveyPeriod::orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get();

        $rows = collect();
        $summary = [
            'total_teachers' => 0,
            'total_students' => 0,
            'month_done' => 0,
            'active_cases' => 0,
        ];

        $detailJournals = collect();
        $detailProfiles = collect();
        $detailDev = collect();
        $detailConsults = collect();

        if ($this->periodId) {
            $assignments = HomeroomSurveyAssignment::where('period_id', $this->periodId)
                ->with('teacher')
                ->get();

            $profilesByTeacher = GwStudentProfile::where('period_id', $this->periodId)->get()->groupBy('teacher_id');
            $journalsByTeacher = GwJournal::where('period_id', $this->periodId)->with('attendances')->get()->groupBy('teacher_id');
            $consultsByTeacher = GwConsultation::where('period_id', $this->periodId)->get()->groupBy('teacher_id');

            $grouped = $assignments->groupBy('teacher_id');

            $rows = $grouped->map(function ($teacherAssignments, $teacherId) use ($profilesByTeacher, $journalsByTeacher, $consultsByTeacher) {
                $teacher = $teacherAssignments->first()?->teacher;
                $studentCount = $teacherAssignments->count();
                $profilesCount = ($profilesByTeacher->get($teacherId) ?? collect())->count();
                $teacherJournals = $journalsByTeacher->get($teacherId) ?? collect();
                $monthJournals = $this->monthPeriod
                    ? $teacherJournals->where('month_period', $this->monthPeriod)
                    : $teacherJournals;
                $hasPerdana = $teacherJournals->where('meeting_type', 'perdana')->count() > 0;

                $allAtt = $teacherJournals->flatMap->attendances;
                $attRate = $allAtt->count() > 0
                    ? round(($allAtt->where('status', 'hadir')->count() / $allAtt->count()) * 100, 1)
                    : 0;

                $teacherConsults = $consultsByTeacher->get($teacherId) ?? collect();
                $activeCases = $teacherConsults->where('status', '!=', 'selesai')->count();

                return [
                    'teacher_id' => $teacherId,
                    'teacher_name' => $teacher?->name ?? '-',
                    'student_count' => $studentCount,
                    'profiles_done' => $profilesCount,
                    'has_perdana' => $hasPerdana,
                    'total_journals' => $teacherJournals->count(),
                    'month_journals' => $monthJournals->count(),
                    'attendance_rate' => $attRate,
                    'active_cases' => $activeCases,
                    'total_cases' => $teacherConsults->count(),
                ];
            })->sortBy('teacher_name')->values();

            $summary = [
                'total_teachers' => $rows->count(),
                'total_students' => $assignments->count(),
                'month_done' => $rows->where('month_journals', '>', 0)->count(),
                'active_cases' => $rows->sum('active_cases'),
            ];

            if ($this->showDetailModal && $this->detailTeacher) {
                $tid = $this->detailTeacher->id;
                $detailJournals = GwJournal::where('period_id', $this->periodId)
                    ->where('teacher_id', $tid)
                    ->with(['attendances', 'attendances.student'])
                    ->orderByDesc('meeting_date')
                    ->get();

                $detailProfiles = GwStudentProfile::where('period_id', $this->periodId)
                    ->where('teacher_id', $tid)
                    ->with(['student', 'student.schoolClass'])
                    ->get();

                $detailDev = GwDevelopmentRecord::where('period_id', $this->periodId)
                    ->where('teacher_id', $tid)
                    ->with(['student', 'student.schoolClass'])
                    ->orderByDesc('record_date')
                    ->get();

                $detailConsults = GwConsultation::where('period_id', $this->periodId)
                    ->where('teacher_id', $tid)
                    ->with(['student', 'student.schoolClass'])
                    ->orderByDesc('consultation_date')
                    ->get();
            }
        }

        return view('livewire.guru-wali.monitoring', [
            'periods' => $periods,
            'rows' => $rows,
            'summary' => $summary,
            'detailJournals' => $detailJournals,
            'detailProfiles' => $detailProfiles,
            'detailDev' => $detailDev,
            'detailConsults' => $detailConsults,
        ]);
    }
}
