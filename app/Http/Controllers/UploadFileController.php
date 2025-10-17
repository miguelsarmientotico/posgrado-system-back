<?php

namespace App\Http\Controllers;

use App\Models\UploadFile;
use App\Services\UploadFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Illuminate\Support\Str;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

class UploadFileController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected UploadFile $uploadFileRepository,
        protected UploadFileService $uploadFileService,
    )
    {}

    #[Route(
        fullUri: 'upload-file/{code}',
        method: 'get',
        name: 'uploadFile',
        middleware: ['auth:sanctum'],
    )]
    #[Where('code', constraint: '[a-fA-F0-9\-]+')]
    public function uploadFile(string $code) {
        $this->uploadFileService->uploadFresh($code);
    }

    #[Route(
        fullUri: 'download/{code}',
        method: 'get',
        name: 'download',
    )]
    #[Where('code', constraint: '[a-fA-F0-9\-]+')]
    public function download(string $code) {
        $file = $this->uploadFileRepository->where('code', $code)->first();
        return Storage::download(
            $file->path,
            $file->original_name,
            [
                'Content-Type' => $file->mime_type,
            ]
        );
    }
}
