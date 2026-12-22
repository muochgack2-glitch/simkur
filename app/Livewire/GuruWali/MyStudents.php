<?php

namespace App\Livewire\GuruWali;

use App\Livewire\BaseComponent;
use App\Models\GwConsultation;
use App\Models\GwJournal;
use App\Models\GwStudentProfile;
use App\Models\HomeroomSurveyAssignment;
use App\Models\HomeroomSurveyPeriod;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;

class MyStudents extends BaseComponent
{
    use WithFileUploads;

    public $periodId;
    public $period;

    // Profile modal state
    public $showProfileModal = false;
    public $editingStudentId = null;
    public $editingStudentName = '';
    public $kondisi_awal = '';
    public $minat_bakat = '';
    public $harapan = '';
    public $catatan_penting = '';
    public $profile_attachment;
    public $existing_profile_attachment = null;

    public function mount()
    {
        $this->period = HomeroomSurveyPeriod::with('academicYear')
            ->orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->first();

        $this->periodId = $this->period?->id;
    }

    public function updatedPeriodId($value)
    {
        $this->period = $value
            ? HomeroomSurveyPeriod::with('academicYear')->find($value)
            : null;
        $this->closeProfileModal();
    }

    public function openProfileModal($studentId)
    {
        if (!$this->periodId) {
            return;
        }

        $assignment = HomeroomSurveyAssignment::where('period_id', $this->periodId)
            ->where('teacher_id', auth()->id())
            ->where('student_id', $studentId)
            ->with('student')
            ->firstOrFail();

        $profile = GwStudentProfile::where('period_id', $this->periodId)
            ->where('student_id', $studentId)
            ->first();

        $this->editingStudentId = $studentId;
        $this->editingStudentName = $assignment->student?->name ?? 'Siswa';
        $this->kondisi_awal = $profile?->kondisi_awal ?? '';
        $this->minat_bakat = $profile?->minat_bakat ?? '';
        $this->harapan = $profile?->harapan ?? '';
        $this->catatan_penting = $profile?->catatan_penting ?? '';
        $this->profile_attachment = null;
        $this->existing_profile_attachment = $profile?->attachment_path;
        $this->showProfileModal = true;
    }

    public function closeProfileModal()
    {
        $this->showProfileModal = false;
        $this->editingStudentId = null;
        $this->editingStudentName = '';
        $this->kondisi_awal = '';
        $this->minat_bakat = '';
        $this->harapan = '';
        $this->catatan_penting = '';
        $this->profile_attachment = null;
        $this->existing_profile_attachment = null;
        $this->resetValidation();
    }

    public function removeExistingProfileAttachment()
    {
        if (!$this->periodId || !$this->editingStudentId) {
            return;
        }

        $profile = GwStudentProfile::where('period_id', $this->periodId)
            ->where('teacher_id', auth()->id())
            ->where('student_id', $this->editingStudentId)
            ->first();

        if ($profile && $profile->attachment_path) {
            if (Storage::disk('public')->exists($profile->attachment_path)) {
                Storage::disk('public')->delete($profile->attachment_path);
            }
            $profile->update(['attachment_path' => null]);
        }

        $this->existing_profile_attachment = null;
    }

    public function saveProfile()
    {
        if (!$this->periodId || !$this->editingStudentId) {
            return;
        }

        // Verify ownership
        HomeroomSurveyAssignment::where('period_id', $this->periodId)
            ->where('teacher_id', auth()->id())
            ->where('student_id', $this->editingStudentId)
            ->firstOrFail();

        $this->validate([
            'kondisi_awal' => 'nullable|string|max:3000',
            'minat_bakat' => 'nullable|string|max:2000',
            'harapan' => 'nullable|string|max:2000',
            'catatan_penting' => 'nullable|string|max:2000',
            'profile_attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'profile_attachment.mimes' => 'File scan harus berformat JPG, PNG, atau PDF.',
            'profile_attachment.max' => 'Ukuran file scan maksimal 5 MB.',
        ]);

        $attachmentPath = $this->existing_profile_attachment;
        if ($this->profile_attachment) {
            if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
                Storage::disk('public')->delete($attachmentPath);
            }
            $attachmentPath = $this->profile_attachment->store('guru-wali/profiles', 'public');
        }

        GwStudentProfile::updateOrCreate(
            [
                'period_id' => $this->periodId,
                'student_id' => $this->editingStudentId,
            ],
            [
                'teacher_id' => auth()->id(),
                'kondisi_awal' => trim($this->kondisi_awal) ?: null,
                'minat_bakat' => trim($this->minat_bakat) ?: null,
                'harapan' => trim($this->harapan) ?: null,
                'catatan_penting' => trim($this->catatan_penting) ?: null,
                'attachment_path' => $attachmentPath,
            ]
        );

        $name = $this->editingStudentName;
        $this->closeProfileModal();
        session()->flash('success', "Profil awal {$name} berhasil disimpan.");
    }

    #[Layout('components.layouts.app')]
    #[Title('Binaan Saya - Guru Wali')]
    public function render()
    {
        $periods = HomeroomSurveyPeriod::with('academicYear')
            ->orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get();

        $assignments = collect();
        $profiles = collect();
        $stats = [
            'total_students' => 0,
            'profiles_done' => 0,
            'journals_count' => 0,
            'active_cases' => 0,
        ];

        if ($this->periodId) {
            $assignments = HomeroomSurveyAssignment::where('period_id', $this->periodId)
                ->where('teacher_id', auth()->id())
                ->with(['student', 'student.schoolClass'])
                ->get()
                ->sortBy(fn ($a) => $a->student?->name ?? '')
                ->values();

            $profiles = GwStudentProfile::where('period_id', $this->periodId)
                ->where('teacher_id', auth()->id())
                ->get()
                ->keyBy('student_id');

            $stats = [
                'total_students' => $assignments->count(),
                'profiles_done' => $profiles->count(),
                'journals_count' => GwJournal::where('period_id', $this->periodId)
                    ->where('teacher_id', auth()->id())
                    ->count(),
                'active_cases' => GwConsultation::where('period_id', $this->periodId)
                    ->where('teacher_id', auth()->id())
                    ->where('status', '!=', 'selesai')
                    ->count(),
            ];
        }

        return view('livewire.guru-wali.my-students', [
            'periods' => $periods,
            'assignments' => $assignments,
            'profiles' => $profiles,
            'stats' => $stats,
        ]);
    }
}
