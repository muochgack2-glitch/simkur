<?php

namespace App\Livewire\HomeroomSurvey\Admin\Monitoring;

use App\Livewire\BaseComponent;
use App\Models\HomeroomSurveyPeriod;
use App\Models\HomeroomSurveyResponse;
use App\Models\HomeroomSurveyAnswer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;

class Results extends BaseComponent
{
    use WithPagination;

    public $periodId;
    public $period;
    
    // Active tab: 'teachers' or 'students'
    public $activeTab = 'teachers';
    
    // Search & Sort for Teachers tab
    public $searchTeacher = '';
    public $sortBy = 'total_score'; // total_score, name
    public $sortDirection = 'desc'; // asc, desc
    
    // Search for Students tab
    public $searchStudent = '';
    public $filterClass = '';
    
    // Expanded student details
    public $expandedStudentId = null;

    public function mount($periodId)
    {
        $this->periodId = $periodId;
        $this->period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);
    }

    public function updatingSearchTeacher()
    {
        $this->resetPage();
    }

    public function updatingSearchStudent()
    {
        $this->resetPage();
    }

    public function updatingFilterClass()
    {
        $this->resetPage();
    }

    /**
     * Switch active tab
     */
    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    /**
     * Sort teachers table
     */
    public function sortTeachersBy($column)
    {
        if ($this->sortBy === $column) {
            // Toggle direction
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'desc'; // Default to desc for new column
        }
        
        $this->resetPage();
    }

    /**
     * Toggle student detail expansion
     */
    public function toggleStudentDetail($studentId)
    {
        $this->expandedStudentId = $this->expandedStudentId === $studentId ? null : $studentId;
    }

    /**
     * Delete a single student response (allows student to refill)
     */
    public function deleteResponse($responseId)
    {
        $response = HomeroomSurveyResponse::where('period_id', $this->periodId)
            ->with('student')
            ->findOrFail($responseId);

        $studentName = $response->student?->name ?? 'Siswa';
        $studentId = $response->student_id;

        $response->answers()->delete();
        $response->delete();

        if ($this->expandedStudentId === $studentId) {
            $this->expandedStudentId = null;
        }

        session()->flash('success', "Jawaban {$studentName} berhasil dihapus. Siswa tersebut sekarang dapat mengisi angket kembali.");
    }

    /**
     * Get teacher results with scoring (single grouped query, no N+1)
     */
    private function getTeacherResults()
    {
        $maxChoices = $this->period->max_choices_per_question;

        $rawCounts = HomeroomSurveyAnswer::query()
            ->select(
                'teacher_id',
                'choice_rank',
                DB::raw('COUNT(*) as rank_count'),
                DB::raw('SUM(weight) as rank_score')
            )
            ->whereHas('response', function ($q) {
                $q->where('period_id', $this->periodId);
            })
            ->groupBy('teacher_id', 'choice_rank')
            ->get();

        $teacherIds = $rawCounts->pluck('teacher_id')->unique()->values();
        $teachers = User::whereIn('id', $teacherIds)->get()->keyBy('id');

        $teacherScores = $rawCounts->groupBy('teacher_id')
            ->map(function ($rows, $teacherId) use ($teachers, $maxChoices) {
                $teacher = $teachers->get($teacherId);
                if (!$teacher) {
                    return null;
                }

                $rankBreakdown = [];
                for ($rank = 1; $rank <= $maxChoices; $rank++) {
                    $rankBreakdown[$rank] = (int) ($rows->firstWhere('choice_rank', $rank)->rank_count ?? 0);
                }

                return [
                    'teacher_id' => $teacher->id,
                    'teacher_name' => $teacher->name,
                    'teacher' => $teacher,
                    'total_score' => (int) $rows->sum('rank_score'),
                    'total_mentions' => array_sum($rankBreakdown),
                    'rank_breakdown' => $rankBreakdown,
                ];
            })
            ->filter();

        // Apply search filter
        if ($this->searchTeacher) {
            $teacherScores = $teacherScores->filter(function ($item) {
                return stripos($item['teacher_name'], $this->searchTeacher) !== false;
            });
        }

        // Apply sorting
        if ($this->sortBy === 'total_score') {
            $teacherScores = $this->sortDirection === 'asc' 
                ? $teacherScores->sortBy('total_score')
                : $teacherScores->sortByDesc('total_score');
        } elseif ($this->sortBy === 'name') {
            $teacherScores = $this->sortDirection === 'asc'
                ? $teacherScores->sortBy('teacher_name')
                : $teacherScores->sortByDesc('teacher_name');
        }

        return $teacherScores->values();
    }

    /**
     * Get student results with recommendations
     */
    private function getStudentResults()
    {
        $query = HomeroomSurveyResponse::where('period_id', $this->periodId)
            ->with(['student', 'student.schoolClass', 'answers', 'answers.teacher']);

        // Search filter
        if ($this->searchStudent) {
            $query->whereHas('student', function ($q) {
                $q->where('name', 'like', '%' . $this->searchStudent . '%')
                  ->orWhere('nis', 'like', '%' . $this->searchStudent . '%');
            });
        }

        // Class filter
        if ($this->filterClass) {
            $query->whereHas('student.schoolClass', function ($q) {
                $q->where('name', 'like', $this->filterClass . '%');
            });
        }

        $responses = $query->orderBy('submitted_at', 'desc')->paginate(20);

        // Calculate recommended teacher & teacher map using eager-loaded answers (no N+1)
        foreach ($responses as $response) {
            $teacherScores = $response->calculateTeacherScores();
            $teachersMap = $response->answers
                ->pluck('teacher')
                ->filter()
                ->keyBy('id');

            $topTeacherId = !empty($teacherScores) ? array_key_first($teacherScores) : null;
            $response->recommended_teacher = $topTeacherId ? $teachersMap->get($topTeacherId) : null;
            $response->teacher_scores = $teacherScores;
            $response->teachers_map = $teachersMap;
        }

        return $responses;
    }

    #[Layout('components.layouts.app')]
    #[Title('Hasil Rekapitulasi - Pemetaan Guru Wali')]
    public function render()
    {
        if ($this->activeTab === 'teachers') {
            $teacherResults = $this->getTeacherResults();
            
            // Manual pagination for collection
            $perPage = 20;
            $currentPage = $this->getPage();
            $teacherResults = collect($teacherResults);
            $paginatedTeachers = new \Illuminate\Pagination\LengthAwarePaginator(
                $teacherResults->forPage($currentPage, $perPage),
                $teacherResults->count(),
                $perPage,
                $currentPage,
                ['path' => request()->url()]
            );
            
            return view('livewire.homeroom-survey.admin.monitoring.results', [
                'teacherResults' => $paginatedTeachers,
                'studentResults' => null,
                'maxChoices' => $this->period->max_choices_per_question,
            ]);
        } else {
            $studentResults = $this->getStudentResults();
            
            return view('livewire.homeroom-survey.admin.monitoring.results', [
                'teacherResults' => null,
                'studentResults' => $studentResults,
                'maxChoices' => $this->period->max_choices_per_question,
            ]);
        }
    }
}
