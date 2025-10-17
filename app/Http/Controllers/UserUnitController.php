<?php

namespace App\Http\Controllers;

use App\Http\Data\UserUnitData;
use App\Services\UserUnitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 1.3. UserUnits
 */
class UserUnitController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected UserUnitService $userUnitService,
    )
    {}

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'userUnit.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $userUnits = $this->userUnitService->findAll();
        return response()->json(UserUnitData::collect($userUnits));
    }

    /**
     * @urlParam userUnitId integer required The id of the userUnit
     */
    #[UrlParam("userUnitId", "integer", "ID de la unidad")]
    #[Route(
        uri: '{userUnitId}',
        method: 'get',
        name: 'userUnit.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userUnitId', constraint: '[0-9]+')]
    public function findById(int $userUnitId): JsonResponse {
        $userUnit = $this->userUnitService->findById($userUnitId);
        return response()->json(UserUnitData::from($userUnit));
    }

    /**
     * @bodyParam code string required The userUnit code. Must be between 2 and 4 characters. Example: CODE
     * @bodyParam plan_year string required The userUnit's plan year. Must be exactly 4 characters. Example: 2025
     * @bodyParam name string required The name of the userUnit. Example: My Awesome UserUnit
     * @bodyParam grade_name string required The name of the grade. Example: Third Grade
     * @bodyParam grade_type MAESTRIA|DOCTORADO required The type of the grade. Must be one of the allowed values. Example: MAESTRIA
     * @bodyParam type string required The userUnit type. Must be one of the allowed values. Example: HIBRIDO
     * @bodyParam state string required The userUnit state. Must be one of the allowed values. Example: PENDIENTE
     * @bodyParam file_path string required The file path for the userUnit. Example: /path/to/my/file.pdf
     * @bodyParam observation string The userUnit's observation notes. Example: Needs a review.
     * @bodyParam unit_id integer required The ID of the associated unit. Example: 1
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'userUnit.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserUnitData::validate($data, UserUnitData::create());
        $userUnitData = UserUnitData::from($validatedData);
        $userUnit = $this->userUnitService->create($userUnitData);
        return response()->json(UserUnitData::from($userUnit), 201);
    }

    /**
     * @urlParam userUnitId integer required ID de la unidad
     * @bodyParam code string optional The userUnit code. Must be between 2 and 4 characters. Example: 'CODE'
     * @bodyParam plan_year string optional The userUnit's plan year. Must be exactly 4 characters. Example: '2025'
     * @bodyParam name string optional The name of the userUnit. Example: 'My Awesome UserUnit'
     * @bodyParam grade_name string optional The name of the grade. Example: 'Third Grade'
     * @bodyParam grade_type string optional The type of the grade. Must be one of the allowed values. Example: 'PRIMARY'
     * @bodyParam type string optional The userUnit type. Must be one of the allowed values. Example: 'ACADEMIC'
     * @bodyParam state string optional The userUnit state. Must be one of the allowed values. Example: 'DRAFT'
     * @bodyParam file_path string optional The file path for the userUnit. Example: '/path/to/my/file.pdf'
     * @bodyParam observation string The userUnit's observation notes. Example: 'Needs a review.'
     * @bodyParam unit_id integer optional The ID of the associated unit. Example: 1
     */
    #[Route(
        uri: '{userUnitId}',
        method: 'patch',
        name: 'userUnit.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userUnitId', constraint: '[0-9]+')]
    public function update(int $userUnitId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserUnitData::validate($data, UserUnitData::update());
        $userUnitData = UserUnitData::from($validatedData);
        $userUnit = $this->userUnitService->update($userUnitId, $userUnitData);
        return response()->json(UserUnitData::from($userUnit));
    }

    /**
     * @urlParam userUnitId integer required ID del userUnita
     */
    #[Route(
        uri: '{userUnitId}',
        method: 'delete',
        name: 'userUnit.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userUnitId', constraint: '[0-9]+')]
    public function delete(int $userUnitId): JsonResponse {
        $this->userUnitService->delete($userUnitId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}
