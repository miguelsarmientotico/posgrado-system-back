<?php

namespace App\Http\Controllers;

use App\Http\Data\IncomingData;
use App\Services\IncomingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 5.2. Ingresantes
 */
class IncomingController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected IncomingService $incomingService,
    )
    {}

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'incoming.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $incomings = $this->incomingService->findAll();
        return response()->json(IncomingData::collect($incomings));
    }

    /**
     * @unauthenticated
     * @urlParam incomingId integer required The id of the incoming
     */
    #[UrlParam("incomingId", "integer", "ID de la unidad")]
    #[Route(
        uri: '{incomingId}',
        method: 'get',
        name: 'incoming.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('incomingId', constraint: '[0-9]+')]
    public function findById(int $incomingId): JsonResponse {
        $incoming = $this->incomingService->findById($incomingId);
        return response()->json(IncomingData::from($incoming));
    }

    /**
     *
     * @bodyParam first_name string required User's first name. Example: "Pepe"
     * @bodyParam paternal_last_name string required User's paternal last name. Example: "Perez"
     * @bodyParam maternal_last_name string required User's maternal last name. Example: "Gomez"
     * @bodyParam operating_plan_id integer required ID of the operating plan. Example: 5
     *
     * @response 201 {
     *   "id": 1,
     *   "first_name": "Juan",
     *   "paternal_last_name": "Perez",
     *   "maternal_last_name": "Gomez",
     *   "operating_plan_id": 5,
     *   "created_at": "2023-05-20T12:00:00Z",
     *   "updated_at": "2023-05-20T12:00:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "paternal_last_name": ["The paternal last name field is required."],
     *     "operating_plan_id": ["The operating plan id field is required."]
     *   }
     * }
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'incoming.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = IncomingData::validate($data, IncomingData::create());
        $incomingData = IncomingData::from($validatedData);
        $incoming = $this->incomingService->create($incomingData);
        return response()->json(IncomingData::from($incoming), 201);
    }

    /**
     *
     * @urlParam incomingId integer required ID de la unidad
     *
     * @bodyParam first_name string optional User's first name. Example: "Carlos"
     * @bodyParam paternal_last_name string optional User's paternal last name. Example: "Lopez"
     * @bodyParam maternal_last_name string optional User's maternal last name. Example: "Sanchez"
     *
     * @response 200 {
     *   "id": 1,
     *   "first_name": "Carlos",
     *   "paternal_last_name": "Lopez",
     *   "maternal_last_name": "Sanchez",
     *   "operating_plan_id": 5,
     *   "created_at": "2023-05-20T12:00:00Z",
     *   "updated_at": "2023-05-20T12:30:00Z"
     * }
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "operating_plan_id": ["The operating plan id field is prohibited."]
     *   }
     * }
     */
    #[Route(
        uri: '{incomingId}',
        method: 'patch',
        name: 'incoming.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('incomingId', constraint: '[0-9]+')]
    public function update(int $incomingId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = IncomingData::validate($data, IncomingData::update());
        $incomingData = IncomingData::from($validatedData);
        $incoming = $this->incomingService->update($incomingId, $incomingData);
        return response()->json(IncomingData::from($incoming));
    }

    /**
     * @urlParam incomingId integer required ID del incominga
     */
    #[Route(
        uri: '{incomingId}',
        method: 'delete',
        name: 'incoming.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('incomingId', constraint: '[0-9]+')]
    public function delete(int $incomingId): JsonResponse {
        $this->incomingService->delete($incomingId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}
