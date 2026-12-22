<?php

namespace App\Livewire\GuruWali;

use App\Livewire\BaseComponent;
use App\Models\GwJournal;
use App\Models\GwJournalAttendance;
use App\Models\HomeroomSurveyAssignment;
use App\Models\HomeroomSurveyPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;

class Journals extends BaseComponent
{
    use WithFileUploads;

    public $periodId;
    public $filterMonth = '';
    public $filterType = '';

    // Form modal
    public $showModal = false;
    public $editingJournalId = null;
    public $meeting_type = 'rutin';
    public $meeting_mode = 'kelompok';
    public $meeting_date = '';
    public $topic = '';
    public $summary = '';
    public $follow_up = '';
    public $attachment;
    public $existing_attachment = null;

    // Attendance state: student_id => ['selected' => bool, 'status' => string, 'note' => string]
    public array $attendances = [];

    public function mount()
    {
        $period = HomeroomSurveyPeriod::orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->first();

        $this->periodId = $period?->id;
        $this->meeting_date = now()->format('Y-m-d');
    }

    public function updatedMeetingMode($value)
    {
        if ($value === 'kelompok') {
            foreach ($this->attendances as $sid => $row) {
                $this->attendances[$sid]['selected'] = true;
            }
        }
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

    public function openCreateModal()
    {
        $this->resetValidation();
        $this->editingJournalId = null;
        $this->meeting_type = 'rutin';
        $this->meeting_mode = 'kelompok';
        $this->meeting_date = now()->format('Y-m-d');
        $this->topic = '';
        $this->summary = '';
        $this->follow_up = '';
        $this->attachment = null;
        $this->existing_attachment = null;

        $this->attendances = [];
        foreach ($this->getMyStudents() as $assignment) {
            $this->attendances[$assignment->student_id] = [
                'selected' => true,
                'status' => 'hadir',
                'note' => '',
            ];
        }

        $this->showModal = true;
    }

    public function openEditModal($journalId)
    {
        $this->resetValidation();

        $journal = GwJournal::where('teacher_id', auth()->id())
            ->with('attendances')
            ->findOrFail($journalId);

        $this->editingJournalId = $journal->id;
        $this->periodId = $journal->period_id;
        $this->meeting_type = $journal->meeting_type;
        $this->meeting_mode = $journal->meeting_mode;
        $this->meeting_date = $journal->meeting_date->format('Y-m-d');
        $this->topic = $journal->topic;
        $this->summary = $journal->summary;
        $this->follow_up = $journal->follow_up ?? '';
        $this->attachment = null;
        $this->existing_attachment = $journal->attachment_path;

        $existingByStudent = $journal->attendances->keyBy('student_id');
        $this->attendances = [];
        foreach ($this->getMyStudents() as $assignment) {
            $att = $existingByStudent->get($assignment->student_id);
            $this->attendances[$assignment->student_id] = [
                'selected' => $att !== null,
                'status' => $att?->status ?? 'hadir',
                'note' => $att?->note ?? '',
            ];
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->editingJournalId = null;
        $this->attachment = null;
        $this->resetValidation();
    }

    public function removeExistingAttachment()
    {
        if (!$this->editingJournalId) {
            return;
        }

        $journal = GwJournal::where('teacher_id', auth()->id())->findOrFail($this->editingJournalId);
        if ($journal->attachment_path && Storage::disk('public')->exists($journal->attachment_path)) {
            Storage::disk('public')->delete($journal->attachment_path);
        }
        $journal->update(['attachment_path' => null]);
        $this->existing_attachment = null;
    }

    public function save()
    {
        if (!$this->periodId) {
            session()->flash('error', 'Periode belum dipilih.');
            return;
        }

        $hasAttachment = (bool) $this->attachment || (bool) $this->existing_attachment;

        $this->validate([
            'meeting_type' => 'required|in:perdana,rutin,khusus',
            'meeting_mode' => 'required|in:individu,kelompok',
            'meeting_date' => 'required|date',
            'topic' => 'required|string|max:255',
            'summary' => $hasAttachment ? 'nullable|string|max:5000' : 'required|string|max:5000',
            'follow_up' => 'nullable|string|max:3000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'topic.required' => 'Tema / topik pertemuan wajib diisi.',
            'summary.required' => 'Ringkasan hasil pertemuan wajib diisi (atau unggah file scan formulir).',
            'attachment.mimes' => 'Lampiran harus berformat JPG, PNG, atau PDF.',
            'attachment.max' => 'Ukuran lampiran maksimal 5 MB.',
        ]);

        $selectedIds = collect($this->attendances)
            ->filter(fn ($row) => !empty($row['selected']))
            ->keys()
            ->all();

        if (empty($selectedIds)) {
            $this->addError('attendances', 'Pilih minimal 1 peserta didik binaan untuk pertemuan ini.');
            return;
        }

        $validStudentIds = $this->getMyStudents()->pluck('student_id')->all();
        $selectedIds = array_values(array_intersect($selectedIds, $validStudentIds));

        $monthPeriod = substr($this->meeting_date, 0, 7);

        DB::transaction(function () use ($selectedIds, $monthPeriod) {
            $attachmentPath = $this->existing_attachment;
            if ($this->attachment) {
                if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
                    Storage::disk('public')->delete($attachmentPath);
                }
                $attachmentPath = $this->attachment->store('guru-wali/journals', 'public');
            }

            if ($this->editingJournalId) {
                $journal = GwJournal::where('teacher_id', auth()->id())->findOrFail($this->editingJournalId);
                $journal->update([
                    'meeting_type' => $this->meeting_type,
                    'meeting_mode' => $this->meeting_mode,
                    'meeting_date' => $this->meeting_date,
                    'month_period' => $monthPeriod,
                    'topic' => trim($this->topic),
                    'summary' => trim($this->summary) !== '' ? trim($this->summary) : '(Lihat lampiran scan formulir)',
                    'follow_up' => trim($this->follow_up) ?: null,
                    'attachment_path' => $attachmentPath,
                ]);
                $journal->attendances()->delete();
            } else {
                $journal = GwJournal::create([
                    'period_id' => $this->periodId,
                    'teacher_id' => auth()->id(),
                    'meeting_type' => $this->meeting_type,
                    'meeting_mode' => $this->meeting_mode,
                    'meeting_date' => $this->meeting_date,
                    'month_period' => $monthPeriod,
                    'topic' => trim($this->topic),
                    'summary' => trim($this->summary) !== '' ? trim($this->summary) : '(Lihat lampiran scan formulir)',
                    'follow_up' => trim($this->follow_up) ?: null,
                    'attachment_path' => $attachmentPath,
                ]);
            }

            $rows = [];
            foreach ($selectedIds as $sid) {
                $row = $this->attendances[$sid] ?? [];
                $status = in_array($row['status'] ?? 'hadir', ['hadir', 'izin', 'sakit', 'alpha'], true)
                    ? $row['status']
                    : 'hadir';

                $rows[] = [
                    'journal_id' => $journal->id,
                    'student_id' => $sid,
                    'status' => $status,
                    'note' => trim($row['note'] ?? '') ?: null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            GwJournalAttendance::insert($rows);
        });

        $isEdit = (bool) $this->editingJournalId;
        $this->closeModal();
        session()->flash('success', $isEdit ? 'Jurnal pertemuan berhasil diperbarui.' : 'Jurnal pertemuan berhasil ditambahkan.');
    }

    public function delete($journalId)
    {
        $journal = GwJournal::where('teacher_id', auth()->id())->findOrFail($journalId);
        if ($journal->attachment_path && Storage::disk('public')->exists($journal->attachment_path)) {
            Storage::disk('public')->delete($journal->attachment_path);
        }
        $journal->delete();

        session()->flash('success', 'Jurnal pertemuan berhasil dihapus.');
    }

    #[Layout('components.layouts.app')]
    #[Title('Jurnal Pertemuan - Guru Wali')]
    public function render()
    {
        $periods = HomeroomSurveyPeriod::orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->get();

        $myStudents = $this->getMyStudents();

        $journals = collect();
        if ($this->periodId) {
            $query = GwJournal::where('period_id', $this->periodId)
                ->where('teacher_id', auth()->id())
                ->with('attendances');

            if ($this->filterMonth) {
                $query->where('month_period', $this->filterMonth);
            }
            if ($this->filterType) {
                $query->where('meeting_type', $this->filterType);
            }

            $journals = $query->orderByDesc('meeting_date')->orderByDesc('id')->get();
        }

        return view('livewire.guru-wali.journals', [
            'periods' => $periods,
            'myStudents' => $myStudents,
            'journals' => $journals,
        ]);
    }
}
