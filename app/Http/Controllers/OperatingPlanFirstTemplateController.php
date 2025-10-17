<?php

namespace App\Http\Controllers;

use App\Http\Data\OperatingPlanFirstTemplateData;
use App\Schemes\OperatingPlanFirstTemplate;
use App\Services\OperatingPlanFirstTemplateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 3.3.1 PlanDeFuncionamiento-PrimerFormulario
 */
class OperatingPlanFirstTemplateController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected OperatingPlanFirstTemplateService $operatingPlanFirstTemplateService,
    )
    {}

    #[Route(
        uri: '/',
        method: 'post',
        name: 'operatingPlanFirstTemplate.create',
    )]
    public function create(OperatingPlanFirstTemplateData $operatingPlanFirstTemplateData): JsonResponse
    {
        dd($operatingPlanFirstTemplateData);
        return response()->json(null);;
    }

    #[Route(
        uri: 'operating-plan/{operatingPlanId}',
        method: 'get',
        name: 'operatingPlanFirstTemplate.findByOperatingPlanId',
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function findByOperatingPlanId(int $operatingPlanId): JsonResponse
    {
        $operatingPlanFirstTemplate = $this->operatingPlanFirstTemplateService->findByOperatingPlanId($operatingPlanId);
        return response()->json(OperatingPlanFirstTemplateData::from($operatingPlanFirstTemplate));
    }

    #[Route(
        uri: 'operating-plan/{operatingPlanId}',
        method: 'patch',
        name: 'operatingPlanFirstTemplate.updateByOperatingPlanId',
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function updateByOperatingPlanId(int $operatingPlanId, OperatingPlanFirstTemplateData $data): JsonResponse
    {
        $operatingPlanFirstTemplate = $this->operatingPlanFirstTemplateService->updateByOperatingPlanId($operatingPlanId, $data);
        return response()->json(OperatingPlanFirstTemplateData::from($operatingPlanFirstTemplate));
    }

    #[Route(
        uri: 'operating-plan/{operatingPlanId}/download',
        method: 'get',
        name: 'operatingPlanFirstTemplate.downloadByOperatingPlanId',
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function downloadByOperatingPlanId(int $operatingPlanId): JsonResponse
    {
        $operatingPlanFirstTemplate = $this->operatingPlanFirstTemplateService->generatePdf($operatingPlanId);
        return response()->json(OperatingPlanFirstTemplateData::from($operatingPlanFirstTemplate));
    }
}
