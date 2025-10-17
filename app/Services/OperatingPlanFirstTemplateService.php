<?php

namespace App\Services;

use App\Http\Data\OperatingPlanFirstTemplateData;
use App\Schemes\OperatingPlanFirstTemplate;
use App\Services\OperatingPlanFirstTemplateService\GenerateService;
use Illuminate\Database\Eloquent\Collection;
use App\Services\OperatingPlanFirstTemplateService\InitService;
use App\Services\OperatingPlanFirstTemplateService\OperatingPlanFirstTemplateGeneratePdf;
use App\Services\UtilsService\FileConverterService;

class OperatingPlanFirstTemplateService
{
    public function __construct(
        protected OperatingPlanFirstTemplate $operatingPlanFirstTemplateRepository,
        protected InitService $initService,
        protected GenerateService $generateService,
        protected FileConverterService $fileConverterService,
        protected OperatingPlanFirstTemplateGeneratePdf $operatingPlanFirstTemplateGeneratePdf,
    )
    {}

    public function createDefault(int $operatingPlanId): OperatingPlanFirstTemplate {
        $newOperatingPlanFirstTemplate = new OperatingPlanFirstTemplate();
        $newOperatingPlanFirstTemplate->operating_plan_id = $operatingPlanId;
        $newOperatingPlanFirstTemplate = $this->initService->generateInitialScheme($newOperatingPlanFirstTemplate);
        $newOperatingPlanFirstTemplate->save();
        return $newOperatingPlanFirstTemplate;
    }

    public function findAll(): Collection {
        return $this->operatingPlanFirstTemplateRepository->all();
    }

    public function findById(int $operatingPlanFirstTemplateId): OperatingPlanFirstTemplate {
        return $this->operatingPlanFirstTemplateRepository->query()->findOrFail($operatingPlanFirstTemplateId);
    }

    public function findByOperatingPlanId(int $operatingPlanId): OperatingPlanFirstTemplate {
        return $this->operatingPlanFirstTemplateRepository->query()->where('operating_plan_id', $operatingPlanId)->first();
    }

    public function create(OperatingPlanFirstTemplateData $operatingPlanFirstTemplateData): OperatingPlanFirstTemplate {
        return $this->operatingPlanFirstTemplateRepository->createOrRestore($operatingPlanFirstTemplateData->toArray());
    }

    public function update(int $operatingPlanFirstTemplateId, OperatingPlanFirstTemplateData $operatingPlanFirstTemplateData): OperatingPlanFirstTemplate {
        $operatingPlanFirstTemplate = $this->operatingPlanFirstTemplateRepository->query()->findOrFail($operatingPlanFirstTemplateId);
        $operatingPlanFirstTemplate->update($operatingPlanFirstTemplateData->all());
        return $operatingPlanFirstTemplate->fresh();
    }

    public function delete(int $operatingPlanFirstTemplateId): void {
        $operatingPlanFirstTemplate = $this->operatingPlanFirstTemplateRepository->query()->findOrFail($operatingPlanFirstTemplateId);
        $operatingPlanFirstTemplate->delete();
    }

    public function updateByOperatingPlanId(int $operatingPlanId, OperatingPlanFirstTemplateData $operatingPlanFirstTemplateData): OperatingPlanFirstTemplate {
        $operatingPlanFirstTemplate = $this->operatingPlanFirstTemplateRepository->query()->where('operating_plan_id', $operatingPlanId);
        $newOperatingPlanFirstTemplate = array_filter($operatingPlanFirstTemplateData->toArray(), fn ($v) => $v !== null);
        $operatingPlanFirstTemplate->update($newOperatingPlanFirstTemplate);
        return $operatingPlanFirstTemplate->first();
    }

    public function generateLatex(int $operatingPlanId)
    {
        $operatingPlanFirstTemplate = $this->operatingPlanFirstTemplateRepository->query()->where('operating_plan_id', $operatingPlanId)->first();
        $updateOperatingPlanFirstTemplate = $this->generateService->generateLatex($operatingPlanFirstTemplate);
        $newOperatingPlanFirstTemplate = array_filter($updateOperatingPlanFirstTemplate, fn ($v) => $v !== null);
        $operatingPlanFirstTemplate->update($newOperatingPlanFirstTemplate);
    }

    public function generatePdf(int $operatingPlanId)
    {
        $this->generateLatex($operatingPlanId);
        $findOperatingPlanFirstTemplate = $this->operatingPlanFirstTemplateRepository->query()->where('operating_plan_id', $operatingPlanId)->first();
        $data = $this->operatingPlanFirstTemplateGeneratePdf->generatePdf($findOperatingPlanFirstTemplate);
        $this->fileConverterService->generateFileLatex($data);
    }
}
