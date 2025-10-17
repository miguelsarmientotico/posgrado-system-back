<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read Collection<\App\Models\Program> $programs
 * @property-read Collection<\App\Models\ProcessUnit> $processUnits
 * @property-read Collection<\App\Models\UserUnit> $userUnits
 */
class Unit extends Model
{
    use SoftDeletes;

    protected $table = 'units';

    protected $fillable = ['name'];

    // Relación con Program (equivalente a @OneToMany con ProgramOrm)
    public function programs()
    {
        return $this->hasMany(Program::class, 'unit_id');
    }

    // Relación con ProcessUnit (equivalente a @OneToMany con ProcessUnitOrm)
    public function processUnits()
    {
        return $this->hasMany(ProcessUnit::class, 'unit_id');
    }

    // Relación con UserUnit (equivalente a @OneToMany con UserUnitOrm)
    public function userUnits()
    {
        return $this->hasMany(UserUnit::class, 'unit_id');
    }
}
