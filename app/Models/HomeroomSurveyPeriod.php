<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomeroomSurveyPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'academic_year_id',
        'start_date',
        'end_date',
        'max_choices_per_question',
        'access_pin',
        'sk_file_path',
        'is_active',
        'description',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(HomeroomSurveyCandidate::class, 'period_id');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(HomeroomSurveyResponse::class, 'period_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(HomeroomSurveyAssignment::class, 'period_id');
    }

    public function gwProfiles(): HasMany
    {
        return $this->hasMany(GwStudentProfile::class, 'period_id');
    }

    public function gwJournals(): HasMany
    {
        return $this->hasMany(GwJournal::class, 'period_id');
    }

    public function gwDevelopmentRecords(): HasMany
    {
        return $this->hasMany(GwDevelopmentRecord::class, 'period_id');
    }

    public function gwConsultations(): HasMany
    {
        return $this->hasMany(GwConsultation::class, 'period_id');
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
     * Check if period is currently open (within date range)
     */
    public function isOpen(): bool
    {
        $today = now()->startOfDay();
        return $this->is_active 
            && $today >= $this->start_date 
            && $today <= $this->end_date;
    }

    /**
     * Get active period (singleton)
     */
    public static function getActive()
    {
        return self::where('is_active', true)->first();
    }

    /**
     * Activate this period (and deactivate others)
     */
    public function activate(): void
    {
        // Deactivate all other periods
        self::where('id', '!=', $this->id)->update(['is_active' => false]);
        
        // Activate this period
        $this->update(['is_active' => true]);
    }

    /**
     * Deactivate this period
     */
    public function deactivate(): void
    {
        $this->update(['is_active' => false]);
    }

    /**
     * Get candidate teachers for this period
     */
    public function getCandidateTeachers()
    {
        return $this->candidates()
            ->where('is_active', true)
            ->with('teacher')
            ->get()
            ->pluck('teacher');
    }

    /**
     * Get all available teachers that can be selected as homeroom teachers
     * Include: guru, kepala_sekolah, waka_kurikulum
     */
    public static function getAvailableTeachersForSelection()
    {
        return User::whereIn('role', ['guru', 'kepala_sekolah', 'waka_kurikulum'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get response count
     */
    public function getResponseCount(): int
    {
        return $this->responses()->count();
    }

    /**
     * Get participation rate percentage
     */
    public function getParticipationRate(): float
    {
        $totalStudents = User::where('role', 'siswa')
            ->where('is_active', true)
            ->where('is_alumni', false)
            ->count();

        if ($totalStudents === 0) {
            return 0;
        }

        return ($this->getResponseCount() / $totalStudents) * 100;
    }

    /**
     * Check if period can be deleted
     */
    public function canBeDeleted(): bool
    {
        return $this->responses()->count() === 0;
    }
}
