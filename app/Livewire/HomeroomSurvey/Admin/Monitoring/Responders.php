<?php

namespace App\Livewire\HomeroomSurvey\Admin\Monitoring;

use App\Livewire\BaseComponent;
use App\Models\HomeroomSurveyPeriod;
use App\Models\HomeroomSurveyResponse;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

class Responders extends BaseComponent
{
    use WithPagination;

    public $periodId;
    public $period;
    
    // Filters
    public $search = '';
    public $filterStatus = 'all'; // all, submitted, pending
    public $filterClass = '';
    public $filterAcademicYear = '';
    public $perPage = 20;
    
    // Statistics
    public $totalStudents = 0;
    public $submittedCount = 0;
    public $pendingCount = 0;
    public $participationRate = 0;

    public function mount($periodId)
    {
        $this->periodId = $periodId;
        $this->period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);
        
        $this->calculateStatistics();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterClass()
    {
        $this->resetPage();
    }

    public function updatingFilterAcademicYear()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    /**
     * Calculate participation statistics
     */
    public function calculateStatistics()
    {
        // Get all active non-alumni students
        $this->totalStudents = User::where('role', 'siswa')
            ->where('is_active', true)
            ->where('is_alumni', false)
            ->count();
        
        // Get students who have submitted
        $this->submittedCount = HomeroomSurveyResponse::where('period_id', $this->periodId)
            ->distinct('student_id')
            ->count('student_id');
        
        $this->pendingCount = max(0, $this->totalStudents - $this->submittedCount);
        
        $this->participationRate = $this->totalStudents > 0 
            ? round(($this->submittedCount / $this->totalStudents) * 100, 1)
            : 0;
    }

    /**
     * Get list of students with their submission status
     */
    private function getStudentsQuery()
    {
        $periodId = $this->periodId;

        $query = User::query()
            ->where('role', 'siswa')
            ->where('is_active', true)
            ->where('is_alumni', false)
            ->with(['schoolClass', 'schoolClass.academicYear']);

        // Search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('nis', 'like', '%' . $this->search . '%')
                  ->orWhere('nisn', 'like', '%' . $this->search . '%');
            });
        }

        // Class filter (supports "grade:X" for exact grade or exact class name)
        if ($this->filterClass) {
            $filterClass = $this->filterClass;
            $query->whereHas('schoolClass', function ($q) use ($filterClass) {
                if (str_starts_with($filterClass, 'grade:')) {
                    $q->where('grade', substr($filterClass, 6));
                } elseif (in_array($filterClass, ['X', 'XI', 'XII'], true)) {
                    $q->where('grade', $filterClass);
                } else {
                    $q->where('name', $filterClass);
                }
            });
        }

        // Academic Year filter
        if ($this->filterAcademicYear) {
            $query->whereHas('schoolClass.academicYear', function ($q) {
                $q->where('id', $this->filterAcademicYear);
            });
        }

        // Status filter applied at DB level so pagination remains valid
        if ($this->filterStatus === 'submitted') {
            $query->whereExists(function ($sub) use ($periodId) {
                $sub->selectRaw(1)
                    ->from('homeroom_survey_responses')
                    ->whereColumn('homeroom_survey_responses.student_id', 'users.id')
                    ->where('homeroom_survey_responses.period_id', $periodId);
            });
        } elseif ($this->filterStatus === 'pending') {
            $query->whereNotExists(function ($sub) use ($periodId) {
                $sub->selectRaw(1)
                    ->from('homeroom_survey_responses')
                    ->whereColumn('homeroom_survey_responses.student_id', 'users.id')
                    ->where('homeroom_survey_responses.period_id', $periodId);
            });
        }

        return $query->orderBy('name');
    }

    /**
     * Get students with submission status (no N+1)
     */
    private function getStudentsWithStatus()
    {
        $perPage = $this->perPage === 'all' ? 10000 : max(1, (int) $this->perPage);
        $students = $this->getStudentsQuery()->paginate($perPage);
        $studentIds = $students->pluck('id')->all();

        $responsesByStudent = HomeroomSurveyResponse::where('period_id', $this->periodId)
            ->whereIn('student_id', $studentIds)
            ->get()
            ->keyBy('student_id');

        foreach ($students as $student) {
            $response = $responsesByStudent->get($student->id);
            $student->has_submitted = $response !== null;
            $student->submitted_at = $response?->submitted_at;
        }

        return $students;
    }

    /**
     * Reset all filters
     */
    public function resetFilters()
    {
        $this->search = '';
        $this->filterStatus = 'all';
        $this->filterClass = '';
        $this->filterAcademicYear = '';
        $this->resetPage();
    }

    #[Layout('components.layouts.app')]
    #[Title('Monitoring Responden - Pemetaan Guru Wali')]
    public function render()
    {
        // Recalculate statistics on each render
        $this->calculateStatistics();

        $students = $this->getStudentsWithStatus();
        
        // Get unique classes for filter
        $classes = User::where('role', 'siswa')
            ->where('is_active', true)
            ->where('is_alumni', false)
            ->whereNotNull('class_id')
            ->with('schoolClass')
            ->get()
            ->pluck('schoolClass.name')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        // Get academic years for filter
        $academicYears = \App\Models\AcademicYear::orderBy('start_date', 'desc')->get();

        return view('livewire.homeroom-survey.admin.monitoring.responders', [
            'students' => $students,
            'classes' => $classes,
            'academicYears' => $academicYears,
        ]);
    }
}
