<?php

namespace App\Livewire\HomeroomSurvey\Admin\Questions;

use App\Livewire\BaseComponent;
use App\Models\HomeroomSurveyQuestionConfig;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

class Settings extends BaseComponent
{
    public array $questions = [
        1 => ['title' => '', 'description' => ''],
        2 => ['title' => '', 'description' => ''],
        3 => ['title' => '', 'description' => ''],
    ];

    public function mount()
    {
        $this->loadQuestions();
    }

    private function loadQuestions(): void
    {
        $configs = HomeroomSurveyQuestionConfig::getAllQuestions();

        foreach ([1, 2, 3] as $num) {
            $config = $configs[$num] ?? null;
            $this->questions[$num] = [
                'title' => $config?->question_title ?? '',
                'description' => $config?->question_description ?? '',
            ];
        }
    }

    protected function rules(): array
    {
        return [
            'questions.1.title' => 'required|string|max:255',
            'questions.1.description' => 'required|string',
            'questions.2.title' => 'required|string|max:255',
            'questions.2.description' => 'required|string',
            'questions.3.title' => 'required|string|max:255',
            'questions.3.description' => 'required|string',
        ];
    }

    protected $messages = [
        'questions.*.title.required' => 'Judul pertanyaan wajib diisi.',
        'questions.*.title.max' => 'Judul pertanyaan maksimal 255 karakter.',
        'questions.*.description.required' => 'Deskripsi pertanyaan wajib diisi.',
    ];

    public function save()
    {
        $this->validate();

        foreach ([1, 2, 3] as $num) {
            HomeroomSurveyQuestionConfig::updateOrCreate(
                ['setting_key' => 'question_' . $num],
                [
                    'question_title' => trim($this->questions[$num]['title']),
                    'question_description' => trim($this->questions[$num]['description']),
                ]
            );
        }

        session()->flash('success', 'Pengaturan 3 pertanyaan angket berhasil disimpan dan berlaku untuk semua periode.');
    }

    public function resetToDefault()
    {
        HomeroomSurveyQuestionConfig::resetToDefault();
        $this->loadQuestions();

        session()->flash('success', 'Pertanyaan angket berhasil dikembalikan ke pengaturan default.');
    }

    #[Layout('components.layouts.app')]
    #[Title('Pengaturan Pertanyaan - Pemetaan Guru Wali')]
    public function render()
    {
        return view('livewire.homeroom-survey.admin.questions.settings');
    }
}
