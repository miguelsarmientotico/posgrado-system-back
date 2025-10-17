<?php

namespace App\Http\Controllers;

use App\Http\Data\ProcessData;
use App\Services\ProcessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 3.1. Procesos
 */
class ProcessController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected ProcessService $processService,
    )
    {}

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'process.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $processs = $this->processService->findAll();
        return response()->json(ProcessData::collect($processs));
    }

    /**
     *
     * @urlParam processId integer required The id of the process
     */
    #[UrlParam("processId", "integer", "ID de la unidad")]
    #[Route(
        uri: '{processId}',
        method: 'get',
        name: 'process.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('processId', constraint: '[0-9]+')]
    public function findById(int $processId): JsonResponse {
        $process = $this->processService->findById($processId);
        return response()->json(ProcessData::from($process));
    }

    /**
     *
     * @bodyParam phase string required Process phase (max 255 chars). Example: "Admissions"
     * @bodyParam year string required Process year (exactly 4 chars). Example: "2024"
     * @bodyParam opening_date string required Opening date (YYYY-MM-DD, must be today or future). Example: "2024-06-01"
     * @bodyParam closing_date string required Closing date (YYYY-MM-DD, must be after opening_date). Example: "2024-06-30"
     * @bodyParam details string optional Additional process details. Example: "Undergraduate admissions cycle"
     *
     * @response 201 {
     *   "id": 1,
     *   "phase": "Admissions",
     *   "year": "2024",
     *   "opening_date": "2024-06-01",
     *   "closing_date": "2024-06-30",
     *   "details": "Undergraduate admissions cycle",
     *   "state": "draft",
     *   "created_at": "2024-05-20T12:00:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "year": ["The year must be 4 characters."],
     *     "closing_date": ["The closing date must be a date after opening date."]
     *   }
     * }
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'process.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = ProcessData::validate($data, ProcessData::create());
        $processData = ProcessData::from($validatedData);
        $process = $this->processService->create($processData);
        return response()->json(ProcessData::from($process), 201);
    }

    /**
     *
     * @bodyParam phase string optional Updated phase (max 255 chars). Example: "Enrollments"
     * @bodyParam year string optional Updated year (exactly 4 chars). Example: "2024"
     * @bodyParam opening_date string optional Updated opening date (YYYY-MM-DD, must be today or future). Example: "2024-06-05"
     * @bodyParam closing_date string optional Updated closing date (YYYY-MM-DD, must be after opening_date). Example: "2024-07-15"
     * @bodyParam details string optional Updated details. Example: "Updated admissions cycle"
     *
     * @response 200 {
     *   "id": 1,
     *   "phase": "Enrollments",
     *   "year": "2024",
     *   "opening_date": "2024-06-05",
     *   "closing_date": "2024-07-15",
     *   "details": "Updated admissions cycle",
     *   "state": "active",
     *   "updated_at": "2024-05-21T09:30:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "opening_date": ["The opening date must be a date after or equal to today."],
     *     "state": ["The state field is prohibited."]
     *   }
     * }
     */
    #[Route(
        uri: '{processId}',
        method: 'patch',
        name: 'process.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('processId', constraint: '[0-9]+')]
    public function update(int $processId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = ProcessData::validate($data, ProcessData::update());
        $processData = ProcessData::from($validatedData);
        $process = $this->processService->update($processId, $processData);
        return response()->json(ProcessData::from($process));
    }

    /**
     * @urlParam processId integer required ID del processa
     */
    #[Route(
        uri: '{processId}',
        method: 'delete',
        name: 'process.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('processId', constraint: '[0-9]+')]
    public function delete(int $processId): JsonResponse {
        $this->processService->delete($processId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}
