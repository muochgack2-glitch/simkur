<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GwJournalAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'journal_id',
        'student_id',
        'status',
        'note',
    ];

    public function journal(): BelongsTo
    {
        return $this->belongsTo(GwJournal::class, 'journal_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'Hadir',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'alpha' => 'Alpha',
            default => ucfirst($this->status),
        };
    }
}
