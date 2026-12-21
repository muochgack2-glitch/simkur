<?php

namespace App\Livewire\HomeroomSurvey\Public;

use App\Models\HomeroomSurveyPeriod;
use App\Models\HomeroomSurveyQuestionConfig;
use App\Models\HomeroomSurveyCandidate;
use App\Models\HomeroomSurveyResponse;
use App\Models\HomeroomSurveyAnswer;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class Form extends Component
{
    public $period;
    public $student;
    public $questions;
    public $candidates;
    
    // Answers array: answers[question_number][choice_rank] = teacher_id
    // Example: answers[1][1] = 5 (Q1, Rank 1 = Teacher ID 5)
    public $answers = [];
    
    public function mount()
    {
        // Check session validation from landing page
        $studentId = Session::get('homeroom_survey_student_id');
        $periodId = Session::get('homeroom_survey_period_id');
        
        if (!$studentId || !$periodId) {
            session()->flash('error', 'Session tidak valid. Silakan isi identitas terlebih dahulu.');
            return redirect()->route('public.homeroom-survey.landing');
        }
        
        // Load period
        $this->period = HomeroomSurveyPeriod::with('academicYear')->find($periodId);
        
        if (!$this->period || !$this->period->isOpen()) {
            session()->flash('error', 'Periode survey sudah tidak aktif.');
            Session::forget(['homeroom_survey_student_id', 'homeroom_survey_period_id', 'homeroom_survey_student_name']);
            return redirect()->route('public.homeroom-survey.landing');
        }
        
        // Load student
        $this->student = User::find($studentId);
        
        if (!$this->student) {
            session()->flash('error', 'Data siswa tidak ditemukan.');
            Session::forget(['homeroom_survey_student_id', 'homeroom_survey_period_id', 'homeroom_survey_student_name']);
            return redirect()->route('public.homeroom-survey.landing');
        }
        
        // Check if already submitted
        $existingResponse = HomeroomSurveyResponse::where('period_id', $this->period->id)
            ->where('student_id', $this->student->id)
            ->exists();
        
        if ($existingResponse) {
            session()->flash('error', 'Anda sudah pernah mengisi survey untuk periode ini.');
            Session::forget(['homeroom_survey_student_id', 'homeroom_survey_period_id', 'homeroom_survey_student_name']);
            return redirect()->route('public.homeroom-survey.landing');
        }
        
        // Load questions (global config)
        $this->questions = HomeroomSurveyQuestionConfig::orderBy('setting_key')->get();
        
        // Load teacher candidates for this period
        $this->candidates = HomeroomSurveyCandidate::where('period_id', $this->period->id)
            ->where('is_active', true)
            ->with('teacher')
            ->get()
            ->pluck('teacher')
            ->sortBy('name');
        
        if ($this->candidates->isEmpty()) {
            session()->flash('error', 'Belum ada guru kandidat untuk periode ini. Hubungi admin.');
            return redirect()->route('public.homeroom-survey.landing');
        }
        
        // Initialize answers array (3 questions × N choices)
        for ($q = 1; $q <= 3; $q++) {
            for ($r = 1; $r <= $this->period->max_choices_per_question; $r++) {
                $this->answers[$q][$r] = null;
            }
        }
    }
    
    /**
     * Submit survey
     */
    public function submit()
    {
        // Validate all answers filled
        $maxChoices = $this->period->max_choices_per_question;
        
        for ($q = 1; $q <= 3; $q++) {
            for ($r = 1; $r <= $maxChoices; $r++) {
                if (empty($this->answers[$q][$r])) {
                    session()->flash('error', "Pertanyaan {$q}, Pilihan {$r} belum diisi. Mohon lengkapi semua pilihan.");
                    return;
                }
            }
        }
        
        // Validate no duplicate teachers within each question
        for ($q = 1; $q <= 3; $q++) {
            $selectedTeachers = [];
            for ($r = 1; $r <= $maxChoices; $r++) {
                $teacherId = $this->answers[$q][$r];
                
                if (in_array($teacherId, $selectedTeachers)) {
                    session()->flash('error', "Pertanyaan {$q}: Anda tidak boleh memilih guru yang sama lebih dari sekali. Pilih guru yang berbeda.");
                    return;
                }
                
                $selectedTeachers[] = $teacherId;
            }
        }
        
        // Save to database with transaction
        try {
            DB::beginTransaction();
            
            // Create response record
            $response = HomeroomSurveyResponse::create([
                'period_id' => $this->period->id,
                'student_id' => $this->student->id,
                'submitted_at' => now(),
                'ip_address' => request()->ip(),
            ]);
            
            // Create answer records (3 questions × N choices = total 3N records)
            for ($q = 1; $q <= 3; $q++) {
                for ($r = 1; $r <= $maxChoices; $r++) {
                    $teacherId = $this->answers[$q][$r];
                    
                    // Calculate weight dynamically: (maxChoices - rank + 1)
                    $weight = $maxChoices - $r + 1;
                    
                    HomeroomSurveyAnswer::create([
                        'response_id' => $response->id,
                        'question_number' => $q,
                        'teacher_id' => $teacherId,
                        'choice_rank' => $r,
                        'weight' => $weight,
                    ]);
                }
            }
            
            DB::commit();
            
            // Clear session
            Session::forget(['homeroom_survey_student_id', 'homeroom_survey_period_id', 'homeroom_survey_student_name']);
            
            // Redirect to success page with flash message
            session()->flash('success', 'Terima kasih! Angket Anda telah berhasil disimpan.');
            return redirect()->route('public.homeroom-survey.landing');
            
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi. Error: ' . $e->getMessage());
        }
    }
    
    public function render()
    {
        return view('livewire.homeroom-survey.public.form')->layout('layouts.public');
    }
}
