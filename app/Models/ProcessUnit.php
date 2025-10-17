<?php

namespace App\Models;

use App\Enums\ProcessUnit\ProcessUnitState;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $process_id
 * @property int $unit_id
 * @property ProcessUnitState $state
 * @property string $observation
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\Process $process
 * @property-read \App\Models\Unit $unit
 * @property-read Collection<\App\Models\OperatingPlan> $operatingPlans
 */
class ProcessUnit extends Model
{
    use SoftDeletes;

    protected $table = 'process_units';

    protected $fillable = [
        'process_id',
        'unit_id',
        'state',
        'observation'
    ];

    protected $casts = [
        'state' => ProcessUnitState::class
    ];

    // Relación ManyToOne con Process
    public function process(): BelongsTo
    {
        return $this->belongsTo(Process::class, 'process_id');
    }

    // Relación ManyToOne con Unit
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    // Relación OneToMany con OperatingPlan
    public function operatingPlans(): HasMany
    {
        return $this->hasMany(OperatingPlan::class, 'process_unit_id');
    }

    // Métodos para acceder a los valores del enum
    public static function getStates(): array
    {
        return ProcessUnitState::values();
    }

}
