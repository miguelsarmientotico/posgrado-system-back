<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $code
 * @property string $name
 * @property int $credits
 * @property int $total_hours
 * @property int $semester
 * @property int $program_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\Program $program
 * @property-read Collection<\App\Models\Course> $prerequisites
 * @property-read Collection<\App\Models\Course> $prerequisitesOf
 * @property-read Collection<\App\Models\OperatingPlanCourse> $operatingPlanCourses
 */
class Course extends Model
{
    use SoftDeletes;

    protected $table = 'courses';

    protected $fillable = [
        'code',
        'name',
        'credits',
        'total_hours',
        'semester',
        'program_id'
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(
            Course::class,
            'course_prerequisites',
            'course_id',
            'prerequisite_id'
        )->withTimestamps();
    }

    // Relación inversa ManyToMany con sí mismo (prerrequisitos de)
    public function prerequisitesOf(): BelongsToMany
    {
        return $this->belongsToMany(
            Course::class,
            'course_prerequisites',
            'prerequisite_id',
            'course_id'
        )->withTimestamps();
    }

    // Relación OneToMany con OperatingPlanCourse
    public function operatingPlanCourses(): HasMany
    {
        return $this->hasMany(OperatingPlanCourse::class);
    }
}
