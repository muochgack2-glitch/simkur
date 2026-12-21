<?php

namespace App\Livewire\HomeroomSurvey\Admin\Candidates;

use App\Livewire\BaseComponent;
use App\Models\HomeroomSurveyPeriod;
use App\Models\HomeroomSurveyCandidate;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Manage extends BaseComponent
{
    public HomeroomSurveyPeriod $period;
    public $periodId;
    
    // Array of selected teacher IDs
    public $selectedTeachers = [];
    
    // Array of capacities: teacher_id => max_capacity
    public $capacities = [];
    
    // Search & filter
    public $search = '';
    public $filterRole = 'all';
    public $selectAllMode = false;

    public function mount($periodId)
    {
        $this->periodId = $periodId;
        $this->period = HomeroomSurveyPeriod::with('academicYear')->findOrFail($periodId);
        
        // Load existing candidates
        $existingCandidates = HomeroomSurveyCandidate::where('period_id', $this->periodId)
            ->get();
        
        foreach ($existingCandidates as $candidate) {
            $this->selectedTeachers[] = $candidate->teacher_id;
            if ($candidate->max_capacity) {
                $this->capacities[$candidate->teacher_id] = $candidate->max_capacity;
            }
        }
    }

    /**
     * Toggle teacher selection
     */
    public function toggleTeacher($teacherId)
    {
        if (in_array($teacherId, $this->selectedTeachers)) {
            // Unselect
            $this->selectedTeachers = array_values(array_diff($this->selectedTeachers, [$teacherId]));
            unset($this->capacities[$teacherId]);
        } else {
            // Select
            $this->selectedTeachers[] = $teacherId;
        }
    }

    /**
     * Toggle select all / deselect all filtered teachers from header checkbox
     */
    public function updatedSelectAllMode($value)
    {
        if ($value) {
            $this->selectAll();
        } else {
            $this->deselectAll();
        }
    }

    /**
     * Select all filtered teachers
     */
    public function selectAll()
    {
        $teachers = $this->getFilteredTeachers();
        
        foreach ($teachers as $teacher) {
            if (!in_array($teacher->id, $this->selectedTeachers)) {
                $this->selectedTeachers[] = $teacher->id;
            }
        }
    }

    /**
     * Deselect all teachers
     */
    public function deselectAll()
    {
        $this->selectedTeachers = [];
        $this->capacities = [];
    }

    /**
     * Save candidates
     */
    public function save()
    {
        // Validate capacities (must be positive if set)
        foreach ($this->capacities as $teacherId => $capacity) {
            if ($capacity !== null && $capacity !== '' && $capacity < 1) {
                session()->flash('error', 'Kapasitas harus berupa angka positif.');
                return;
            }
        }

        // Get existing candidates
        $existingCandidates = HomeroomSurveyCandidate::where('period_id', $this->periodId)
            ->pluck('teacher_id')
            ->toArray();

        // Find candidates to delete (unchecked)
        $toDelete = array_diff($existingCandidates, $this->selectedTeachers);
        
        // Find candidates to add (newly checked)
        $toAdd = array_diff($this->selectedTeachers, $existingCandidates);

        // Delete unchecked candidates
        if (!empty($toDelete)) {
            HomeroomSurveyCandidate::where('period_id', $this->periodId)
                ->whereIn('teacher_id', $toDelete)
                ->delete();
        }

        // Add new candidates
        foreach ($toAdd as $teacherId) {
            $rawCapacity = $this->capacities[$teacherId] ?? null;
            $capacity = ($rawCapacity !== null && $rawCapacity !== '') ? (int) $rawCapacity : null;

            HomeroomSurveyCandidate::create([
                'period_id' => $this->periodId,
                'teacher_id' => $teacherId,
                'max_capacity' => $capacity,
                'is_active' => true,
            ]);
        }

        // Update capacities for existing candidates
        foreach ($this->selectedTeachers as $teacherId) {
            if (in_array($teacherId, $existingCandidates) && !in_array($teacherId, $toAdd)) {
                $rawCapacity = $this->capacities[$teacherId] ?? null;
                $capacity = ($rawCapacity !== null && $rawCapacity !== '') ? (int) $rawCapacity : null;

                HomeroomSurveyCandidate::where('period_id', $this->periodId)
                    ->where('teacher_id', $teacherId)
                    ->update([
                        'max_capacity' => $capacity,
                    ]);
            }
        }

        session()->flash('success', count($this->selectedTeachers) . ' guru kandidat berhasil disimpan untuk periode ' . $this->period->name . '.');
        
        // Redirect back to periods index
        return $this->redirect(route('homeroom-survey.admin.periods.index'), navigate: true);
    }

    /**
     * Get filtered teachers based on search and role filter
     */
    private function getFilteredTeachers()
    {
        $query = User::whereIn('role', ['guru', 'kepala_sekolah', 'waka_kurikulum'])
            ->where('is_active', true);

        // Search filter
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        // Role filter
        if ($this->filterRole !== 'all') {
            $query->where('role', $this->filterRole);
        }

        return $query->orderBy('name')->get();
    }

    /**
     * Get role badge text
     */
    private function getRoleBadge($role)
    {
        return match($role) {
            'guru' => 'Guru',
            'kepala_sekolah' => 'Kepala Sekolah',
            'waka_kurikulum' => 'Waka Kurikulum',
            default => $role,
        };
    }

    /**
     * Get role badge color
     */
    private function getRoleBadgeColor($role)
    {
        return match($role) {
            'guru' => 'bg-blue-100 text-blue-800',
            'kepala_sekolah' => 'bg-purple-100 text-purple-800',
            'waka_kurikulum' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    #[Layout('components.layouts.app')]
    #[Title('Kelola Guru Kandidat - Pemetaan Guru Wali')]
    public function render()
    {
        $teachers = $this->getFilteredTeachers();
        
        // Statistics
        $totalTeachers = User::whereIn('role', ['guru', 'kepala_sekolah', 'waka_kurikulum'])
            ->where('is_active', true)
            ->count();
        
        $selectedCount = count($this->selectedTeachers);

        return view('livewire.homeroom-survey.admin.candidates.manage', [
            'teachers' => $teachers,
            'totalTeachers' => $totalTeachers,
            'selectedCount' => $selectedCount,
        ]);
    }
}
