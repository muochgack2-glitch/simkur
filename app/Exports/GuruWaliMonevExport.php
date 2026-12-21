<?php

namespace App\Exports;

use App\Models\GwConsultation;
use App\Models\GwJournal;
use App\Models\GwStudentProfile;
use App\Models\HomeroomSurveyAssignment;
use App\Models\HomeroomSurveyPeriod;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GuruWaliMonevExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    protected HomeroomSurveyPeriod $period;

    public function __construct(HomeroomSurveyPeriod $period)
    {
        $this->period = $period;
    }

    public function collection()
    {
        $assignments = HomeroomSurveyAssignment::where('period_id', $this->period->id)
            ->with('teacher')
            ->get()
            ->groupBy('teacher_id');

        $profiles = GwStudentProfile::where('period_id', $this->period->id)->get()->groupBy('teacher_id');
        $journals = GwJournal::where('period_id', $this->period->id)->with('attendances')->get()->groupBy('teacher_id');
        $consults = GwConsultation::where('period_id', $this->period->id)->get()->groupBy('teacher_id');

        $rows = $assignments->map(function ($teacherAssignments, $teacherId) use ($profiles, $journals, $consults) {
            $teacher = $teacherAssignments->first()?->teacher;
            $teacherJournals = $journals->get($teacherId) ?? collect();
            $allAtt = $teacherJournals->flatMap->attendances;
            $attRate = $allAtt->count() > 0
                ? round(($allAtt->where('status', 'hadir')->count() / $allAtt->count()) * 100, 1) . '%'
                : '0%';
            $teacherConsults = $consults->get($teacherId) ?? collect();

            return [
                'name' => $teacher?->name ?? '-',
                'nip' => $teacher?->nip_nuptk ?? '-',
                'students' => $teacherAssignments->count(),
                'profiles' => ($profiles->get($teacherId) ?? collect())->count(),
                'perdana' => $teacherJournals->where('meeting_type', 'perdana')->count() > 0 ? 'Sudah' : 'Belum',
                'total_journals' => $teacherJournals->count(),
                'attendance_rate' => $attRate,
                'active_cases' => $teacherConsults->where('status', '!=', 'selesai')->count(),
                'total_cases' => $teacherConsults->count(),
            ];
        })->sortBy('name')->values();

        return $rows->map(function ($r, $i) {
            return [
                $i + 1,
                $r['name'],
                $r['nip'],
                $r['students'],
                $r['profiles'],
                $r['perdana'],
                $r['total_journals'],
                $r['attendance_rate'],
                $r['active_cases'],
                $r['total_cases'],
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Guru Wali',
            'NIP/NUPTK',
            'Jumlah Binaan',
            'Profil Awal Terisi',
            'Pertemuan Perdana',
            'Total Jurnal Pertemuan',
            '% Kehadiran',
            'Kasus Aktif',
            'Total Kasus Konsultasi',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
