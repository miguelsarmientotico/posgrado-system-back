<?php

namespace App\Http\Controllers;

use App\Enums\User\Role;
use App\Http\Data\ProgramData;
use App\Imports\ProgramsByUnitIdImport;
use App\Services\ProgramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;
use Knuckles\Scribe\Attributes\Authenticated;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Unauthenticated;
use Knuckles\Scribe\Attributes\UrlParam;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Jobs\DeleteTempFile;

/**
 * @group 2.2. Programas
 */
class ProgramController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected ProgramService $programService,
    )
    {}

    /**
     */
    #[Route(
        uri: 'me',
        method: 'get',
        name: 'program.findAllMe',
        middleware: ['auth:sanctum'],
    )]
    public function findAllMe(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = ProgramData::validate($data, ProgramData::findByUnitId());
        $programQuery = ProgramData::from($validatedData);
        $programQuery->unit_id = $request->user()->unitId;
        $programs = $this->programService->findAll($programQuery);
        return response()->json(ProgramData::collect($programs));
    }

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'program.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = ProgramData::validate($data, ProgramData::findByUnitId());
        $programQuery = ProgramData::from($validatedData);
        $role = $request->user()->getRoleNames()->first();
        if ($role === Role::ESCUELA_ADMIN->value || $role === Role::ESCUELA_USER->value) {
            $programs = $this->programService->findAll($programQuery);
            return response()->json(ProgramData::collect($programs));
        }
        elseif ($role === Role::UNIDAD_ADMIN->value || $role === Role::UNIDAD_USER->value) {
            $programQuery->unit_id = $request->user()->unitId;
            $programs = $this->programService->findAll($programQuery);
            return response()->json(ProgramData::collect($programs));
        }
        else {
            return response()->json(collect());
        }
    }


    /**
     * @urlParam programId integer required The id of the program
     */
    #[UrlParam("programId", "integer", "ID de la unidad")]
    #[Route(
        uri: '{programId}',
        method: 'get',
        name: 'program.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('programId', constraint: '[0-9]+')]
    public function findById(int $programId): JsonResponse {
        $program = $this->programService->findById($programId);
        return response()->json(ProgramData::from($program));
    }

    /**
     * @bodyParam unit_id integer required ID of the unit. Example: 5
     * @bodyParam code string required Program code (2-4 characters). Example: "CS"
     * @bodyParam plan_year string required Plan year (exactly 4 digits). Example: "2024"
     * @bodyParam name string required Program name (automatically converted to uppercase). Example: "Computer Science"
     * @bodyParam grade_name string optional Grade name (automatically converted to uppercase). Example: "Bachelor"
     * @bodyParam grade_type string required Grade type. Enum: MAESTRIA,DOCTORADO. Example: "MAESTRIA"
     * @bodyParam type string required Program type. Enum: PRESENCIAL,VIRUTAL,HIBRIDO. Example: "PRESENCIAL"
     *
     * @response 201 {
     *   "id": 1,
     *   "code": "CS",
     *   "plan_year": "2024",
     *   "name": "COMPUTER SCIENCE",
     *   "grade_name": "BACHELOR",
     *   "grade_type": "MAESTRIA",
     *   "type": "REGULAR",
     *   "state": "DRAFT",
     *   "unit_id": 5,
     *   "created_at": "2024-05-20T12:00:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "code": ["The code must be between 2 and 4 characters."],
     *     "grade_type": ["The selected grade type is invalid."]
     *   }
     * }
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'program.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = ProgramData::validate($data, ProgramData::create());
        $programData = ProgramData::from($validatedData);
        $program = $this->programService->create($programData);
        return response()->json(ProgramData::from($program), 201);
    }

    /**
     *
     * @bodyParam code string optional Program code (2-4 characters). Example: "CS"
     * @bodyParam plan_year string optional Plan year (exactly 4 digits). Example: "2024"
     * @bodyParam name string optional Program name (automatically converted to uppercase). Example: "Computer Engineering"
     * @bodyParam grade_name string optional Grade name (automatically converted to uppercase). Example: "Master"
     * @bodyParam grade_type string optional Grade type. Enum: MAESTRIA,DOCTORADO. Example: "DOCTORADO"
     * @bodyParam type string optional Program type. Enum: REGULAR,SPECIAL. Example: "SPECIAL"
     *
     * @response 200 {
     *   "id": 1,
     *   "code": "CS",
     *   "plan_year": "2024",
     *   "name": "COMPUTER ENGINEERING",
     *   "grade_name": "MASTER",
     *   "grade_type": "DOCTORADO",
     *   "type": "SPECIAL",
     *   "state": "ACTIVE",
     *   "updated_at": "2024-05-21T09:30:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "unit_id": ["The unit id field is prohibited."],
     *     "plan_year": ["The plan year must be 4 characters."]
     *   }
     * }
     */
    #[Route(
        uri: '{programId}',
        method: 'patch',
        name: 'program.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('programId', constraint: '[0-9]+')]
    public function update(int $programId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = ProgramData::validate($data, ProgramData::update());
        $programData = ProgramData::from($validatedData);
        $program = $this->programService->update($programId, $programData);
        return response()->json(ProgramData::from($program));
    }

    /**
     * @urlParam programId integer required ID del programa
     */
    #[Route(
        uri: '{programId}',
        method: 'delete',
        name: 'program.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('programId', constraint: '[0-9]+')]
    public function delete(int $programId): JsonResponse {
        $this->programService->delete($programId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }

    /**
     * @bodyParam ids array<int> required Ids. Example: "[1,3,4]"
     */
    #[Route(
        uri: '/',
        method: 'delete',
        name: 'program.deleteMultiple',
        middleware: ['auth:sanctum'],
    )]
    #[Where('programId', constraint: '[0-9]+')]
    public function deleteMultiple(Request $request): JsonResponse {
        $data = $request->all();
        //$validatedData = ProgramData::validate($data, ProgramData::deleteRules());
        //$programData = ProgramData::from($validatedData);
        //$this->programService->deleteMultiple($programData);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }


    /**
     * @bodyParam file file required Archivo a subir (max. 5MB).
     */
    #[Route(
        uri: '{unitId}/import',
        method: 'post',
        name: 'program.import',
        middleware: ['auth:sanctum'],
    )]
    #[Where('unitId', constraint: '[0-9]+')]
    public function import(int $unitId, Request $request): JsonResponse {
        $request->validate(['file' => 'required|file']);
        /** @var UploadedFile $file */
        $file = $request->file('file');
        $tempFileName = 'temp/' . (string)Str::uuid7() . '.' . $file->extension();
        Storage::disk('public')->put($tempFileName, file_get_contents($file->getRealPath()));
        $url = asset(Storage::url($tempFileName));
        Excel::import(new ProgramsByUnitIdImport($unitId), $tempFileName, 'public');
        DeleteTempFile::dispatch($tempFileName)
            ->delay(now()->addMinutes(5));
        return response()->json([
            'url' => $url,
            'path' => $tempFileName,
        ], 201);
    }

    #[Route(
        uri: 'change-state/school/{programId}',
        method: 'patch',
        name: 'program.changeStateSchool',
        middleware: ['auth:sanctum'],
    )]
    #[Where('programId', constraint: '[0-9]+')]
    public function changeStateSchool(int $programId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = ProgramData::validate($data, ProgramData::changeState());
        $programData = ProgramData::from($validatedData);
        $program = $this->programService->changeStateSchool($programId, $programData);
        return response()->json(ProgramData::from($program));
    }

    #[Route(
        uri: 'change-state/unit/{programId}',
        method: 'patch',
        name: 'program.changeStateUnit',
        middleware: ['auth:sanctum'],
    )]
    #[Where('programId', constraint: '[0-9]+')]
    public function changeStateUnit(int $programId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = ProgramData::validate($data, ProgramData::changeState());
        $programData = ProgramData::from($validatedData);
        $program = $this->programService->changeStateUnit($programId, $programData);
        return response()->json(ProgramData::from($program));
    }
}
