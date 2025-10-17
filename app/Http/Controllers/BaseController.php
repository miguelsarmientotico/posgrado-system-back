<?php

namespace App\Http\Controllers;

use App\Http\Data\CourseData;
use App\Imports\CoursesByProgramIdImport;
use App\Jobs\DeleteTempFile;
use App\Services\CourseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Knuckles\Scribe\Attributes\UrlParam;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;
use Illuminate\Support\Str;

/**
 * @group 2.3. Cursos
 */
class BaseController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected CourseService $courseService,
    )
    {}

    #[Route(
        uri: 'upload',
        method: 'post',
        name: 'upload',
        middleware: ['auth:sanctum'],
    )]
    public function upload(Request $request): JsonResponse {
        $request->validate(['file' => 'required|file']);
        $file = $request->file('file');
        $tempFileName = 'temp/' . (string)Str::uuid7() . '.' . $file->extension();
        Storage::disk('public')->put($tempFileName, file_get_contents($file->getRealPath()));
        $url = asset(Storage::url($tempFileName));
        return response()->json([
            'url' => $url,
            'path' => $tempFileName,
        ], 201);
    }
}
