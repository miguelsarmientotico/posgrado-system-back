<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $unit_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Unit $unit
 */
class UserUnit extends Model
{
    use SoftDeletes;

    protected $table = 'user_units';

    protected $fillable = [
        'user_id',
        'unit_id'
    ];

    // Relación ManyToOne con User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación ManyToOne con Unit
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    // Scope para búsqueda por usuario
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Scope para búsqueda por unidad
    public function scopeForUnit($query, $unitId)
    {
        return $query->where('unit_id', $unitId);
    }

    // Método para obtener la unidad asignada a un usuario
    public static function getUnitForUser($userId)
    {
        return self::with('unit')
                ->where('user_id', $userId)
                ->first()
                ?->unit;
    }
}
