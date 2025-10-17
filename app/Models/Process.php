<?php

namespace App\Models;

use App\Enums\Process\ProcessState;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $phase
 * @property string $year
 * @property \Illuminate\Support\Carbon $opening_date
 * @property \Illuminate\Support\Carbon $closeing_date
 * @property string $details
 * @property ProcessState $state
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read Collection<\App\Models\ProcessUnit> $processUnits
 */
class Process extends Model
{
    use SoftDeletes;

    protected $table = 'processes';

    protected $fillable = [
        'phase',
        'year',
        'opening_date',
        'closing_date',
        'details',
        'state'
    ];

    protected $casts = [
        'opening_date' => 'date',
        'closing_date' => 'date',
        'state' => ProcessState::class,
    ];

    // Relación OneToMany con ProcessUnit
    public function processUnits(): HasMany
    {
        return $this->hasMany(ProcessUnit::class, 'process_id');
    }

    // Métodos para acceder a los valores del enum
    public static function getStates(): array
    {
        return ProcessState::values();
    }

    // Scope para procesos vigentes (dentro de fechas)
    public function scopeCurrent($query)
    {
        $today = now()->format('Y-m-d');
        return $query->where('opening_date', '<=', $today)
                    ->where('closing_date', '>=', $today);
    }
}
