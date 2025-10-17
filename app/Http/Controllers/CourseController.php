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
class CourseController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected CourseService $courseService,
    )
    {}

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'course.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $courses = $this->courseService->findAll();
        return response()->json(CourseData::collect($courses));
    }

    /**
     */
    #[Route(
        uri: 'program/{programId}',
        method: 'get',
        name: 'course.findByProgramId',
        middleware: ['auth:sanctum'],
    )]
    #[Where('programId', constraint: '[0-9]+')]
    public function findByProgramId(int $programId): JsonResponse {
        $courses = $this->courseService->findByProgramId($programId);
        return response()->json(CourseData::collect($courses));
    }

    /**
     * @urlParam courseId integer required The id of the course
     */
    #[Route(
        uri: '{courseId}',
        method: 'get',
        name: 'course.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('courseId', constraint: '[0-9]+')]
    public function findById(int $courseId): JsonResponse {
        $course = $this->courseService->findById($courseId);
        return response()->json(CourseData::from($course));
    }

    /**
     *
     * @bodyParam code string required Course code (exactly 7 characters). Example: "CS-101"
     * @bodyParam name string required Course name. Example: "Introduction to Programming"
     * @bodyParam credits integer required Number of credits (1-50). Example: 4
     * @bodyParam total_hours integer required Total course hours (1-200). Example: 60
     * @bodyParam semester integer required Academic semester (1-10). Example: 1
     * @bodyParam program_id integer required ID of the associated program (must exist in programs table). Example: 5
     *
     * @response 201 {
     *   "id": 1,
     *   "code": "CS-101",
     *   "name": "Introduction to Programming",
     *   "credits": 4,
     *   "total_hours": 60,
     *   "semester": 1,
     *   "program_id": 5
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "code": ["The code field is required."],
     *     "credits": ["The credits must be between 1 and 50."]
     *   }
     * }
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'course.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = CourseData::validate($data, CourseData::create());
        $courseData = CourseData::from($validatedData);
        $course = $this->courseService->create($courseData);
        return response()->json(CourseData::from($course), 201);
    }

    /**
     * @urlParam courseId integer required ID de la unidad
     *
     * @bodyParam code string optional Course code (exactly 7 characters). Example: "CS-101A"
     * @bodyParam name string optional Course name. Example: "Advanced Programming"
     * @bodyParam credits integer optional Number of credits (1-50). Example: 5
     * @bodyParam total_hours integer optional Total course hours (1-200). Example: 75
     * @bodyParam semester integer optional Academic semester (1-10). Example: 2
     *
     * @response 200 {
     *   "id": 1,
     *   "code": "CS-101A",
     *   "name": "Advanced Programming",
     *   "credits": 5,
     *   "total_hours": 75,
     *   "semester": 2,
     *   "program_id": 5
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "program_id": ["The program_id field is prohibited."],
     *     "code": ["The code must be 7 characters."]
     *   }
     * }
     */
    #[Route(
        uri: '{courseId}',
        method: 'patch',
        name: 'course.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('courseId', constraint: '[0-9]+')]
    public function update(int $courseId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = CourseData::validate($data, CourseData::update());
        $courseData = CourseData::from($validatedData);
        $course = $this->courseService->update($courseId, $courseData);
        return response()->json(CourseData::from($course));
    }

    /**
     * @urlParam courseId integer required ID del coursea
     */
    #[Route(
        uri: '{courseId}',
        method: 'delete',
        name: 'course.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('courseId', constraint: '[0-9]+')]
    public function delete(int $courseId): JsonResponse {
        $this->courseService->delete($courseId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }

    /**
     * @bodyParam file file required Archivo a subir (max. 5MB).
     */
    #[Route(
        uri: '{programId}/import',
        method: 'post',
        name: 'course.import',
        middleware: ['auth:sanctum'],
    )]
    #[Where('programId', constraint: '[0-9]+')]
    public function import(int $programId, Request $request): JsonResponse {
        $request->validate(['file' => 'required|file']);
        /** @var UploadedFile $file */
        $file = $request->file('file');
        $tempFileName = 'temp/' . (string)Str::uuid7() . '.' . $file->extension();
        Storage::disk('public')->put($tempFileName, file_get_contents($file->getRealPath()));
        $url = asset(Storage::url($tempFileName));
        Excel::import(new CoursesByProgramIdImport($programId), $tempFileName, 'public');
        DeleteTempFile::dispatch($tempFileName)
            ->delay(now()->addMinutes(5));
        return response()->json([
            'url' => $url,
            'path' => $tempFileName,
        ], 201);
    }
}
