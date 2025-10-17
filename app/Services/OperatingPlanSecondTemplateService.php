<?php

namespace App\Services;

use App\Http\Data\OperatingPlanSecondTemplateData;
use App\Schemes\OperatingPlanSecondTemplate;
use App\Services\OperatingPlanSecondTemplateService\InitService;
use Illuminate\Database\Eloquent\Collection;

class OperatingPlanSecondTemplateService
{
    public function __construct(
        protected OperatingPlanSecondTemplate $operatingPlanSecondTemplateRepository,
        protected InitService $initService,
    )
    {}

    public function createDefault(int $operatingPlanId): OperatingPlanSecondTemplate {
        $newOperatingPlanSecondTemplate = new OperatingPlanSecondTemplate();
        $newOperatingPlanSecondTemplate->operating_plan_id = $operatingPlanId;
        $newOperatingPlanSecondTemplate = $this->initService->generateInitialScheme($newOperatingPlanSecondTemplate);
        $newOperatingPlanSecondTemplate->save();
        return $newOperatingPlanSecondTemplate;
    }

    public function findAll(): Collection {
        return $this->operatingPlanSecondTemplateRepository->all();
    }

    public function findById(int $operatingPlanSecondTemplateId): OperatingPlanSecondTemplate {
        return $this->operatingPlanSecondTemplateRepository->query()->findOrFail($operatingPlanSecondTemplateId);
    }

    public function findByOperatingPlanId(int $operatingPlanId): OperatingPlanSecondTemplate {
        return $this->operatingPlanSecondTemplateRepository->query()->where('operating_plan_id', $operatingPlanId)->first();
    }

    public function create(OperatingPlanSecondTemplateData $operatingPlanSecondTemplateData): OperatingPlanSecondTemplate {
        return $this->operatingPlanSecondTemplateRepository->createOrRestore($operatingPlanSecondTemplateData->toArray());
    }

    public function update(int $operatingPlanSecondTemplateId, OperatingPlanSecondTemplateData $operatingPlanSecondTemplateData): OperatingPlanSecondTemplate {
        $operatingPlanSecondTemplate = $this->operatingPlanSecondTemplateRepository->query()->findOrFail($operatingPlanSecondTemplateId);
        $operatingPlanSecondTemplate->update($operatingPlanSecondTemplateData->all());
        return $operatingPlanSecondTemplate->fresh();
    }

    public function delete(int $operatingPlanSecondTemplateId): void {
        $operatingPlanSecondTemplate = $this->operatingPlanSecondTemplateRepository->query()->findOrFail($operatingPlanSecondTemplateId);
        $operatingPlanSecondTemplate->delete();
    }

    public function updateByOperatingPlanId(int $operatingPlanId, OperatingPlanSecondTemplateData $operatingPlanSecondTemplateData): OperatingPlanSecondTemplate {
        $operatingPlanSecondTemplate = $this->operatingPlanSecondTemplateRepository->query()->where('operating_plan_id', $operatingPlanId);
        $newOperatingPlanSecondTemplate = array_filter($operatingPlanSecondTemplateData->toArray(), fn ($v) => $v !== null);
        $operatingPlanSecondTemplate->update($newOperatingPlanSecondTemplate);
        return $operatingPlanSecondTemplate->first();
    }
}
