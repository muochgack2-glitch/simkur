<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeroomSurveyCandidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'teacher_id',
        'max_capacity',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(HomeroomSurveyPeriod::class, 'period_id');
    }

    /**
     * Teacher relationship
     * Note: 'teacher' here includes guru, kepala_sekolah, and waka_kurikulum
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Helper methods
     */

    /**
     * Get how many times this teacher was chosen at each rank
     */
    public function getChoiceStats(): array
    {
        $maxChoices = $this->period?->max_choices_per_question ?? 3;

        $answers = HomeroomSurveyAnswer::whereHas('response', function ($query) {
            $query->where('period_id', $this->period_id);
        })
        ->where('teacher_id', $this->teacher_id)
        ->get();

        $stats = [];
        for ($rank = 1; $rank <= $maxChoices; $rank++) {
            $stats['choice_' . $rank] = $answers->where('choice_rank', $rank)->count();
        }
        $stats['total_score'] = $answers->sum('weight');
        $stats['total_mentions'] = $answers->count();

        return $stats;
    }

    /**
     * Check if teacher has reached maximum capacity
     */
    public function hasReachedCapacity(): bool
    {
        if (!$this->max_capacity) {
            return false; // No limit set
        }

        $assignedCount = $this->getAssignedStudentsCount();
        return $assignedCount >= $this->max_capacity;
    }

    /**
     * Get number of students currently assigned to this teacher
     */
    public function getAssignedStudentsCount(): int
    {
        return HomeroomSurveyAssignment::where('period_id', $this->period_id)
            ->where('teacher_id', $this->teacher_id)
            ->count();
    }
}
