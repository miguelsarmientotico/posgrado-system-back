<?php

namespace App\Http\Controllers;

use App\Http\Data\UserProgramData;
use App\Services\UserProgramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 1.4. Usuario-Programas
 */
class UserProgramController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected UserProgramService $userProgramService,
    )
    {}

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'userProgram.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $userPrograms = $this->userProgramService->findAll();
        return response()->json(UserProgramData::collect($userPrograms));
    }

    /**
     * @urlParam userProgramId integer required The id of the userProgram
     */
    #[UrlParam("userProgramId", "integer", "ID de la unidad")]
    #[Route(
        uri: '{userProgramId}',
        method: 'get',
        name: 'userProgram.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userProgramId', constraint: '[0-9]+')]
    public function findById(int $userProgramId): JsonResponse {
        $userProgram = $this->userProgramService->findById($userProgramId);
        return response()->json(UserProgramData::from($userProgram));
    }

    /**
     * @bodyParam code string required The userProgram code. Must be between 2 and 4 characters. Example: CODE
     * @bodyParam plan_year string required The userProgram's plan year. Must be exactly 4 characters. Example: 2025
     * @bodyParam name string required The name of the userProgram. Example: My Awesome UserProgram
     * @bodyParam grade_name string required The name of the grade. Example: Third Grade
     * @bodyParam grade_type MAESTRIA|DOCTORADO required The type of the grade. Must be one of the allowed values. Example: MAESTRIA
     * @bodyParam type string required The userProgram type. Must be one of the allowed values. Example: HIBRIDO
     * @bodyParam state string required The userProgram state. Must be one of the allowed values. Example: PENDIENTE
     * @bodyParam file_path string required The file path for the userProgram. Example: /path/to/my/file.pdf
     * @bodyParam observation string The userProgram's observation notes. Example: Needs a review.
     * @bodyParam unit_id integer required The ID of the associated unit. Example: 1
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'userProgram.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserProgramData::validate($data, UserProgramData::create());
        $userProgramData = UserProgramData::from($validatedData);
        $userProgram = $this->userProgramService->create($userProgramData);
        return response()->json(UserProgramData::from($userProgram), 201);
    }

    /**
     * @urlParam userProgramId integer required ID de la unidad
     * @bodyParam code string optional The userProgram code. Must be between 2 and 4 characters. Example: 'CODE'
     * @bodyParam plan_year string optional The userProgram's plan year. Must be exactly 4 characters. Example: '2025'
     * @bodyParam name string optional The name of the userProgram. Example: 'My Awesome UserProgram'
     * @bodyParam grade_name string optional The name of the grade. Example: 'Third Grade'
     * @bodyParam grade_type string optional The type of the grade. Must be one of the allowed values. Example: 'PRIMARY'
     * @bodyParam type string optional The userProgram type. Must be one of the allowed values. Example: 'ACADEMIC'
     * @bodyParam state string optional The userProgram state. Must be one of the allowed values. Example: 'DRAFT'
     * @bodyParam file_path string optional The file path for the userProgram. Example: '/path/to/my/file.pdf'
     * @bodyParam observation string The userProgram's observation notes. Example: 'Needs a review.'
     * @bodyParam unit_id integer optional The ID of the associated unit. Example: 1
     */
    #[Route(
        uri: '{userProgramId}',
        method: 'patch',
        name: 'userProgram.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userProgramId', constraint: '[0-9]+')]
    public function update(int $userProgramId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserProgramData::validate($data, UserProgramData::update());
        $userProgramData = UserProgramData::from($validatedData);
        $userProgram = $this->userProgramService->update($userProgramId, $userProgramData);
        return response()->json(UserProgramData::from($userProgram));
    }

    /**
     * @urlParam userProgramId integer required ID del userPrograma
     */
    #[Route(
        uri: '{userProgramId}',
        method: 'delete',
        name: 'userProgram.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userProgramId', constraint: '[0-9]+')]
    public function delete(int $userProgramId): JsonResponse {
        $this->userProgramService->delete($userProgramId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}
