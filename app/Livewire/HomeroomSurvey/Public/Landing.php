<?php

namespace App\Livewire\HomeroomSurvey\Public;

use App\Models\HomeroomSurveyPeriod;
use App\Models\HomeroomSurveyResponse;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Session;

class Landing extends Component
{
    public $name_part = '';
    public $birth_date = '';
    
    protected $rules = [
        'name_part' => 'required|string|min:2',
        'birth_date' => 'required|date',
    ];
    
    protected $messages = [
        'name_part.required' => 'Nama wajib diisi',
        'name_part.min' => 'Nama minimal 2 karakter',
        'birth_date.required' => 'Tanggal lahir wajib diisi',
        'birth_date.date' => 'Format tanggal tidak valid',
    ];

    public function submit()
    {
        $this->validate();

        // 1. Cek apakah ada periode aktif
        $activePeriod = HomeroomSurveyPeriod::with('academicYear')
            ->where('is_active', true)
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->first();

        if (!$activePeriod) {
            session()->flash('error', 'Tidak ada periode survey yang sedang aktif saat ini.');
            return;
        }

        // 2. Cari siswa berdasarkan partial name + birth_date
        $matches = User::where('role', 'siswa')
            ->where('is_active', true)
            ->where('is_alumni', false)
            ->whereNotNull('birth_date')
            ->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower(trim($this->name_part)) . '%'])
            ->whereDate('birth_date', $this->birth_date)
            ->get();

        if ($matches->isEmpty()) {
            session()->flash('error', 'Data tidak ditemukan. Pastikan nama dan tanggal lahir Anda benar.');
            return;
        }

        if ($matches->count() > 1) {
            session()->flash('error', 'Ditemukan lebih dari 1 siswa dengan nama tersebut. Silakan gunakan kata yang lebih spesifik dari nama lengkap Anda.');
            return;
        }

        $student = $matches->first();

        // 3. Cek apakah siswa sudah pernah mengisi di periode ini
        $existingResponse = HomeroomSurveyResponse::where('period_id', $activePeriod->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($existingResponse) {
            session()->flash('error', 'Anda sudah pernah mengisi survey untuk periode ini.');
            return;
        }

        // 4. Simpan ke session dan redirect ke form survey
        Session::put('homeroom_survey_student_id', $student->id);
        Session::put('homeroom_survey_period_id', $activePeriod->id);
        Session::put('homeroom_survey_student_name', $student->name);
        
        return redirect()->route('public.homeroom-survey.form');
    }

    public function render()
    {
        // Cek apakah ada periode aktif untuk ditampilkan di UI
        $activePeriod = HomeroomSurveyPeriod::with('academicYear')
            ->where('is_active', true)
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->first();

        return view('livewire.homeroom-survey.public.landing', [
            'activePeriod' => $activePeriod,
        ])->layout('layouts.public');
    }
}
