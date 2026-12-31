<?php

namespace App\Livewire\HomeroomSurvey\Admin\Monitoring;

use App\Livewire\BaseComponent;
use App\Models\HomeroomSurveyPeriod;
use App\Models\HomeroomSurveyResponse;
use App\Models\HomeroomSurveyAnswer;
use App\Models\HomeroomSurveyCandidate;
use App\Models\HomeroomSurveyAssignment;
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
    
    // Search for Assignments tab
    public $searchAssignment = '';
    public $filterAssignmentTeacher = '';
    public $filterAssignmentMethod = '';
    public $assignmentPriority = 'x_xi_first'; // score, x_xi_first, grade_order
    public $perPage = 20;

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

    public function updatingSearchAssignment()
    {
        $this->resetPage();
    }

    public function updatingFilterAssignmentTeacher()
    {
        $this->resetPage();
    }

    public function updatingFilterAssignmentMethod()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    private function resolvePerPage(): int
    {
        return $this->perPage === 'all' ? 10000 : max(1, (int) $this->perPage);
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
     * Run automatic fair assignment based on student preference scores & teacher max_capacity.
     * Pass 1: Process students with strongest preference first, assign highest-scoring candidate with remaining quota.
     * Pass 2: Any remaining student whose preferred teachers are all full is assigned to the candidate with fewest assigned students.
     */
    public function autoAssign()
    {
        $candidates = HomeroomSurveyCandidate::where('period_id', $this->periodId)
            ->where('is_active', true)
            ->with('teacher')
            ->get();

        if ($candidates->isEmpty()) {
            session()->flash('error', 'Belum ada guru kandidat aktif untuk periode ini.');
            return;
        }

        $responses = HomeroomSurveyResponse::where('period_id', $this->periodId)
            ->with(['answers', 'student.schoolClass'])
            ->orderBy('submitted_at', 'asc')
            ->get();

        if ($responses->isEmpty()) {
            session()->flash('error', 'Belum ada siswa yang mengisi angket untuk ditetapkan.');
            return;
        }

        $capacities = [];
        $assignedCounts = [];
        foreach ($candidates as $candidate) {
            $tid = $candidate->teacher_id;
            $capacities[$tid] = ($candidate->max_capacity && $candidate->max_capacity > 0)
                ? (int) $candidate->max_capacity
                : PHP_INT_MAX;
            $assignedCounts[$tid] = 0;
        }

        $candidateIds = array_keys($capacities);

        $priorityMode = $this->assignmentPriority;

        // Build preference lists sorted by priority mode, then score descending, then submission time
        $studentQueue = $responses->map(function ($response) use ($candidateIds, $priorityMode) {
            $scores = $response->calculateTeacherScores();
            $filtered = [];
            foreach ($scores as $teacherId => $score) {
                if (in_array($teacherId, $candidateIds, true)) {
                    $filtered[$teacherId] = (int) $score;
                }
            }

            $topScore = !empty($filtered) ? reset($filtered) : 0;
            $grade = strtoupper(trim($response->student?->schoolClass?->grade ?? ''));

            $gradePriority = match ($priorityMode) {
                'x_xi_first' => match ($grade) {
                    'X', 'XI' => 1,
                    'XII' => 2,
                    default => 99,
                },
                'grade_order' => match ($grade) {
                    'X' => 1,
                    'XI' => 2,
                    'XII' => 3,
                    default => 99,
                },
                default => 1,
            };

            return [
                'student_id' => $response->student_id,
                'grade_priority' => $gradePriority,
                'submitted_at' => $response->submitted_at?->timestamp ?? 0,
                'top_score' => $topScore,
                'scores' => $filtered,
            ];
        })->sort(function ($a, $b) {
            if ($a['grade_priority'] !== $b['grade_priority']) {
                return $a['grade_priority'] <=> $b['grade_priority'];
            }
            if ($a['top_score'] !== $b['top_score']) {
                return $b['top_score'] <=> $a['top_score'];
            }
            return $a['submitted_at'] <=> $b['submitted_at'];
        })->values()->all();

        $assignments = [];
        $unassigned = [];
        $scoreCount = 0;
        $fallbackCount = 0;

        // Pass 1: assign by highest preference score within capacity
        foreach ($studentQueue as $item) {
            $chosenTeacherId = null;
            $chosenScore = 0;

            foreach ($item['scores'] as $teacherId => $score) {
                if ($assignedCounts[$teacherId] < $capacities[$teacherId]) {
                    $chosenTeacherId = $teacherId;
                    $chosenScore = $score;
                    break;
                }
            }

            if ($chosenTeacherId !== null) {
                $assignedCounts[$chosenTeacherId]++;
                $assignments[] = [
                    'period_id' => $this->periodId,
                    'student_id' => $item['student_id'],
                    'teacher_id' => $chosenTeacherId,
                    'score' => $chosenScore,
                    'assignment_method' => 'auto_score',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $scoreCount++;
            } else {
                $unassigned[] = $item;
            }
        }

        // Pass 2: fallback to teacher with remaining capacity and fewest assigned students
        $stillUnassigned = 0;
        foreach ($unassigned as $item) {
            $bestTeacherId = null;
            $minLoad = PHP_INT_MAX;

            foreach ($candidateIds as $tid) {
                if ($assignedCounts[$tid] < $capacities[$tid] && $assignedCounts[$tid] < $minLoad) {
                    $minLoad = $assignedCounts[$tid];
                    $bestTeacherId = $tid;
                }
            }

            if ($bestTeacherId !== null) {
                $assignedCounts[$bestTeacherId]++;
                $assignments[] = [
                    'period_id' => $this->periodId,
                    'student_id' => $item['student_id'],
                    'teacher_id' => $bestTeacherId,
                    'score' => $item['scores'][$bestTeacherId] ?? 0,
                    'assignment_method' => 'auto_fallback',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $fallbackCount++;
            } else {
                $stillUnassigned++;
            }
        }

        DB::transaction(function () use ($assignments) {
            HomeroomSurveyAssignment::where('period_id', $this->periodId)->delete();
            if (!empty($assignments)) {
                HomeroomSurveyAssignment::insert($assignments);
            }
        });

        $this->activeTab = 'assignments';
        $this->resetPage();

        $msg = "Penetapan otomatis selesai: {$scoreCount} siswa berdasarkan skor pilihan, {$fallbackCount} siswa secara merata (kuota penuh).";
        if ($stillUnassigned > 0) {
            $msg .= " Peringatan: {$stillUnassigned} siswa belum kebagian karena total kapasitas guru kurang.";
        }
        session()->flash('success', $msg);
    }

    /**
     * Manually update a student's assigned teacher
     */
    public function updateAssignmentTeacher($assignmentId, $newTeacherId)
    {
        if (!$newTeacherId) {
            return;
        }

        $assignment = HomeroomSurveyAssignment::where('period_id', $this->periodId)
            ->findOrFail($assignmentId);

        $response = HomeroomSurveyResponse::where('period_id', $this->periodId)
            ->where('student_id', $assignment->student_id)
            ->with('answers')
            ->first();

        $score = 0;
        if ($response) {
            $scores = $response->calculateTeacherScores();
            $score = (int) ($scores[$newTeacherId] ?? 0);
        }

        $assignment->update([
            'teacher_id' => $newTeacherId,
            'score' => $score,
            'assignment_method' => 'manual',
        ]);

        session()->flash('success', 'Penetapan guru wali berhasil diperbarui secara manual.');
    }

    /**
     * Clear all assignments for this period
     */
    public function resetAssignments()
    {
        HomeroomSurveyAssignment::where('period_id', $this->periodId)->delete();
        session()->flash('success', 'Semua data penetapan guru wali untuk periode ini berhasil direset.');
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

        // Class filter (supports "grade:X" for exact grade or exact class name)
        if ($this->filterClass) {
            $filterClass = $this->filterClass;
            $query->whereHas('student.schoolClass', function ($q) use ($filterClass) {
                if (str_starts_with($filterClass, 'grade:')) {
                    $q->where('grade', substr($filterClass, 6));
                } elseif (in_array($filterClass, ['X', 'XI', 'XII'], true)) {
                    $q->where('grade', $filterClass);
                } else {
                    $q->where('name', $filterClass);
                }
            });
        }

        $responses = $query->orderBy('submitted_at', 'desc')->paginate($this->resolvePerPage());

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
        $assignmentTotal = HomeroomSurveyAssignment::where('period_id', $this->periodId)->count();

        if ($this->activeTab === 'teachers') {
            $teacherResults = $this->getTeacherResults();
            
            // Manual pagination for collection
            $perPage = $this->resolvePerPage();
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
                'assignments' => null,
                'assignmentSummary' => null,
                'candidateQuotas' => collect(),
                'candidateOptions' => collect(),
                'assignmentTotal' => $assignmentTotal,
                'maxChoices' => $this->period->max_choices_per_question,
            ]);
        } elseif ($this->activeTab === 'students') {
            $studentResults = $this->getStudentResults();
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
            
            return view('livewire.homeroom-survey.admin.monitoring.results', [
                'teacherResults' => null,
                'studentResults' => $studentResults,
                'classes' => $classes,
                'assignments' => null,
                'assignmentSummary' => null,
                'candidateQuotas' => collect(),
                'candidateOptions' => collect(),
                'assignmentTotal' => $assignmentTotal,
                'maxChoices' => $this->period->max_choices_per_question,
            ]);
        } else {
            // Assignments tab
            $allAssignments = HomeroomSurveyAssignment::where('period_id', $this->periodId)->get();
            $responseCount = HomeroomSurveyResponse::where('period_id', $this->periodId)->count();

            $assignmentSummary = [
                'total_responses' => $responseCount,
                'assigned' => $allAssignments->count(),
                'by_score' => $allAssignments->where('assignment_method', 'auto_score')->count(),
                'by_fallback' => $allAssignments->where('assignment_method', 'auto_fallback')->count(),
                'by_manual' => $allAssignments->where('assignment_method', 'manual')->count(),
                'unassigned' => max(0, $responseCount - $allAssignments->count()),
            ];

            $countsByTeacher = $allAssignments->groupBy('teacher_id')->map->count();

            $candidates = HomeroomSurveyCandidate::where('period_id', $this->periodId)
                ->where('is_active', true)
                ->with('teacher')
                ->get()
                ->sortBy(fn($c) => $c->teacher?->name ?? '')
                ->values();

            $candidateQuotas = $candidates->map(function ($c) use ($countsByTeacher) {
                $used = (int) ($countsByTeacher->get($c->teacher_id) ?? 0);
                return [
                    'teacher_id' => $c->teacher_id,
                    'teacher_name' => $c->teacher?->name ?? '-',
                    'used' => $used,
                    'max_capacity' => $c->max_capacity,
                ];
            });

            $query = HomeroomSurveyAssignment::where('period_id', $this->periodId)
                ->with(['student', 'student.schoolClass', 'teacher']);

            if ($this->searchAssignment) {
                $query->whereHas('student', function ($q) {
                    $q->where('name', 'like', '%' . $this->searchAssignment . '%')
                      ->orWhere('nis', 'like', '%' . $this->searchAssignment . '%');
                });
            }

            if ($this->filterAssignmentTeacher) {
                $query->where('teacher_id', $this->filterAssignmentTeacher);
            }

            if ($this->filterAssignmentMethod) {
                $query->where('assignment_method', $this->filterAssignmentMethod);
            }

            $assignments = $query->orderBy('teacher_id')->orderBy('id')->paginate($this->resolvePerPage());

            return view('livewire.homeroom-survey.admin.monitoring.results', [
                'teacherResults' => null,
                'studentResults' => null,
                'assignments' => $assignments,
                'assignmentSummary' => $assignmentSummary,
                'candidateQuotas' => $candidateQuotas,
                'candidateOptions' => $candidates,
                'assignmentTotal' => $assignmentTotal,
                'maxChoices' => $this->period->max_choices_per_question,
            ]);
        }
    }
}
