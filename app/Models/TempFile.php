<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempFile extends Model
{
    protected $table = 'temp_files';

    protected $fillable = [
        'code',
        'original_name',
        'path',
        'size',
        'mime_type',
        'expires_at',
    ];

}
