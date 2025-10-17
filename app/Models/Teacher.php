<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    use SoftDeletes;

    protected $table = 'teachers';

    protected $fillable = [
        'user_id',
        'code'
    ];

    // Relación BelongsTo con User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación HasMany con GroupCourseTeacher
    public function groupCourseTeachers(): HasMany
    {
        return $this->hasMany(GroupCourseTeacher::class);
    }

    // Scope para profesores con código asignado
    public function scopeWithCode($query)
    {
        return $query->whereNotNull('code');
    }

    // Generar código de profesor automático
    public function generateTeacherCode(): string
    {
        return 'TCH' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    // Asignar código automáticamente al crear
    protected static function boot()
    {
        parent::boot();

        static::created(function ($teacher) {
            if (empty($teacher->code)) {
                $teacher->update(['code' => $teacher->generateTeacherCode()]);
            }
        });
    }

    // Obtener el nombre completo a través de la relación con User
    public function getFullNameAttribute()
    {
        return $this->user->name ?? 'Profesor sin nombre';
    }
}
