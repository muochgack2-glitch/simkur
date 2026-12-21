<?php

namespace App\Exports;

use App\Models\HomeroomSurveyAssignment;
use App\Models\HomeroomSurveyPeriod;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HomeroomSurveyAssignmentsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected HomeroomSurveyPeriod $period;
    protected int $rowNumber = 0;

    public function __construct(HomeroomSurveyPeriod $period)
    {
        $this->period = $period;
    }

    public function collection()
    {
        return HomeroomSurveyAssignment::where('period_id', $this->period->id)
            ->with(['student', 'student.schoolClass', 'teacher'])
            ->get()
            ->sortBy(function ($item) {
                return ($item->teacher?->name ?? '') . '|' . ($item->student?->name ?? '');
            })
            ->values();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Guru Wali',
            'NIP/NUPTK Guru',
            'Skor Pilihan',
            'Metode Penetapan',
        ];
    }

    public function map($assignment): array
    {
        $this->rowNumber++;

        $methodLabel = match ($assignment->assignment_method) {
            'auto_score' => 'Otomatis (Skor)',
            'auto_fallback' => 'Otomatis (Merata)',
            'manual' => 'Manual',
            default => $assignment->assignment_method,
        };

        return [
            $this->rowNumber,
            $assignment->student?->nis ?? '-',
            $assignment->student?->name ?? '-',
            $assignment->student?->schoolClass?->name ?? '-',
            $assignment->teacher?->name ?? '-',
            $assignment->teacher?->nip_nuptk ?? '-',
            $assignment->score,
            $methodLabel,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
