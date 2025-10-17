<?php

namespace App\Http\Controllers;

use App\Http\Data\ProcessUnitData;
use App\Services\ProcessUnitService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 3.2. Procesos-Unidades
 */
class ProcessUnitController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected ProcessUnitService $processUnitService,
    )
    {}

    /**
     */
    #[Route(
        uri: 'me/process/{processId}',
        method: 'get',
        name: 'processUnit.meByProcess',
        middleware: ['auth:sanctum'],
    )]
    #[Where('processId', constraint: '[0-9]+')]
    public function meByProcess(int $processId, Request $request): JsonResponse {
        $unitId = $request->user()->unitId;
        try {
            $processUnit = $this->processUnitService->findByProcessIdAndUnitId($processId, $unitId);
            return response()->json(ProcessUnitData::from($processUnit));
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'User not found',
                'status' => 404
            ], 404);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Internal server error',
                'status' => 500
            ], 500);
        }
    }

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'processUnit.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $processUnits = $this->processUnitService->findAll();
        return response()->json(ProcessUnitData::collect($processUnits));
    }

    /**
     * @urlParam processUnitId integer required The id of the processUnit
     */
    #[UrlParam("processUnitId", "integer", "ID de la unidad")]
    #[Route(
        uri: '{processUnitId}',
        method: 'get',
        name: 'processUnit.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('processUnitId', constraint: '[0-9]+')]
    public function findById(int $processUnitId): JsonResponse {
        $processUnit = $this->processUnitService->findById($processUnitId);
        return response()->json(ProcessUnitData::from($processUnit));
    }

    /**
     * @urlParam processUnitId integer required The id of the processUnit
     */
    #[Route(
        uri: 'process/{processId}',
        method: 'get',
        name: 'processUnit.findByProcessId',
        middleware: ['auth:sanctum'],
    )]
    #[Where('processId', constraint: '[0-9]+')]
    public function findByProcessId(int $processId): JsonResponse {
        $processUnit = $this->processUnitService->findByProcessId($processId);
        //dd($processUnit);
        return response()->json(ProcessUnitData::collect($processUnit));
    }

    /**
     *
     * @bodyParam process_id integer required ID of the process (must exist). Must be unique for the given unit_id. Example: 5
     * @bodyParam unit_id integer required ID of the unit (must exist). Example: 8
     *
     * @response 201 {
     *   "id": 1,
     *   "process_id": 5,
     *   "unit_id": 8,
     *   "state": "pending",
     *   "created_at": "2024-05-20T12:00:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "process_id": ["This process-unit combination already exists"],
     *     "unit_id": ["The selected unit does not exist"]
     *   }
     * }
     */
    #[Route(
        uri: 'me',
        method: 'post',
        name: 'processUnit.createMe',
        middleware: ['auth:sanctum'],
    )]
    public function createMe(Request $request): JsonResponse {
        $data = $request->all();
        $unitId = $request->user()->unitId;
        $validatedData = ProcessUnitData::validate($data, ProcessUnitData::createMe());
        $processUnitData = ProcessUnitData::from($validatedData);
        $processUnitData->unit_id = $unitId;
        $processUnit = $this->processUnitService->create($processUnitData);
        return response()->json(ProcessUnitData::from($processUnit), 201);
    }

    /**
     *
     * @bodyParam process_id integer required ID of the process (must exist). Must be unique for the given unit_id. Example: 5
     * @bodyParam unit_id integer required ID of the unit (must exist). Example: 8
     *
     * @response 201 {
     *   "id": 1,
     *   "process_id": 5,
     *   "unit_id": 8,
     *   "state": "pending",
     *   "created_at": "2024-05-20T12:00:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "process_id": ["This process-unit combination already exists"],
     *     "unit_id": ["The selected unit does not exist"]
     *   }
     * }
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'processUnit.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = ProcessUnitData::validate($data, ProcessUnitData::create());
        $processUnitData = ProcessUnitData::from($validatedData);
        $processUnit = $this->processUnitService->create($processUnitData);
        return response()->json(ProcessUnitData::from($processUnit), 201);
    }

    /**
     * @urlParam processUnitId integer required ID del processUnita
     */
    #[Route(
        uri: '{processUnitId}',
        method: 'delete',
        name: 'processUnit.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('processUnitId', constraint: '[0-9]+')]
    public function delete(int $processUnitId): JsonResponse {
        $this->processUnitService->delete($processUnitId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}
