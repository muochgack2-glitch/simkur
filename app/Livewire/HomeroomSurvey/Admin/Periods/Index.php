<?php

namespace App\Livewire\HomeroomSurvey\Admin\Periods;

use App\Livewire\BaseComponent;
use App\Models\HomeroomSurveyPeriod;
use App\Models\AcademicYear;
use App\Models\User;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Index extends BaseComponent
{
    use WithPagination;

    public $filterAcademicYear = 'all';
    public $search = '';
    public $perPage = 10;

    protected $queryString = ['filterAcademicYear', 'search', 'perPage'];

    public function updatingSearch()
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
     * Toggle periode active/inactive
     * Hanya 1 periode yang bisa aktif
     */
    public function toggleActive($id)
    {
        $period = HomeroomSurveyPeriod::findOrFail($id);

        if ($period->is_active) {
            // Deactivate
            $period->deactivate();
            session()->flash('success', "Periode '{$period->name}' berhasil dinonaktifkan.");
        } else {
            // Activate (and deactivate others)
            $period->activate();
            session()->flash('success', "Periode '{$period->name}' berhasil diaktifkan. Periode lain otomatis dinonaktifkan.");
        }
    }

    /**
     * Get available teachers for selection as homeroom teachers
     * Include: guru, kepala_sekolah, waka_kurikulum
     */
    public static function getAvailableTeachers()
    {
        return User::whereIn('role', ['guru', 'kepala_sekolah', 'waka_kurikulum'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Delete periode
     * Hanya bisa delete jika belum ada responses
     */
    public function delete($id)
    {
        $period = HomeroomSurveyPeriod::findOrFail($id);

        // Check if period has responses
        if (!$period->canBeDeleted()) {
            session()->flash('error', "Periode '{$period->name}' tidak dapat dihapus karena sudah ada {$period->getResponseCount()} siswa yang mengisi angket.");
            return;
        }

        $periodName = $period->name;
        $period->delete();

        session()->flash('success', "Periode '{$periodName}' berhasil dihapus.");
    }

    #[Layout('components.layouts.app')]
    #[Title('Kelola Periode Angket - Pemetaan Guru Wali')]
    public function render()
    {
        $query = HomeroomSurveyPeriod::with(['academicYear', 'creator']);

        // Search
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhereHas('academicYear', function ($aq) {
                      $aq->where('year', 'like', '%' . $this->search . '%');
                  });
            });
        }

        // Filter by academic year
        if ($this->filterAcademicYear !== 'all') {
            $query->where('academic_year_id', $this->filterAcademicYear);
        }

        $periods = $query->orderBy('is_active', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate($this->perPage);

        $academicYears = AcademicYear::orderBy('start_date', 'desc')->get();

        return view('livewire.homeroom-survey.admin.periods.index', [
            'periods' => $periods,
            'academicYears' => $academicYears,
        ]);
    }
}
