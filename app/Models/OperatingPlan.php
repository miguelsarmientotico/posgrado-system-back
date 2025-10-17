<?php

namespace App\Models;

use App\Enums\OperatingPlan\OperatingPlanState;
use App\Enums\OperatingPlan\OperatingPlanUpdateState;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $process_unit_id
 * @property int|null $program_id
 * @property string $details
 * @property OperatingPlanState $state
 * @property OperatingPlanUpdateState $update_state
 * @property string|null $observation
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\ProcessUnit $process_unit
 * @property-read \App\Models\Program|null $program
 * @property-read Collection<\App\Models\OperatingPlanCourse> $operatingPlanCourses
 * @property-read Collection<\App\Models\UserOperatingPlan> $userOperatingPlans
 */
class OperatingPlan extends Model
{
    use SoftDeletes;

    protected $table = 'operating_plans';

    protected $fillable = [
        'process_unit_id',
        'program_id',
        'details',
        'state',
        'update_state',
        'observation'
    ];

    protected $casts = [
        'state' => OperatingPlanState::class,
        'update_state' => OperatingPlanUpdateState::class
    ];

    // Relación ManyToOne con ProcessUnit
    public function processUnit(): BelongsTo
    {
        return $this->belongsTo(ProcessUnit::class, 'process_unit_id');
    }

    // Relación ManyToOne con Program
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    // Relación OneToMany con OperatingPlanCourse
    public function operatingPlanCourses(): HasMany
    {
        return $this->hasMany(OperatingPlanCourse::class, 'operating_plan_id');
    }

    // Relación OneToMany con UserOperatingPlan
    public function userOperatingPlans(): HasMany
    {
        return $this->hasMany(UserOperatingPlan::class, 'operating_plan_id');
    }

    /**
     * Método que devuelve los valores posibles del enum OperatingPlanState.
     *
     * @return array<string> Valores disponibles.
     */
    public static function getStates(): array
    {
        return OperatingPlanState::values();
    }

    public static function getUpdateStates(): array
    {
        return OperatingPlanUpdateState::values();
    }
}
