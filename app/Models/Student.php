<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use SoftDeletes;

    protected $table = 'students';

    protected $fillable = [
        'user_id',
        'code'
    ];

    // Relación BelongsTo con User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación HasMany con ProgramStudent
    public function programStudents(): HasMany
    {
        return $this->hasMany(ProgramStudent::class);
    }

    // Scope para estudiantes con código
    public function scopeWithCode($query)
    {
        return $query->whereNotNull('code');
    }

    // Método para generar código de estudiante
    public function generateStudentCode(): string
    {
        return 'STU' . str_pad($this->id, 5, '0', STR_PAD_LEFT);
    }

    // Asignar código automáticamente al crear
    protected static function boot()
    {
        parent::boot();

        static::created(function ($student) {
            if (empty($student->code)) {
                $student->update(['code' => $student->generateStudentCode()]);
            }
        });
    }
}
