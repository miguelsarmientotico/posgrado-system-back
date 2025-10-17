<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $program_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Program $program
 */
class UserProgram extends Model
{
    use SoftDeletes;

    protected $table = 'user_programs';

    protected $fillable = [
        'user_id',
        'program_id'
    ];

    // Relación ManyToOne con User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación ManyToOne con Program
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    // Scope para búsqueda por usuario
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Scope para búsqueda por programa
    public function scopeForProgram($query, $programId)
    {
        return $query->where('program_id', $programId);
    }

    // Método para verificar si un usuario está asignado a un programa
    public static function isUserAssignedToProgram($userId, $programId): bool
    {
        return self::where('user_id', $userId)
                  ->where('program_id', $programId)
                  ->exists();
    }
}
