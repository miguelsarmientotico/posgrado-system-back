<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GroupCourseTeacher extends Model
{
    use SoftDeletes;

    protected $table = 'group_course_teachers';

    // Definición de constantes para el enum
    public const STATE_ACTIVE = 'ACTIVO';
    public const STATE_INACTIVE = 'INACTIVO';
    public const STATE_PENDING = 'PENDIENTE';

    protected $fillable = [
        'group_course_id',
        'teacher_id',
        'state'
    ];

    protected $casts = [
        'state' => 'string'
    ];

    // Relación ManyToOne con GroupCourse
    public function groupCourse(): BelongsTo
    {
        return $this->belongsTo(GroupCourse::class, 'group_course_id');
    }

    // Relación ManyToOne con Teacher
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    // Métodos para acceder a los valores del enum
    public static function getStates(): array
    {
        return [
            self::STATE_ACTIVE,
            self::STATE_INACTIVE,
            self::STATE_PENDING
        ];
    }

    // Scope para estado activo
    public function scopeActive($query)
    {
        return $query->where('state', self::STATE_ACTIVE);
    }
}
