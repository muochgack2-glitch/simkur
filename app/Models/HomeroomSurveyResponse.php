<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomeroomSurveyResponse extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'student_id',
        'submitted_at',
        'ip_address',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(HomeroomSurveyPeriod::class, 'period_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(HomeroomSurveyAnswer::class, 'response_id');
    }

    /**
     * Calculate teacher scores for this student's response
     * Returns array of [teacher_id => total_score]
     */
    public function calculateTeacherScores(): array
    {
        $scores = [];

        foreach ($this->answers as $answer) {
            if (!isset($scores[$answer->teacher_id])) {
                $scores[$answer->teacher_id] = 0;
            }
            $scores[$answer->teacher_id] += $answer->weight;
        }

        // Sort by score descending
        arsort($scores);

        return $scores;
    }

    /**
     * Get recommended teacher (highest score)
     */
    public function getRecommendedTeacher(): ?User
    {
        $scores = $this->calculateTeacherScores();

        if (empty($scores)) {
            return null;
        }

        $topTeacherId = array_key_first($scores);
        return User::find($topTeacherId);
    }

    /**
     * Get teacher score for specific teacher
     */
    public function getTeacherScore(int $teacherId): int
    {
        return $this->answers()
            ->where('teacher_id', $teacherId)
            ->sum('weight');
    }

    /**
     * Get answers grouped by question
     */
    public function getAnswersByQuestion(): array
    {
        $grouped = [
            1 => [],
            2 => [],
            3 => [],
        ];

        foreach ($this->answers()->orderBy('question_number')->orderBy('choice_rank')->get() as $answer) {
            $grouped[$answer->question_number][] = $answer;
        }

        return $grouped;
    }
}
