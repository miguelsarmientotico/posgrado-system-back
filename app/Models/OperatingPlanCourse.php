<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $operating_plan_id
 * @property int $course_id
 * @property int $in_person_hours
 * @property int $remote_hours
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\OperatingPlan $operatingPlan
 * @property-read \App\Models\Course $course
 */
class OperatingPlanCourse extends Model
{
    use SoftDeletes;

    protected $table = 'operating_plan_courses';

    protected $fillable = [
        'operating_plan_id',
        'course_id',
        'in_person_hours',
        'remote_hours',
    ];

    protected $casts = [
    ];

    // Relación ManyToOne con OperatingPlan
    public function operatingPlan(): BelongsTo
    {
        return $this->belongsTo(OperatingPlan::class, 'operating_plan_id');
    }

    // Relación ManyToOne con Course
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
