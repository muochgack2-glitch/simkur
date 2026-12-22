<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GwConsultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'student_id',
        'teacher_id',
        'consultation_date',
        'category',
        'issue_summary',
        'action_taken',
        'coordination_with',
        'status',
        'resolved_at',
        'attachment_path',
    ];

    protected $casts = [
        'consultation_date' => 'date',
        'resolved_at' => 'datetime',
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

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'akademik' => 'Akademik',
            'kedisiplinan' => 'Kedisiplinan',
            'sosial' => 'Sosial & Pergaulan',
            'pribadi' => 'Pribadi',
            'pengembangan_diri' => 'Pengembangan Diri',
            'lainnya' => 'Lainnya',
            default => ucfirst($this->category),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'dipantau' => 'Dipantau',
            'rujukan_bk' => 'Rujukan BK',
            'koordinasi_ortu' => 'Koordinasi Ortu',
            'selesai' => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorClassAttribute(): string
    {
        return match ($this->status) {
            'dipantau' => 'bg-yellow-100 text-yellow-800',
            'rujukan_bk' => 'bg-purple-100 text-purple-800',
            'koordinasi_ortu' => 'bg-orange-100 text-orange-800',
            'selesai' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
