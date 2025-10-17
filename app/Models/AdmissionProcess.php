<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property \Illuminate\Support\Carbon $exam_date
 * @property string $detail
 * @property int $process_id
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * @property-read \App\Models\Process $process
 */
class AdmissionProcess extends Model
{
    use SoftDeletes;

    protected $table = 'admission_processes';

    protected $fillable = [
        'exam_date',
        'detail',
        'process_id',
    ];

    protected $casts = [
        'exam_date' => 'date',
    ];

    // Relación ManyToOne con Process
    public function process(): BelongsTo
    {
        return $this->belongsTo(Process::class, 'process_id');
    }
}
