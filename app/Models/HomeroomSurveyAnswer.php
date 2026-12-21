<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomeroomSurveyAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'response_id',
        'question_number',
        'teacher_id',
        'choice_rank',
        'weight',
    ];

    protected $casts = [
        'question_number' => 'integer',
        'choice_rank' => 'integer',
        'weight' => 'integer',
    ];

    /**
     * Relationships
     */
    public function response(): BelongsTo
    {
        return $this->belongsTo(HomeroomSurveyResponse::class, 'response_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Calculate weight based on choice rank and max choices
     * Example (maxChoices = 3): Rank 1 = 3, Rank 2 = 2, Rank 3 = 1
     * Example (maxChoices = 5): Rank 1 = 5, Rank 2 = 4, ..., Rank 5 = 1
     */
    public static function calculateWeight(int $choiceRank, int $maxChoices = 3): int
    {
        if ($choiceRank < 1 || $choiceRank > $maxChoices) {
            return 0;
        }

        return $maxChoices - $choiceRank + 1;
    }

    /**
     * Boot method to auto-calculate weight
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($answer) {
            if ($answer->weight === null) {
                $maxChoices = $answer->response?->period?->max_choices_per_question ?? 3;
                $answer->weight = self::calculateWeight($answer->choice_rank, $maxChoices);
            }
        });
    }
}
