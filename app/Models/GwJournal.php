<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GwJournal extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'teacher_id',
        'meeting_type',
        'meeting_mode',
        'meeting_date',
        'month_period',
        'topic',
        'summary',
        'follow_up',
        'attachment_path',
    ];

    protected $casts = [
        'meeting_date' => 'date',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(HomeroomSurveyPeriod::class, 'period_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(GwJournalAttendance::class, 'journal_id');
    }

    public function getMeetingTypeLabelAttribute(): string
    {
        return match ($this->meeting_type) {
            'perdana' => 'Pertemuan Perdana',
            'rutin' => 'Pertemuan Rutin',
            'khusus' => 'Pendampingan Khusus',
            default => ucfirst($this->meeting_type),
        };
    }

    public function getMeetingModeLabelAttribute(): string
    {
        return match ($this->meeting_mode) {
            'individu' => 'Individu',
            'kelompok' => 'Kelompok',
            default => ucfirst($this->meeting_mode),
        };
    }

    public function getAttachmentIsImageAttribute(): bool
    {
        if (!$this->attachment_path) {
            return false;
        }
        $ext = strtolower(pathinfo($this->attachment_path, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    }
}
