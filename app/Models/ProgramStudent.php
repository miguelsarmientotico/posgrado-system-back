<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramStudent extends Model
{
    use SoftDeletes;

    protected $table = 'program_students';

    // Definición de constantes para el enum
    public const STATE_NEW = 'INGRESANTE';
    public const STATE_REGULAR = 'REGULAR';
    public const STATE_GRADUATED = 'EGRESADO';
    public const STATE_WITHDRAWN = 'RETIRADO';

    protected $fillable = [
        'student_id',
        'program_id',
        'state'
    ];

    protected $casts = [
        'state' => 'string'
    ];

    // Relación ManyToOne con Program
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class)->withTrashed();
    }

    // Relación ManyToOne con Student
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class)->withTrashed();
    }

    // Métodos para acceder a los valores del enum
    public static function getStates(): array
    {
        return [
            self::STATE_NEW,
            self::STATE_REGULAR,
            self::STATE_GRADUATED,
            self::STATE_WITHDRAWN
        ];
    }

    // Scopes para estados comunes
    public function scopeNewStudents($query)
    {
        return $query->where('state', self::STATE_NEW);
    }

    public function scopeRegularStudents($query)
    {
        return $query->where('state', self::STATE_REGULAR);
    }

    public function scopeGraduated($query)
    {
        return $query->where('state', self::STATE_GRADUATED);
    }

    // Métodos para verificar estados
    public function isNew(): bool
    {
        return $this->state === self::STATE_NEW;
    }

    public function isGraduated(): bool
    {
        return $this->state === self::STATE_GRADUATED;
    }
}
