<?php

namespace App\Http\Controllers;

use App\Http\Data\UserOperatingPlanData;
use App\Services\UserOperatingPlanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 1.5. Usuario-PlanDeFuncionamiento
 */
class UserOperatingPlanController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected UserOperatingPlanService $userOperatingPlanService,
    )
    {}

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'userOperatingPlan.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $userOperatingPlans = $this->userOperatingPlanService->findAll();
        return response()->json(UserOperatingPlanData::collect($userOperatingPlans));
    }

    /**
     * @urlParam userOperatingPlanId integer required The id of the userOperatingPlan
     */
    #[UrlParam("userOperatingPlanId", "integer", "ID de la unidad")]
    #[Route(
        uri: '{userOperatingPlanId}',
        method: 'get',
        name: 'userOperatingPlan.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userOperatingPlanId', constraint: '[0-9]+')]
    public function findById(int $userOperatingPlanId): JsonResponse {
        $userOperatingPlan = $this->userOperatingPlanService->findById($userOperatingPlanId);
        return response()->json(UserOperatingPlanData::from($userOperatingPlan));
    }

    /**
     * @bodyParam code string required The userOperatingPlan code. Must be between 2 and 4 characters. Example: CODE
     * @bodyParam plan_year string required The userOperatingPlan's plan year. Must be exactly 4 characters. Example: 2025
     * @bodyParam name string required The name of the userOperatingPlan. Example: My Awesome UserOperatingPlan
     * @bodyParam grade_name string required The name of the grade. Example: Third Grade
     * @bodyParam grade_type MAESTRIA|DOCTORADO required The type of the grade. Must be one of the allowed values. Example: MAESTRIA
     * @bodyParam type string required The userOperatingPlan type. Must be one of the allowed values. Example: HIBRIDO
     * @bodyParam state string required The userOperatingPlan state. Must be one of the allowed values. Example: PENDIENTE
     * @bodyParam file_path string required The file path for the userOperatingPlan. Example: /path/to/my/file.pdf
     * @bodyParam observation string The userOperatingPlan's observation notes. Example: Needs a review.
     * @bodyParam unit_id integer required The ID of the associated unit. Example: 1
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'userOperatingPlan.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserOperatingPlanData::validate($data, UserOperatingPlanData::create());
        $userOperatingPlanData = UserOperatingPlanData::from($validatedData);
        $userOperatingPlan = $this->userOperatingPlanService->create($userOperatingPlanData);
        return response()->json(UserOperatingPlanData::from($userOperatingPlan), 201);
    }

    /**
     * @urlParam userOperatingPlanId integer required ID de la unidad
     * @bodyParam code string optional The userOperatingPlan code. Must be between 2 and 4 characters. Example: 'CODE'
     * @bodyParam plan_year string optional The userOperatingPlan's plan year. Must be exactly 4 characters. Example: '2025'
     * @bodyParam name string optional The name of the userOperatingPlan. Example: 'My Awesome UserOperatingPlan'
     * @bodyParam grade_name string optional The name of the grade. Example: 'Third Grade'
     * @bodyParam grade_type string optional The type of the grade. Must be one of the allowed values. Example: 'PRIMARY'
     * @bodyParam type string optional The userOperatingPlan type. Must be one of the allowed values. Example: 'ACADEMIC'
     * @bodyParam state string optional The userOperatingPlan state. Must be one of the allowed values. Example: 'DRAFT'
     * @bodyParam file_path string optional The file path for the userOperatingPlan. Example: '/path/to/my/file.pdf'
     * @bodyParam observation string The userOperatingPlan's observation notes. Example: 'Needs a review.'
     * @bodyParam unit_id integer optional The ID of the associated unit. Example: 1
     */
    #[Route(
        uri: '{userOperatingPlanId}',
        method: 'patch',
        name: 'userOperatingPlan.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userOperatingPlanId', constraint: '[0-9]+')]
    public function update(int $userOperatingPlanId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserOperatingPlanData::validate($data, UserOperatingPlanData::update());
        $userOperatingPlanData = UserOperatingPlanData::from($validatedData);
        $userOperatingPlan = $this->userOperatingPlanService->update($userOperatingPlanId, $userOperatingPlanData);
        return response()->json(UserOperatingPlanData::from($userOperatingPlan));
    }

    /**
     * @urlParam userOperatingPlanId integer required ID del userOperatingPlana
     */
    #[Route(
        uri: '{userOperatingPlanId}',
        method: 'delete',
        name: 'userOperatingPlan.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userOperatingPlanId', constraint: '[0-9]+')]
    public function delete(int $userOperatingPlanId): JsonResponse {
        $this->userOperatingPlanService->delete($userOperatingPlanId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}
