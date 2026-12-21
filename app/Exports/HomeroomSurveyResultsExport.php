<?php

namespace App\Exports;

use App\Models\HomeroomSurveyAnswer;
use App\Models\HomeroomSurveyPeriod;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HomeroomSurveyResultsExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    protected HomeroomSurveyPeriod $period;
    protected int $maxChoices;

    public function __construct(HomeroomSurveyPeriod $period)
    {
        $this->period = $period;
        $this->maxChoices = $period->max_choices_per_question ?? 3;
    }

    public function collection()
    {
        $rawCounts = HomeroomSurveyAnswer::query()
            ->select(
                'teacher_id',
                'choice_rank',
                DB::raw('COUNT(*) as rank_count'),
                DB::raw('SUM(weight) as rank_score')
            )
            ->whereHas('response', function ($q) {
                $q->where('period_id', $this->period->id);
            })
            ->groupBy('teacher_id', 'choice_rank')
            ->get();

        $teacherIds = $rawCounts->pluck('teacher_id')->unique()->values();
        $teachers = User::whereIn('id', $teacherIds)->get()->keyBy('id');

        $rows = $rawCounts->groupBy('teacher_id')
            ->map(function ($items, $teacherId) use ($teachers) {
                $teacher = $teachers->get($teacherId);
                if (!$teacher) {
                    return null;
                }

                $rankCounts = [];
                $totalMentions = 0;
                for ($rank = 1; $rank <= $this->maxChoices; $rank++) {
                    $count = (int) ($items->firstWhere('choice_rank', $rank)->rank_count ?? 0);
                    $rankCounts[] = $count;
                    $totalMentions += $count;
                }

                return [
                    'name' => $teacher->name,
                    'nip' => $teacher->nip_nuptk ?? '-',
                    'ranks' => $rankCounts,
                    'total_mentions' => $totalMentions,
                    'total_score' => (int) $items->sum('rank_score'),
                ];
            })
            ->filter()
            ->sortByDesc('total_score')
            ->values();

        return $rows->map(function ($item, $index) {
            return array_merge(
                [$index + 1, $item['name'], $item['nip']],
                $item['ranks'],
                [$item['total_mentions'], $item['total_score']]
            );
        });
    }

    public function headings(): array
    {
        $headings = ['Rank', 'Nama Guru', 'NIP/NUPTK'];
        for ($rank = 1; $rank <= $this->maxChoices; $rank++) {
            $headings[] = "Pilihan {$rank}";
        }
        $headings[] = 'Total Sebutan';
        $headings[] = 'Total Poin';

        return $headings;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
