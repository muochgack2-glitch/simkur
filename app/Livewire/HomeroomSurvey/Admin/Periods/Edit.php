<?php

namespace App\Livewire\HomeroomSurvey\Admin\Periods;

use App\Livewire\BaseComponent;
use App\Models\HomeroomSurveyPeriod;
use App\Models\AcademicYear;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Edit extends BaseComponent
{
    public HomeroomSurveyPeriod $period;
    
    public $name = '';
    public $academic_year_id = '';
    public $start_date = '';
    public $end_date = '';
    public $max_choices_per_question = 3;
    public $access_pin = '';
    public $is_active = false;
    public $description = '';

    public function mount($id)
    {
        $this->period = HomeroomSurveyPeriod::findOrFail($id);
        
        $this->name = $this->period->name;
        $this->academic_year_id = $this->period->academic_year_id;
        $this->start_date = $this->period->start_date->format('Y-m-d');
        $this->end_date = $this->period->end_date->format('Y-m-d');
        $this->max_choices_per_question = $this->period->max_choices_per_question ?? 3;
        $this->access_pin = $this->period->access_pin ?? '';
        $this->is_active = $this->period->is_active;
        $this->description = $this->period->description;
    }

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'max_choices_per_question' => 'required|integer|min:3|max:10',
            'access_pin' => 'nullable|string|max:20',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ];

        // If period already has responses, don't allow changing academic year
        if ($this->period->getResponseCount() > 0) {
            $rules['academic_year_id'] = 'required|in:' . $this->period->academic_year_id;
        } else {
            $rules['academic_year_id'] = 'required|exists:academic_years,id';
        }

        return $rules;
    }

    protected $messages = [
        'name.required' => 'Nama periode wajib diisi.',
        'academic_year_id.required' => 'Tahun ajaran wajib dipilih.',
        'academic_year_id.in' => 'Tahun ajaran tidak dapat diubah karena sudah ada siswa yang mengisi angket.',
        'start_date.required' => 'Tanggal mulai wajib diisi.',
        'end_date.required' => 'Tanggal selesai wajib diisi.',
        'end_date.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        'max_choices_per_question.required' => 'Jumlah pilihan guru wajib diisi.',
        'max_choices_per_question.min' => 'Minimal 3 pilihan guru per pertanyaan.',
        'max_choices_per_question.max' => 'Maksimal 10 pilihan guru per pertanyaan.',
    ];

    public function save()
    {
        $this->validate();

        $wasActive = $this->period->is_active;

        $this->period->update([
            'name' => $this->name,
            'academic_year_id' => $this->academic_year_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'max_choices_per_question' => $this->max_choices_per_question,
            'access_pin' => filled($this->access_pin) ? trim($this->access_pin) : null,
            'is_active' => $this->is_active,
            'description' => $this->description,
        ]);

        // Handle activation change
        if ($this->is_active && !$wasActive) {
            $this->period->activate();
        } elseif (!$this->is_active && $wasActive) {
            $this->period->deactivate();
        }

        session()->flash('success', "Periode '{$this->name}' berhasil diperbarui.");
        return $this->redirect(route('homeroom-survey.admin.periods.index'), navigate: true);
    }

    #[Layout('components.layouts.app')]
    #[Title('Edit Periode Angket - Pemetaan Guru Wali')]
    public function render()
    {
        $academicYears = AcademicYear::orderBy('start_date', 'desc')->get();
        $hasResponses = $this->period->getResponseCount() > 0;

        return view('livewire.homeroom-survey.admin.periods.edit', [
            'academicYears' => $academicYears,
            'hasResponses' => $hasResponses,
        ]);
    }
}
