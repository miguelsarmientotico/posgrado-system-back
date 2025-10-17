<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $first_name
 * @property string $paternal_last_name
 * @property string $maternal_last_name
 * @property int $process_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\Process $process
 */
class Incoming extends Model
{
    use SoftDeletes;

    protected $table = 'incomings';

    protected $fillable = [
        'first_name',
        'paternal_last_name',
        'maternal_last_name',
        'operating_plan_id',
    ];

    protected $casts = [
    ];

    // Relación ManyToOne con Process
    public function operatingPlan(): BelongsTo
    {
        return $this->belongsTo(OperatingPlan::class, 'operating_plan_id');
    }
}
