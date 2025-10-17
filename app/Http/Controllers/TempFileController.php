<?php

namespace App\Http\Controllers;

use App\Models\TempFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\RouteDiscovery\Attributes\Route;
use Illuminate\Support\Str;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Where;

class TempFileController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected TempFile $tempFileRepository,
    )
    {}

    #[Route(
        fullUri: 'upload',
        method: 'post',
        name: 'upload',
        middleware: ['auth:sanctum'],
    )]
    public function upload(Request $request): JsonResponse {
        $request->validate(['file' => 'required|file']);
        $file = $request->file('file');
        $code = (string)Str::uuid7();
        $originalName = $file->getClientOriginalName();
        $size = $file->getSize();
        $mimeType = $file->getMimeType();
        $tempFileName = 'temp/' . $code . '.' . $file->extension();
        Storage::disk('local')->put($tempFileName, file_get_contents($file->getRealPath()));
        $expiresAt = now()->addHours(1);
        $tempFile = $this->tempFileRepository->query()->create([
            "code" => $code,
            "original_name" => $originalName,
            "path" => $tempFileName,
            "size" => $size,
            "mime_type" => $mimeType,
            "expires_at" => $expiresAt,
        ]);
        return response()->json([
            "code" => $tempFile->code,
            "original_name" => $tempFile->original_name,
            "path" => $tempFile->path,
            "size" => $tempFile->size,
            "mime_type" => $tempFile->mime_type,
        ], 201);
    }

    #[Route(
        fullUri: 'download/{code}/temp',
        method: 'get',
        name: 'downloadTemp',
        middleware: ['auth:sanctum'],
    )]
    #[Where('code', constraint: '[0-9]+')]
    public function download(string $code) {
        $tempFile = $this->tempFileRepository->where('code', $code)->first();
        return Storage::download($tempFile->path);
    }
}
