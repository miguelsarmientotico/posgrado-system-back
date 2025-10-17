<?php

namespace App\Http\Controllers;

use App\Http\Data\OperatingPlanCourseData;
use App\Services\OperatingPlanCourseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Knuckles\Scribe\Attributes\UrlParam;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 3.4. Plan de Funcionamiento - Curso
 */
class OperatingPlanCourseController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected OperatingPlanCourseService $operatingPlanCourseService,
    )
    {}

    /**
     */
    #[Route(
        uri: 'operating-plan/{operatingPlanId}',
        method: 'get',
        name: 'operatingPlanCourse.findByOperatingPlanId',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function findByOperatingPlanId(int $operatingPlanId): JsonResponse {
        $operatingPlanCourses = $this->operatingPlanCourseService->findByOperatingPlanId($operatingPlanId);
        return response()->json(OperatingPlanCourseData::collect($operatingPlanCourses));
    }

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'operatingPlanCourse.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $operatingPlanCourses = $this->operatingPlanCourseService->findAll();
        return response()->json(OperatingPlanCourseData::collect($operatingPlanCourses));
    }

    /**
     * @urlParam operatingPlanCourseId integer required The id of the operatingPlanCourse
     */
    #[UrlParam("operatingPlanCourseId", "integer", "ID de la unidad")]
    #[Route(
        uri: '{operatingPlanCourseId}',
        method: 'get',
        name: 'operatingPlanCourse.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanCourseId', constraint: '[0-9]+')]
    public function findById(int $operatingPlanCourseId): JsonResponse {
        $operatingPlanCourse = $this->operatingPlanCourseService->findById($operatingPlanCourseId);
        return response()->json(OperatingPlanCourseData::from($operatingPlanCourse));
    }

    /**
     *
     * @bodyParam operating_plan_id integer required ID of the operating plan (must exist). Example: 5
     * @bodyParam course_id integer required ID of the course (must exist). Example: 8
     * @bodyParam in_person_hours integer required In-person hours (10-100). Example: 40
     * @bodyParam remote_hours integer required Remote hours (10-100). Example: 20
     *
     * @response 201 {
     *   "id": 1,
     *   "operating_plan_id": 5,
     *   "course_id": 8,
     *   "in_person_hours": 40,
     *   "remote_hours": 20,
     *   "created_at": "2023-05-20T12:00:00Z",
     *   "updated_at": "2023-05-20T12:00:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "course_id": ["The selected course does not exist"],
     *     "in_person_hours": ["In-person hours must be between 10 and 100"]
     *   }
     * }
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'operatingPlanCourse.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = OperatingPlanCourseData::validate($data, OperatingPlanCourseData::create());
        $operatingPlanCourseData = OperatingPlanCourseData::from($validatedData);
        $operatingPlanCourse = $this->operatingPlanCourseService->create($operatingPlanCourseData);
        return response()->json(OperatingPlanCourseData::from($operatingPlanCourse), 201);
    }

    /**
     *
     * @bodyParam in_person_hours integer optional Updated in-person hours (10-100). Example: 45
     * @bodyParam remote_hours integer optional Updated remote hours (10-100). Example: 25
     *
     * @response 200 {
     *   "id": 1,
     *   "operating_plan_id": 5,
     *   "course_id": 8,
     *   "in_person_hours": 45,
     *   "remote_hours": 25,
     *   "created_at": "2023-05-20T12:00:00Z",
     *   "updated_at": "2023-05-20T12:30:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "operating_plan_id": ["The operating plan id field is prohibited"],
     *     "remote_hours": ["Remote hours must be between 10 and 100"]
     *   }
     * }
     */
    #[Route(
        uri: '{operatingPlanCourseId}',
        method: 'patch',
        name: 'operatingPlanCourse.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanCourseId', constraint: '[0-9]+')]
    public function update(int $operatingPlanCourseId, Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = OperatingPlanCourseData::validate($data, OperatingPlanCourseData::update());
        $operatingPlanCourseData = OperatingPlanCourseData::from($validatedData);
        $operatingPlanCourse = $this->operatingPlanCourseService->update($operatingPlanCourseId, $operatingPlanCourseData);
        return response()->json(OperatingPlanCourseData::from($operatingPlanCourse));
    }

    #[Route(
        uri: 'operating-plan/{operatingPlanId}/update',
        method: 'get',
        name: 'operatingPlanCourse.updateDefault',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function updateDefault(int $operatingPlanId): JsonResponse {
        $this->operatingPlanCourseService->updateDefault($operatingPlanId);
        $operatingPlanCourses = $this->operatingPlanCourseService->findByOperatingPlanId($operatingPlanId);
        return response()->json(OperatingPlanCourseData::collect($operatingPlanCourses));
    }

    /**
     * @urlParam operatingPlanCourseId integer required ID del operatingPlanCoursea
     */
    #[Route(
        uri: '{operatingPlanCourseId}',
        method: 'delete',
        name: 'operatingPlanCourse.delete',
        middleware: ['auth:sanctum'],
    )]
    #[Where('operatingPlanCourseId', constraint: '[0-9]+')]
    public function delete(int $operatingPlanCourseId): JsonResponse {
        $this->operatingPlanCourseService->delete($operatingPlanCourseId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }
}
