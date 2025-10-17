<?php

namespace App\Services;

use App\Http\Data\UnitData;
use App\Models\TempFile;
use App\Models\Unit;
use App\Models\UploadFile;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;

class UploadFileService
{
    public function __construct(
        protected UploadFile $uploadFileRepository,
        protected TempFile $tempFileRepository,
    )
    {}

    public function uploadFresh(string $tempFileCode): void {
        $tempFile = $this->tempFileRepository->query()->where('code', $tempFileCode)->first();
        $newPath = 'documents/'.basename($tempFile->path);
        Storage::move($tempFile->path, $newPath);
        $this->uploadFileRepository->query()->create([
            "code" => $tempFile->code,
            "original_name" => $tempFile->original_name,
            "path" => $newPath,
            "size" => $tempFile->size,
            "mime_type" => $tempFile->mime_type,
        ]);
    }
}
