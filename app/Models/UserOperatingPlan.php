<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $operating_plan_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\User $user
 * @property-read \App\Models\OperatingPlan $operatingPlan
 */
class UserOperatingPlan extends Model
{
    use SoftDeletes;

    protected $table = 'user_operating_plans';

    protected $fillable = [
        'user_id',
        'operating_plan_id'
    ];

    // Relación ManyToOne con User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación ManyToOne con OperatingPlan
    public function operatingPlan(): BelongsTo
    {
        return $this->belongsTo(OperatingPlan::class);
    }

    // Scope para búsqueda por usuario
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Scope para búsqueda por plan operativo
    public function scopeForOperatingPlan($query, $operatingPlanId)
    {
        return $query->where('operating_plan_id', $operatingPlanId);
    }
}
