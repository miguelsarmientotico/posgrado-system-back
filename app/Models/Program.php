<?php

namespace App\Models;

use App\Enums\Program\GradeType;
use App\Enums\Program\ProgramState;
use App\Enums\Program\ProgramType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $code
 * @property string $plan_year
 * @property string $name
 * @property string $grade_name
 * @property GradeType $grade_type
 * @property ProgramType $type
 * @property ProgramState $state
 * @property string|null $file_path
 * @property string|null $observation
 * @property int $unit_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\Unit $unit
 * @property-read Collection<\App\Models\Course> $courses
 * @property-read Collection<\App\Models\OperatingPlan> $operatingPlans
 * @property-read Collection<\App\Models\UserProgram> $userPrograms
 * @property-read Collection<\App\Models\ProgramStudent> $programStudents
 */
class Program extends Model
{
    use SoftDeletes;

    protected $table = 'programs';

    protected $fillable = [
        'code',
        'plan_year',
        'name',
        'type',
        'grade_name',
        'grade_type',
        'state',
        'file_path',
        'observation',
        'unit_id'
    ];

    protected $casts = [
        'type' => ProgramType::class,
        'state' => ProgramState::class,
        'grade_type' => GradeType::class,
    ];

    protected $attributes = [
        'type' => ProgramType::PRESENCIAL->value,
        'state' => ProgramState::PENDIENTE->value,
        'grade_type' => GradeType::MAESTRIA->value,
    ];

    // Relación ManyToOne con Unit
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    // Relación OneToMany con Course
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    // Relación OneToMany con OperatingPlan
    public function operatingPlans(): HasMany
    {
        return $this->hasMany(OperatingPlan::class);
    }

    // Relación OneToMany con UserProgram
    public function userPrograms(): HasMany
    {
        return $this->hasMany(UserProgram::class);
    }

    // Relación OneToMany con ProgramStudent
    public function programStudents(): HasMany
    {
        return $this->hasMany(ProgramStudent::class);
    }

    // Métodos para acceder a los valores de los enums
    public static function getTypes(): array
    {
        return ProgramType::values();
    }

    public static function getStates(): array
    {
        return ProgramState::values();
    }

    public static function getGradeTypes(): array
    {
        return GradeType::values();
    }

    // Scopes para tipos de programa
    public function scopePresential($query)
    {
        return $query->where('program_type', ProgramType::PRESENCIAL);
    }

    public function scopeVirtual($query)
    {
        return $query->where('program_type', ProgramType::VIRTUAL);
    }

    // Scopes para estados
    public function scopePending($query)
    {
        return $query->where('state', ProgramState::PENDIENTE);
    }

    public function scopeApproved($query)
    {
        return $query->where('state', ProgramState::APROBADO);
    }

    // Método para verificar si está aprobado
    public function isApproved(): bool
    {
        return $this->state === ProgramState::APROBADO;
    }
}
