<?php

namespace App\Livewire\HomeroomSurvey\Admin\Periods;

use App\Livewire\BaseComponent;
use App\Models\HomeroomSurveyPeriod;
use App\Models\AcademicYear;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Create extends BaseComponent
{
    public $name = '';
    public $academic_year_id = '';
    public $start_date = '';
    public $end_date = '';
    public $max_choices_per_question = 3;
    public $access_pin = '';
    public $is_active = false;
    public $description = '';

    public function mount()
    {
        // Set default to active academic year
        $activeYear = AcademicYear::where('is_active', true)->first();
        if ($activeYear) {
            $this->academic_year_id = $activeYear->id;
            $this->name = "Pemetaan Guru Wali {$activeYear->name}";
        }

        // Set default dates (start: today, end: 7 days from now)
        $this->start_date = now()->format('Y-m-d');
        $this->end_date = now()->addDays(7)->format('Y-m-d');

        // Default description
        $this->description = "Silakan isi angket pemetaan guru wali dengan jujur berdasarkan kenyamanan dan kepercayaan Anda. Pilihan Anda akan membantu sekolah dalam menentukan guru wali yang tepat untuk mendampingi Anda.";
    }

    protected $rules = [
        'name' => 'required|string|max:255',
        'academic_year_id' => 'required|exists:academic_years,id',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'max_choices_per_question' => 'required|integer|min:3|max:10',
        'access_pin' => 'nullable|string|max:20',
        'is_active' => 'boolean',
        'description' => 'nullable|string',
    ];

    protected $messages = [
        'name.required' => 'Nama periode wajib diisi.',
        'academic_year_id.required' => 'Tahun ajaran wajib dipilih.',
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

        $period = HomeroomSurveyPeriod::create([
            'name' => $this->name,
            'academic_year_id' => $this->academic_year_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'max_choices_per_question' => $this->max_choices_per_question,
            'access_pin' => filled($this->access_pin) ? trim($this->access_pin) : null,
            'is_active' => $this->is_active,
            'description' => $this->description,
            'created_by' => auth()->id(),
        ]);

        // If set as active, activate it (and deactivate others)
        if ($this->is_active) {
            $period->activate();
        }

        session()->flash('success', "Periode '{$this->name}' berhasil dibuat.");
        return $this->redirect(route('homeroom-survey.admin.periods.index'), navigate: true);
    }

    #[Layout('components.layouts.app')]
    #[Title('Buat Periode Angket Baru - Pemetaan Guru Wali')]
    public function render()
    {
        $academicYears = AcademicYear::orderBy('start_date', 'desc')->get();

        return view('livewire.homeroom-survey.admin.periods.create', [
            'academicYears' => $academicYears,
        ]);
    }
}
