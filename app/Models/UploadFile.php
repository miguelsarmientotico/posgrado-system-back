<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadFile extends Model
{
    protected $table = 'upload_files';

    protected $fillable = [
        'code',
        'original_name',
        'path',
        'size',
        'mime_type',
    ];
}
