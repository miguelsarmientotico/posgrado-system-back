<?php

namespace App\Services;

use App\Enums\OperatingPlan\OperatingPlanState;
use App\Http\Data\OperatingPlanData;
use App\Models\OperatingPlan;
use App\Models\OperatingPlanCourse;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;

class OperatingPlanService
{
    public function __construct(
        protected OperatingPlan $operatingPlanRepository,
        protected OperatingPlanCourseService $operatingPlanCourseService,
        protected OperatingPlanFirstTemplateService $operatingPlanFirstTemplateService,
        protected OperatingPlanSecondTemplateService $operatingPlanSecondTemplateService,
    )
    {}

    public function findAll(): Collection {
        return $this->operatingPlanRepository->all();
    }

    public function findById(int $operatingPlanId): OperatingPlan {
        return $this->operatingPlanRepository->query()->findOrFail($operatingPlanId);
    }

    public function findByProcessUnitId(int $processUnitId): Collection {
        return $this->operatingPlanRepository->query()
            ->with('program')
            ->where('process_unit_id', $processUnitId)
            ->get();
    }

    public function create(OperatingPlanData $operatingPlanData): OperatingPlan {
        $processUnitId = $operatingPlanData->process_unit_id;
        $programId = $operatingPlanData->program_id;
        $details = $operatingPlanData->details;
        $this->validateProcessUnitIdProgramIdUnique($processUnitId, $programId, $details);
        $newOperatingPlan = array_filter($operatingPlanData->toArray(), fn ($v) => $v !== null);
        $newOperatingPlan = $this->operatingPlanRepository->createOrRestore($newOperatingPlan);
        $this->operatingPlanCourseService->createDefault($newOperatingPlan->id);
        $this->operatingPlanFirstTemplateService->createDefault($newOperatingPlan->id);
        $this->operatingPlanSecondTemplateService->createDefault($newOperatingPlan->id);
        return $newOperatingPlan;
    }

    public function update(int $operatingPlanId, OperatingPlanData $operatingPlanData): OperatingPlan {
        $processUnitId = $operatingPlanData->process_unit_id;
        $programId = $operatingPlanData->program_id;
        $details = $operatingPlanData->details;
        $this->validateProcessUnitIdProgramIdUnique($processUnitId, $programId, $details);
        $operatingPlan = $this->operatingPlanRepository->query()->findOrFail($operatingPlanId);
        $operatingPlan->update($operatingPlanData->all());
        return $operatingPlan->fresh();
    }

    public function delete(int $operatingPlanId): void {
        $operatingPlan = $this->operatingPlanRepository->query()->findOrFail($operatingPlanId);
        $operatingPlan->delete();
    }

    protected function validateProcessUnitIdProgramIdUnique(int $processUnitId, ?int $programId, ?string $details) {
        if(is_null($programId) && is_null($details)) {
            throw ValidationException::withMessages([
                'message' => 'Ambos valores no pueden ser nulos'
            ]);
        }
        elseif(is_null($programId)){
            $exists = $this->operatingPlanRepository->query()
                ->where('process_unit_id', $processUnitId)
                ->where('details', $details)
                ->exists();
            if ($exists) {
                throw ValidationException::withMessages([
                    'message' => 'Ya existe el mismo detalle'
                ]);
            }
            else {
                return;
            }
        }
        elseif(is_null($processUnitId)) {
            $exists = $this->operatingPlanRepository->query()
                ->where('process_unit_id', $processUnitId)
                ->where('program_id', $programId)
                ->exists();
            if ($exists) {
                throw ValidationException::withMessages([
                    'message' => 'Ya existe el mismo programa'
                ]);
            }
            else {
                return;
            }
        }
        else {
            $exists = $this->operatingPlanRepository->query()
                ->where('process_unit_id', $processUnitId)
                ->where('program_id', $programId)
                ->exists();
            if ($exists) {
                throw ValidationException::withMessages([
                    'message' => 'Ya existe el mismo programa'
                ]);
            }
            else {
                return;
            }
        }
    }

    public function changeStateSchool(int $operatingPlanId, OperatingPlanData $operatingPlanData): OperatingPlan {
        /** @var OperatingPlan $operatingPlan */
        $operatingPlan = $this->operatingPlanRepository->query()->findOrFail($operatingPlanId);
        $state = $operatingPlan->state;
        $dataState = $operatingPlanData->state;
        if($dataState === OperatingPlanState::APROBADO ) {
            if(
                $state === OperatingPlanState::CORREGIDO ||
                $state === OperatingPlanState::EN_REVISION
            ) {
                $operatingPlan->state = OperatingPlanState::APROBADO;
            }
        }
        //elseif($dataState === OperatingPlanState::INACTIVO ) {
            //if($state === OperatingPlanState::APROBADO) {
                //$operatingPlan->state = OperatingPlanState::INACTIVO;
            //}
        //}
        elseif($dataState === OperatingPlanState::OBSERVADO ) {
            if(
                $state === OperatingPlanState::EN_REVISION ||
                $state === OperatingPlanState::CORREGIDO
            ) {
                $operatingPlan->state = OperatingPlanState::OBSERVADO;
                $operatingPlan->observation = $operatingPlanData->observation;
            }
        }
        elseif($dataState === OperatingPlanState::RECHAZADO ) {
            if(
                $state === OperatingPlanState::EN_REVISION ||
                $state === OperatingPlanState::CORREGIDO
            ) {
                $operatingPlan->state = OperatingPlanState::RECHAZADO;
            }
        }
        $operatingPlan->save();
        return $operatingPlan->fresh();
    }

    public function changeStateUnit(int $operatingPlanId, OperatingPlanData $operatingPlanData): OperatingPlan {
        /** @var OperatingPlan $operatingPlan */
        $operatingPlan = $this->operatingPlanRepository->query()->findOrFail($operatingPlanId);
        $state = $operatingPlan->state;
        $dataState = $operatingPlanData->state;
        if($dataState === OperatingPlanState::EN_REVISION ) {
            if(
                $state === OperatingPlanState::PENDIENTE
            ) {
                $operatingPlan->state = OperatingPlanState::EN_REVISION;
            }
        }
        elseif($dataState === OperatingPlanState::CORREGIDO ) {
            if(
                $state === OperatingPlanState::OBSERVADO
            ) {
                $operatingPlan->state = OperatingPlanState::CORREGIDO;
            }
        }
        $operatingPlan->save();
        return $operatingPlan->fresh();
    }

}
