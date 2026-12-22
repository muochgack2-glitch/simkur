<?php

namespace App\Livewire\GuruWali;

use App\Livewire\BaseComponent;
use App\Models\GwConsultation;
use App\Models\GwDevelopmentRecord;
use App\Models\HomeroomSurveyAssignment;
use App\Models\HomeroomSurveyPeriod;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;

class Progress extends BaseComponent
{
    use WithFileUploads;

    public $periodId;
    public $activeTab = 'development'; // development | consultations

    // Development Record Modal
    public $showDevModal = false;
    public $editingDevId = null;
    public $dev_student_id = '';
    public $dev_record_date = '';
    public $aspek_akademik = 3;
    public $catatan_akademik = '';
    public $aspek_kedisiplinan = 3;
    public $catatan_kedisiplinan = '';
    public $aspek_sosial = 3;
    public $catatan_sosial = '';
    public $aspek_pribadi = 3;
    public $catatan_pribadi = '';
    public $aspek_pengembangan = 3;
    public $catatan_pengembangan = '';
    public $overall_note = '';
    public $dev_attachment;
    public $existing_dev_attachment = null;

    // Consultation Modal
    public $showConsultModal = false;
    public $editingConsultId = null;
    public $consult_student_id = '';
    public $consultation_date = '';
    public $category = 'pribadi';
    public $issue_summary = '';
    public $action_taken = '';
    public $coordination_with = '';
    public $status = 'dipantau';
    public $consult_attachment;
    public $existing_consult_attachment = null;

    public function mount()
    {
        $period = HomeroomSurveyPeriod::orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->first();

        $this->periodId = $period?->id;
        $this->dev_record_date = now()->format('Y-m-d');
        $this->consultation_date = now()->format('Y-m-d');
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    protected function getMyStudents()
    {
        if (!$this->periodId) {
            return collect();
        }

        return HomeroomSurveyAssignment::where('period_id', $this->periodId)
            ->where('teacher_id', auth()->id())
            ->with(['student', 'student.schoolClass'])
            ->get()
            ->sortBy(fn ($a) => $a->student?->name ?? '')
            ->values();
    }

    // --- Development Records ---
    public function openDevCreate()
    {
        $this->resetValidation();
        $this->editingDevId = null;
        $this->dev_student_id = '';
        $this->dev_record_date = now()->format('Y-m-d');
        $this->aspek_akademik = 3;
        $this->catatan_akademik = '';
        $this->aspek_kedisiplinan = 3;
        $this->catatan_kedisiplinan = '';
        $this->aspek_sosial = 3;
        $this->catatan_sosial = '';
        $this->aspek_pribadi = 3;
        $this->catatan_pribadi = '';
        $this->aspek_pengembangan = 3;
        $this->catatan_pengembangan = '';
        $this->overall_note = '';
        $this->dev_attachment = null;
        $this->existing_dev_attachment = null;
        $this->showDevModal = true;
    }

    public function openDevEdit($id)
    {
        $this->resetValidation();
        $rec = GwDevelopmentRecord::where('teacher_id', auth()->id())->findOrFail($id);
        $this->editingDevId = $rec->id;
        $this->dev_student_id = $rec->student_id;
        $this->dev_record_date = $rec->record_date->format('Y-m-d');
        $this->aspek_akademik = $rec->aspek_akademik;
        $this->catatan_akademik = $rec->catatan_akademik ?? '';
        $this->aspek_kedisiplinan = $rec->aspek_kedisiplinan;
        $this->catatan_kedisiplinan = $rec->catatan_kedisiplinan ?? '';
        $this->aspek_sosial = $rec->aspek_sosial;
        $this->catatan_sosial = $rec->catatan_sosial ?? '';
        $this->aspek_pribadi = $rec->aspek_pribadi;
        $this->catatan_pribadi = $rec->catatan_pribadi ?? '';
        $this->aspek_pengembangan = $rec->aspek_pengembangan;
        $this->catatan_pengembangan = $rec->catatan_pengembangan ?? '';
        $this->overall_note = $rec->overall_note ?? '';
        $this->dev_attachment = null;
        $this->existing_dev_attachment = $rec->attachment_path;
        $this->showDevModal = true;
    }

    public function removeExistingDevAttachment()
    {
        if (!$this->editingDevId) {
            return;
        }
        $rec = GwDevelopmentRecord::where('teacher_id', auth()->id())->findOrFail($this->editingDevId);
        if ($rec->attachment_path && Storage::disk('public')->exists($rec->attachment_path)) {
            Storage::disk('public')->delete($rec->attachment_path);
        }
        $rec->update(['attachment_path' => null]);
        $this->existing_dev_attachment = null;
    }

    public function saveDev()
    {
        $this->validate([
            'dev_student_id' => 'required|integer',
            'dev_record_date' => 'required|date',
            'aspek_akademik' => 'required|integer|min:1|max:4',
            'aspek_kedisiplinan' => 'required|integer|min:1|max:4',
            'aspek_sosial' => 'required|integer|min:1|max:4',
            'aspek_pribadi' => 'required|integer|min:1|max:4',
            'aspek_pengembangan' => 'required|integer|min:1|max:4',
            'dev_attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'dev_student_id.required' => 'Pilih peserta didik binaan terlebih dahulu.',
            'dev_attachment.mimes' => 'File scan harus berformat JPG, PNG, atau PDF.',
            'dev_attachment.max' => 'Ukuran file scan maksimal 5 MB.',
        ]);

        // Ownership check
        HomeroomSurveyAssignment::where('period_id', $this->periodId)
            ->where('teacher_id', auth()->id())
            ->where('student_id', $this->dev_student_id)
            ->firstOrFail();

        $attachmentPath = $this->existing_dev_attachment;
        if ($this->dev_attachment) {
            if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
                Storage::disk('public')->delete($attachmentPath);
            }
            $attachmentPath = $this->dev_attachment->store('guru-wali/development', 'public');
        }

        $payload = [
            'period_id' => $this->periodId,
            'student_id' => $this->dev_student_id,
            'teacher_id' => auth()->id(),
            'record_date' => $this->dev_record_date,
            'month_period' => substr($this->dev_record_date, 0, 7),
            'aspek_akademik' => (int) $this->aspek_akademik,
            'catatan_akademik' => trim($this->catatan_akademik) ?: null,
            'aspek_kedisiplinan' => (int) $this->aspek_kedisiplinan,
            'catatan_kedisiplinan' => trim($this->catatan_kedisiplinan) ?: null,
            'aspek_sosial' => (int) $this->aspek_sosial,
            'catatan_sosial' => trim($this->catatan_sosial) ?: null,
            'aspek_pribadi' => (int) $this->aspek_pribadi,
            'catatan_pribadi' => trim($this->catatan_pribadi) ?: null,
            'aspek_pengembangan' => (int) $this->aspek_pengembangan,
            'catatan_pengembangan' => trim($this->catatan_pengembangan) ?: null,
            'overall_note' => trim($this->overall_note) ?: null,
            'attachment_path' => $attachmentPath,
        ];

        if ($this->editingDevId) {
            GwDevelopmentRecord::where('teacher_id', auth()->id())->findOrFail($this->editingDevId)->update($payload);
        } else {
            GwDevelopmentRecord::create($payload);
        }

        $this->showDevModal = false;
        $this->dev_attachment = null;
        session()->flash('success', 'Pemantauan perkembangan siswa berhasil disimpan.');
    }

    public function deleteDev($id)
    {
        $rec = GwDevelopmentRecord::where('teacher_id', auth()->id())->findOrFail($id);
        if ($rec->attachment_path && Storage::disk('public')->exists($rec->attachment_path)) {
            Storage::disk('public')->delete($rec->attachment_path);
        }
        $rec->delete();
        session()->flash('success', 'Catatan perkembangan berhasil dihapus.');
    }

    // --- Consultations ---
    public function openConsultCreate()
    {
        $this->resetValidation();
        $this->editingConsultId = null;
        $this->consult_student_id = '';
        $this->consultation_date = now()->format('Y-m-d');
        $this->category = 'pribadi';
        $this->issue_summary = '';
        $this->action_taken = '';
        $this->coordination_with = '';
        $this->status = 'dipantau';
        $this->consult_attachment = null;
        $this->existing_consult_attachment = null;
        $this->showConsultModal = true;
    }

    public function openConsultEdit($id)
    {
        $this->resetValidation();
        $c = GwConsultation::where('teacher_id', auth()->id())->findOrFail($id);
        $this->editingConsultId = $c->id;
        $this->consult_student_id = $c->student_id;
        $this->consultation_date = $c->consultation_date->format('Y-m-d');
        $this->category = $c->category;
        $this->issue_summary = $c->issue_summary;
        $this->action_taken = $c->action_taken ?? '';
        $this->coordination_with = $c->coordination_with ?? '';
        $this->status = $c->status;
        $this->consult_attachment = null;
        $this->existing_consult_attachment = $c->attachment_path;
        $this->showConsultModal = true;
    }

    public function removeExistingConsultAttachment()
    {
        if (!$this->editingConsultId) {
            return;
        }
        $c = GwConsultation::where('teacher_id', auth()->id())->findOrFail($this->editingConsultId);
        if ($c->attachment_path && Storage::disk('public')->exists($c->attachment_path)) {
            Storage::disk('public')->delete($c->attachment_path);
        }
        $c->update(['attachment_path' => null]);
        $this->existing_consult_attachment = null;
    }

    public function saveConsult()
    {
        $hasAttachment = (bool) $this->consult_attachment || (bool) $this->existing_consult_attachment;

        $this->validate([
            'consult_student_id' => 'required|integer',
            'consultation_date' => 'required|date',
            'category' => 'required|in:akademik,kedisiplinan,sosial,pribadi,pengembangan_diri,lainnya',
            'issue_summary' => $hasAttachment ? 'nullable|string|max:4000' : 'required|string|max:4000',
            'action_taken' => 'nullable|string|max:4000',
            'coordination_with' => 'nullable|string|max:100',
            'status' => 'required|in:dipantau,rujukan_bk,koordinasi_ortu,selesai',
            'consult_attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'consult_student_id.required' => 'Pilih peserta didik binaan terlebih dahulu.',
            'issue_summary.required' => 'Ringkasan konsultasi / permasalahan wajib diisi (atau unggah file scan formulir).',
            'consult_attachment.mimes' => 'File scan harus berformat JPG, PNG, atau PDF.',
            'consult_attachment.max' => 'Ukuran file scan maksimal 5 MB.',
        ]);

        // Ownership check
        HomeroomSurveyAssignment::where('period_id', $this->periodId)
            ->where('teacher_id', auth()->id())
            ->where('student_id', $this->consult_student_id)
            ->firstOrFail();

        $attachmentPath = $this->existing_consult_attachment;
        if ($this->consult_attachment) {
            if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
                Storage::disk('public')->delete($attachmentPath);
            }
            $attachmentPath = $this->consult_attachment->store('guru-wali/consultations', 'public');
        }

        $payload = [
            'period_id' => $this->periodId,
            'student_id' => $this->consult_student_id,
            'teacher_id' => auth()->id(),
            'consultation_date' => $this->consultation_date,
            'category' => $this->category,
            'issue_summary' => trim($this->issue_summary) !== '' ? trim($this->issue_summary) : '(Lihat lampiran scan formulir)',
            'action_taken' => trim($this->action_taken) ?: null,
            'coordination_with' => trim($this->coordination_with) ?: null,
            'status' => $this->status,
            'resolved_at' => $this->status === 'selesai' ? now() : null,
            'attachment_path' => $attachmentPath,
        ];

        if ($this->editingConsultId) {
            GwConsultation::where('teacher_id', auth()->id())->findOrFail($this->editingConsultId)->update($payload);
        } else {
            GwConsultation::create($payload);
        }

        $this->showConsultModal = false;
        $this->consult_attachment = null;
        session()->flash('success', 'Catatan konsultasi & tindak lanjut berhasil disimpan.');
    }

    public function deleteConsult($id)
    {
        $c = GwConsultation::where('teacher_id', auth()->id())->findOrFail($id);
        if ($c->attachment_path && Storage::disk('public')->exists($c->attachment_path)) {
            Storage::disk('public')->delete($c->attachment_path);
        }
        $c->delete();
        session()->flash('success', 'Catatan konsultasi berhasil dihapus.');
    }

    #[Layout('components.layouts.app')]
    #[Title('Perkembangan & Tindak Lanjut - Guru Wali')]
    public function render()
    {
        $periods = HomeroomSurveyPeriod::orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get();

        $myStudents = $this->getMyStudents();

        $devRecords = collect();
        $consultations = collect();

        if ($this->periodId) {
            $devRecords = GwDevelopmentRecord::where('period_id', $this->periodId)
                ->where('teacher_id', auth()->id())
                ->with(['student', 'student.schoolClass'])
                ->orderByDesc('record_date')
                ->orderByDesc('id')
                ->get();

            $consultations = GwConsultation::where('period_id', $this->periodId)
                ->where('teacher_id', auth()->id())
                ->with(['student', 'student.schoolClass'])
                ->orderByDesc('consultation_date')
                ->orderByDesc('id')
                ->get();
        }

        return view('livewire.guru-wali.progress', [
            'periods' => $periods,
            'myStudents' => $myStudents,
            'devRecords' => $devRecords,
            'consultations' => $consultations,
        ]);
    }
}
