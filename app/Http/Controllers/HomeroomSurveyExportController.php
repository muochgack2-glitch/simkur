<?php

namespace App\Http\Controllers;

use App\Exports\HomeroomSurveyAssignmentsExport;
use App\Exports\HomeroomSurveyRespondersExport;
use App\Exports\HomeroomSurveyResultsExport;
use App\Models\HomeroomSurveyPeriod;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class HomeroomSurveyExportController extends Controller
{
    public function exportResponders($periodId)
    {
        $period = HomeroomSurveyPeriod::findOrFail($periodId);
        $slug = Str::slug($period->name);

        return Excel::download(
            new HomeroomSurveyRespondersExport($period),
            "responden-guru-wali-{$slug}.xlsx"
        );
    }

    public function exportResults($periodId)
    {
        $period = HomeroomSurveyPeriod::findOrFail($periodId);
        $slug = Str::slug($period->name);

        return Excel::download(
            new HomeroomSurveyResultsExport($period),
            "hasil-guru-wali-{$slug}.xlsx"
        );
    }

    public function exportAssignments($periodId)
    {
        $period = HomeroomSurveyPeriod::findOrFail($periodId);
        $slug = Str::slug($period->name);

        return Excel::download(
            new HomeroomSurveyAssignmentsExport($period),
            "penetapan-guru-wali-{$slug}.xlsx"
        );
    }
}
