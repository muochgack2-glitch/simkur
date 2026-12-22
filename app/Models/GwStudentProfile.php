<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GwStudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'student_id',
        'teacher_id',
        'kondisi_awal',
        'minat_bakat',
        'harapan',
        'catatan_penting',
        'attachment_path',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(HomeroomSurveyPeriod::class, 'period_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
