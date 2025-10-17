<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GroupCourse extends Model
{
    use SoftDeletes;

    protected $table = 'group_courses';

    // Definición de constantes para los enums
    public const GROUP_A = 'A';
    public const GROUP_B = 'B';
    public const GROUP_C = 'C';
    public const GROUP_D = 'D';

    public const STATE_PENDING = 'PENDIENTE';
    public const STATE_APPROVED = 'APROBADO';
    public const STATE_REJECTED = 'RECHAZADO';

    protected $fillable = [
        'operating_plan_course_id',
        'group',
        'state'
    ];

    protected $casts = [
        'group' => 'string',
        'state' => 'string'
    ];

    // Relación ManyToOne con OperatingPlanCourse
    public function operatingPlanCourse(): BelongsTo
    {
        return $this->belongsTo(OperatingPlanCourse::class, 'operating_plan_course_id');
    }

    // Relación OneToMany con GroupCourseTeacher
    public function groupCourseTeachers(): HasMany
    {
        return $this->hasMany(GroupCourseTeacher::class, 'group_course_id');
    }

    // Métodos para acceder a los valores de los enums
    public static function getGroups(): array
    {
        return [
            self::GROUP_A,
            self::GROUP_B,
            self::GROUP_C,
            self::GROUP_D
        ];
    }

    public static function getStates(): array
    {
        return [
            self::STATE_PENDING,
            self::STATE_APPROVED,
            self::STATE_REJECTED
        ];
    }
}
