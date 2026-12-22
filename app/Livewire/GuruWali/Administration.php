<?php

namespace App\Livewire\GuruWali;

use App\Livewire\BaseComponent;
use App\Models\GwConsultation;
use App\Models\GwDevelopmentRecord;
use App\Models\GwJournal;
use App\Models\GwStudentProfile;
use App\Models\HomeroomSurveyAssignment;
use App\Models\HomeroomSurveyPeriod;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Administration extends BaseComponent
{
    public $periodId;

    public function mount()
    {
        $period = HomeroomSurveyPeriod::orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->first();

        $this->periodId = $period?->id;
    }

    #[Layout('components.layouts.app')]
    #[Title('Administrasi Guru Wali')]
    public function render()
    {
        $periods = HomeroomSurveyPeriod::with('academicYear')
            ->orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get();

        $period = $this->periodId ? $periods->firstWhere('id', (int) $this->periodId) : null;

        $stats = [
            'has_sk' => false,
            'students_count' => 0,
            'profiles_count' => 0,
            'perdana_count' => 0,
            'rutin_count' => 0,
            'dev_count' => 0,
            'consult_count' => 0,
            'total_journals' => 0,
        ];

        $firstPerdana = null;

        if ($period) {
            $teacherId = auth()->id();

            $stats['has_sk'] = filled($period->sk_file_path);
            $stats['students_count'] = HomeroomSurveyAssignment::where('period_id', $period->id)
                ->where('teacher_id', $teacherId)
                ->count();
            $stats['profiles_count'] = GwStudentProfile::where('period_id', $period->id)
                ->where('teacher_id', $teacherId)
                ->count();

            $journals = GwJournal::where('period_id', $period->id)
                ->where('teacher_id', $teacherId)
                ->orderBy('meeting_date')
                ->get();

            $firstPerdana = $journals->firstWhere('meeting_type', 'perdana');
            $stats['perdana_count'] = $journals->where('meeting_type', 'perdana')->count();
            $stats['rutin_count'] = $journals->where('meeting_type', 'rutin')->count();
            $stats['total_journals'] = $journals->count();

            $stats['dev_count'] = GwDevelopmentRecord::where('period_id', $period->id)
                ->where('teacher_id', $teacherId)
                ->count();
            $stats['consult_count'] = GwConsultation::where('period_id', $period->id)
                ->where('teacher_id', $teacherId)
                ->count();
        }

        return view('livewire.guru-wali.administration', [
            'periods' => $periods,
            'period' => $period,
            'stats' => $stats,
            'firstPerdana' => $firstPerdana,
        ]);
    }
}
