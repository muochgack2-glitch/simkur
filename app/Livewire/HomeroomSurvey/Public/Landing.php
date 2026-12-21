<?php

namespace App\Livewire\HomeroomSurvey\Public;

use App\Models\HomeroomSurveyPeriod;
use App\Models\HomeroomSurveyResponse;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Landing extends Component
{
    public $class_id = '';
    public $student_id = '';
    public $access_pin = '';

    public function updatedClassId()
    {
        $this->student_id = '';
    }

    protected function getActivePeriod(): ?HomeroomSurveyPeriod
    {
        return HomeroomSurveyPeriod::with('academicYear')
            ->where('is_active', true)
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->first();
    }

    public function submit()
    {
        // 1. Cek apakah ada periode aktif
        $activePeriod = $this->getActivePeriod();

        if (!$activePeriod) {
            session()->flash('error', 'Tidak ada periode survey yang sedang aktif saat ini.');
            return;
        }

        // 2. Validasi input kelas, siswa, dan PIN (jika diset pada periode)
        $rules = [
            'class_id' => 'required|exists:classes,id',
            'student_id' => 'required|exists:users,id',
        ];
        $messages = [
            'class_id.required' => 'Kelas wajib dipilih.',
            'student_id.required' => 'Nama siswa wajib dipilih.',
        ];

        if (filled($activePeriod->access_pin)) {
            $rules['access_pin'] = 'required|string';
            $messages['access_pin.required'] = 'PIN akses wajib diisi.';
        }

        $this->validate($rules, $messages);

        // 3. Cek PIN jika periode menggunakan PIN
        if (filled($activePeriod->access_pin)) {
            $expected = strtoupper(trim($activePeriod->access_pin));
            $given = strtoupper(trim($this->access_pin));

            if (!hash_equals($expected, $given)) {
                session()->flash('error', 'PIN akses tidak sesuai. Silakan periksa kembali atau tanyakan ke guru.');
                return;
            }
        }

        // 4. Pastikan siswa aktif, bukan alumni, dan berada di kelas yang dipilih
        $student = User::where('id', $this->student_id)
            ->where('class_id', $this->class_id)
            ->where('role', 'siswa')
            ->where('is_active', true)
            ->where('is_alumni', false)
            ->first();

        if (!$student) {
            session()->flash('error', 'Data siswa tidak valid untuk kelas yang dipilih.');
            return;
        }

        // 5. Cek apakah siswa sudah pernah mengisi di periode ini
        $existingResponse = HomeroomSurveyResponse::where('period_id', $activePeriod->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($existingResponse) {
            session()->flash('error', 'Siswa tersebut sudah pernah mengisi survey untuk periode ini.');
            return;
        }

        // 6. Simpan ke session dan redirect ke form survey
        Session::put('homeroom_survey_student_id', $student->id);
        Session::put('homeroom_survey_period_id', $activePeriod->id);
        Session::put('homeroom_survey_student_name', $student->name);

        return redirect()->route('public.homeroom-survey.form');
    }

    public function render()
    {
        $activePeriod = $this->getActivePeriod();

        $classes = collect();
        $students = collect();
        $submittedIds = [];

        if ($activePeriod) {
            $classes = SchoolClass::where('is_active', true)
                ->whereHas('students', function ($q) {
                    $q->where('is_active', true)->where('is_alumni', false);
                })
                ->orderBy('name')
                ->get(['id', 'name']);

            if ($this->class_id) {
                $students = User::where('role', 'siswa')
                    ->where('is_active', true)
                    ->where('is_alumni', false)
                    ->where('class_id', $this->class_id)
                    ->orderBy('name')
                    ->get(['id', 'name', 'nis']);

                $submittedIds = HomeroomSurveyResponse::where('period_id', $activePeriod->id)
                    ->whereIn('student_id', $students->pluck('id'))
                    ->pluck('student_id')
                    ->all();
            }
        }

        return view('livewire.homeroom-survey.public.landing', [
            'activePeriod' => $activePeriod,
            'classes' => $classes,
            'students' => $students,
            'submittedIds' => $submittedIds,
        ])->layout('layouts.public');
    }
}
