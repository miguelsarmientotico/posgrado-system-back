<?php

namespace App\Http\Controllers;

use App\Http\Data\AdmissionProcessData;
use App\Services\AdmissionProcessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 5.1. Procesos de Admision
 */
class AdmissionProcessController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected AdmissionProcessService $admissionProcessService,
    )
    {}

    /**
     */
    #[Route(
        middleware: ['auth:sanctum'],
        uri: '/',
        method: 'get',
        name: 'admissionProcess.findAll',
    )]
    public function findAll(): JsonResponse {
        $admissionProcesss = $this->admissionProcessService->findAll();
        return response()->json(AdmissionProcessData::collect($admissionProcesss));
    }

    /**
     * @urlParam admissionProcessId integer required The id of the admissionProcess
     */
    #[UrlParam("admissionProcessId", "integer", "ID de la unidad")]
    #[Route(
        middleware: ['auth:sanctum'],
        uri: '{admissionProcessId}',
        method: 'get',
        name: 'admissionProcess.findById',
    )]
    #[Where('admissionProcessId', constraint: '[0-9]+')]
    public function findById(int $admissionProcessId): JsonResponse {
        $admissionProcess = $this->admissionProcessService->findById($admissionProcessId);
        return response()->json(AdmissionProcessData::from($admissionProcess));
    }

    /**
     * @bodyParam exam_date string required Fecha del examen (formato: YYYY-MM-DD). Example: 2024-05-20
     * @bodyParam detail string optional Detalles adicionales del proceso. Example: "Examen de admisión para ingeniería"
     * @bodyParam process_id integer required ID del proceso asociado. Example: 1
     *
     * @response 201 { "id": 1, "exam_date": "2024-05-20", "detail": "Detalle ejemplo", "process_id": 1 }
     * @response 422 { "message": "Error de validación", "errors": { "exam_date": ["El campo es obligatorio"] }
     */
    #[Route(
        middleware: ['auth:sanctum'],
        uri: '/',
        method: 'post',
        name: 'admissionProcess.create',
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = AdmissionProcessData::validate($data, AdmissionProcessData::create());
        $admissionProcessData = AdmissionProcessData::from($validatedData);
        $admissionProcess = $this->admissionProcessService->create($admissionProcessData);
        return response()->json(AdmissionProcessData::from($admissionProcess), 201);
    }

    /**
     * @urlParam admissionProcessId integer required ID de la unidad
     *
     * @bodyParam exam_date string optional Nueva fecha del examen (formato: YYYY-MM-DD). Example: 2024-06-10
     * @bodyParam detail string optional Detalles actualizados. Example: "Nueva descripción"
     *
     * @response 200 { "id": 1, "exam_date": "2024-06-10", "detail": "Nueva descripción", "process_id": 1 }
     * @response 422 {
     *    "message": "Error de validación",
     *    "errors": {
     *        "process_id": ["El campo process_id está prohibido"]
     *    }
     * }
     */
    #[Route(
        uri: '{admissionProcessId}',
        method: 'patch',
        name: 'admissionProcess.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('admissionProcessId', constraint: '[0-9]+')]
    public function update(int $admissionProcessId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = AdmissionProcessData::validate($data, AdmissionProcessData::update());
        $admissionProcessData = AdmissionProcessData::from($validatedData);
        $admissionProcess = $this->admissionProcessService->update($admissionProcessId, $admissionProcessData);
        return response()->json(AdmissionProcessData::from($admissionProcess));
    }

    /**
     * @urlParam admissionProcessId integer required ID del admissionProcessa
     */
    #[Route(
        uri: '{admissionProcessId}',
        method: 'delete',
        name: 'admissionProcess.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('admissionProcessId', constraint: '[0-9]+')]
    public function delete(int $admissionProcessId): JsonResponse {
        $this->admissionProcessService->delete($admissionProcessId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}
