<?php

namespace App\Exports;

use App\Models\HomeroomSurveyPeriod;
use App\Models\HomeroomSurveyResponse;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HomeroomSurveyRespondersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected HomeroomSurveyPeriod $period;
    protected $responsesByStudent;
    protected int $rowNumber = 0;

    public function __construct(HomeroomSurveyPeriod $period)
    {
        $this->period = $period;
        $this->responsesByStudent = HomeroomSurveyResponse::where('period_id', $period->id)
            ->get()
            ->keyBy('student_id');
    }

    public function collection()
    {
        return User::query()
            ->where('role', 'siswa')
            ->where('is_active', true)
            ->where('is_alumni', false)
            ->with('schoolClass')
            ->orderBy('name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'NISN',
            'Nama Siswa',
            'Kelas',
            'Status',
            'Tanggal Isi',
        ];
    }

    public function map($student): array
    {
        $this->rowNumber++;
        $response = $this->responsesByStudent->get($student->id);

        return [
            $this->rowNumber,
            $student->nis ?? '-',
            $student->nisn ?? '-',
            $student->name,
            $student->schoolClass?->name ?? '-',
            $response ? 'Sudah Isi' : 'Belum Isi',
            $response?->submitted_at?->format('d/m/Y H:i') ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
