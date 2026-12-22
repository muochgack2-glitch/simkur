<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GwDevelopmentRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'student_id',
        'teacher_id',
        'record_date',
        'month_period',
        'aspek_akademik',
        'catatan_akademik',
        'aspek_kedisiplinan',
        'catatan_kedisiplinan',
        'aspek_sosial',
        'catatan_sosial',
        'aspek_pribadi',
        'catatan_pribadi',
        'aspek_pengembangan',
        'catatan_pengembangan',
        'overall_note',
        'attachment_path',
    ];

    protected $casts = [
        'record_date' => 'date',
        'aspek_akademik' => 'integer',
        'aspek_kedisiplinan' => 'integer',
        'aspek_sosial' => 'integer',
        'aspek_pribadi' => 'integer',
        'aspek_pengembangan' => 'integer',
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

    public static function scoreLabel(int $score): string
    {
        return match ($score) {
            1 => 'Perlu Perhatian',
            2 => 'Cukup',
            3 => 'Baik',
            4 => 'Sangat Baik',
            default => '-',
        };
    }

    public static function scoreColorClass(int $score): string
    {
        return match ($score) {
            1 => 'bg-red-100 text-red-800',
            2 => 'bg-yellow-100 text-yellow-800',
            3 => 'bg-blue-100 text-blue-800',
            4 => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getAverageScoreAttribute(): float
    {
        return round((
            $this->aspek_akademik +
            $this->aspek_kedisiplinan +
            $this->aspek_sosial +
            $this->aspek_pribadi +
            $this->aspek_pengembangan
        ) / 5, 2);
    }
}
