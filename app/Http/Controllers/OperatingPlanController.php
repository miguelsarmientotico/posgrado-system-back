<?php

namespace App\Http\Controllers;

use App\Http\Data\OperatingPlanData;
use App\Services\OperatingPlanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 3.3. Plan de Funcionamiento
 */
class OperatingPlanController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected OperatingPlanService $operatingPlanService,
    )
    {}

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'operatingPlan.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $operatingPlans = $this->operatingPlanService->findAll();
        return response()->json(OperatingPlanData::collect($operatingPlans));
    }

    /**
     * @urlParam operatingPlanId integer required The id of the operatingPlan
     */
    #[UrlParam("operatingPlanId", "integer", "ID de la unidad")]
    #[Route(
        uri: '{operatingPlanId}',
        method: 'get',
        name: 'operatingPlan.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function findById(int $operatingPlanId): JsonResponse {
        $operatingPlan = $this->operatingPlanService->findById($operatingPlanId);
        return response()->json(OperatingPlanData::from($operatingPlan));
    }

    /**
     * @urlParam operatingPlanId integer required The id of the operatingPlan
     */
    #[Route(
        uri: 'process-unit/{processUnitId}',
        method: 'get',
        name: 'operatingPlan.findByProcessUnitId',
        middleware: ['auth:sanctum'],
    )]
    #[Where('processUnitId', constraint: '[0-9]+')]
    public function findByProcessUnitId(int $processUnitId): JsonResponse {
        $operatingPlan = $this->operatingPlanService->findByProcessUnitId($processUnitId);
        return response()->json(OperatingPlanData::collect($operatingPlan));
    }

    /**
     *
     * @bodyParam process_unit_id integer required ID of the process unit (must exist). Example: 5
     * @bodyParam program_id integer optional ID of the program (must exist). Example: 8
     * @bodyParam details string optional Additional plan details. Example: "Summer 2024 plan"
     *
     * @response 201 {
     *   "id": 1,
     *   "process_unit_id": 5,
     *   "program_id": 8,
     *   "details": "Summer 2024 plan",
     *   "state": "draft",
     *   "update_state": "pending",
     *   "created_at": "2024-05-20T12:00:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "process_unit_id": ["The selected process unit does not exist"]
     *   }
     * }
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'operatingPlan.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = OperatingPlanData::validate($data, OperatingPlanData::create());
        $operatingPlanData = OperatingPlanData::from($validatedData);
        $operatingPlan = $this->operatingPlanService->create($operatingPlanData);
        return response()->json(OperatingPlanData::from($operatingPlan), 201);
    }

    /**
     *
     * @bodyParam process_unit_id integer required ID of the process unit (must exist). Example: 5
     * @bodyParam program_id integer optional ID of the program (must exist). Example: 10
     * @bodyParam details string optional Updated plan details. Example: "Updated summer plan"
     *
     * @response 200 {
     *   "id": 1,
     *   "process_unit_id": 5,
     *   "program_id": 10,
     *   "details": "Updated summer plan",
     *   "state": "approved",
     *   "update_state": "completed",
     *   "updated_at": "2024-05-21T09:30:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "program_id": ["The selected program does not exist"]
     *   }
     * }
     */
    #[Route(
        uri: '{operatingPlanId}',
        method: 'patch',
        name: 'operatingPlan.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function update(int $operatingPlanId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = OperatingPlanData::validate($data, OperatingPlanData::update());
        $operatingPlanData = OperatingPlanData::from($validatedData);
        $operatingPlan = $this->operatingPlanService->update($operatingPlanId, $operatingPlanData);
        return response()->json(OperatingPlanData::from($operatingPlan));
    }

    /**
     * @urlParam operatingPlanId integer required ID del operatingPlana
     */
    #[Route(
        uri: '{operatingPlanId}',
        method: 'delete',
        name: 'operatingPlan.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function delete(int $operatingPlanId): JsonResponse {
        $this->operatingPlanService->delete($operatingPlanId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }

    #[Route(
        uri: 'change-state/school/{operatingPlanId}',
        method: 'patch',
        name: 'operatingPlan.changeStateSchool',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function changeStateSchool(int $operatingPlanId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = OperatingPlanData::validate($data, OperatingPlanData::changeState());
        $operatingPlanData = OperatingPlanData::from($validatedData);
        $operatingPlan = $this->operatingPlanService->changeStateSchool($operatingPlanId, $operatingPlanData);
        return response()->json(OperatingPlanData::from($operatingPlan));
    }

    #[Route(
        uri: 'change-state/unit/{operatingPlanId}',
        method: 'patch',
        name: 'operatingPlan.changeStateUnit',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function changeStateUnit(int $operatingPlanId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = OperatingPlanData::validate($data, OperatingPlanData::changeState());
        $operatingPlanData = OperatingPlanData::from($validatedData);
        $operatingPlan = $this->operatingPlanService->changeStateUnit($operatingPlanId, $operatingPlanData);
        return response()->json(OperatingPlanData::from($operatingPlan));
    }
}
