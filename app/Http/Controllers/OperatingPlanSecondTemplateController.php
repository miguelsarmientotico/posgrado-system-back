<?php

namespace App\Http\Controllers;

use App\Http\Data\OperatingPlanSecondTemplateData;
use App\Schemes\OperatingPlanSecondTemplate;
use App\Services\OperatingPlanSecondTemplateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;

/**
 * @group 3.3.2 PlanDeFuncionamiento-PrimerFormulario
 */
class OperatingPlanSecondTemplateController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected OperatingPlanSecondTemplateService $operatingPlanSecondTemplateService,
    )
    {}

    #[Route(
        uri: '/',
        method: 'post',
        name: 'operatingPlanSecondTemplate.create',
    )]
    public function create(OperatingPlanSecondTemplateData $operatingPlanSecondTemplateData): JsonResponse
    {
        dd($operatingPlanSecondTemplateData);
        return response()->json(null);;
    }

    #[Route(
        uri: 'operating-plan/{operatingPlanId}',
        method: 'get',
        name: 'operatingPlanSecondTemplate.findByOperatingPlanId',
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function findByOperatingPlanId(int $operatingPlanId): JsonResponse
    {
        $operatingPlanSecondTemplate = $this->operatingPlanSecondTemplateService->findByOperatingPlanId($operatingPlanId);
        return response()->json(OperatingPlanSecondTemplateData::from($operatingPlanSecondTemplate));
    }

    #[Route(
        uri: 'operating-plan/{operatingPlanId}',
        method: 'patch',
        name: 'operatingPlanSecondTemplate.updateByOperatingPlanId',
    )]
    #[Where('operatingPlanId', constraint: '[0-9]+')]
    public function updateByOperatingPlanId(int $operatingPlanId, OperatingPlanSecondTemplateData $data): JsonResponse
    {
        $operatingPlanSecondTemplate = $this->operatingPlanSecondTemplateService->updateByOperatingPlanId($operatingPlanId, $data);
        return response()->json(OperatingPlanSecondTemplateData::from($operatingPlanSecondTemplate));
    }
}
