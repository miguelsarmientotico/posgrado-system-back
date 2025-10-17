<?php

namespace App\Services;

use App\Enums\Program\ProgramState;
use App\Http\Data\ProgramData;
use App\Models\Program;
use Illuminate\Database\Eloquent\Collection;

class ProgramService
{
    public function __construct(
        protected Program $programRepository
    )
    {}

    public function findAll(ProgramData $programQuery): Collection {
        $programs = $this->programRepository->query();
        if($programQuery->unit_id){
            $programs = $programs->where('unit_id', $programQuery->unit_id);
        }
        return $programs->get();
    }

    public function findById(int $programId): Program {
        return $this->programRepository->query()->findOrFail($programId);
    }

    public function create(ProgramData $programData): Program {
        $newProgram = array_filter($programData->toArray(), fn ($v) => $v !== null);
        return $this->programRepository->createOrRestore($newProgram);
    }

    public function update(int $programId, ProgramData $programData): Program {
        $program = $this->programRepository->query()->findOrFail($programId);
        $newProgram = array_filter($programData->toArray(), fn ($v) => $v !== null);
        $program->update($newProgram);
        return $program->fresh();
    }

    public function delete(int $programId): void {
        $program = $this->programRepository->query()->findOrFail($programId);
        $program->delete();
    }

    public function deleteMultiple(ProgramData $programData): void {
        $this->programRepository->destroy($programData->ids);
    }

    public function changeStateSchool(int $programId, ProgramData $programData): Program {
        /** @var Program $program */
        $program = $this->programRepository->query()->findOrFail($programId);
        $state = $program->state;
        $dataState = $programData->state;
        if($dataState === ProgramState::APROBADO ) {
            if(
                $state === ProgramState::CORREGIDO ||
                $state === ProgramState::EN_REVISION
            ) {
                $program->state = ProgramState::APROBADO;
            }
        }
        elseif($dataState === ProgramState::INACTIVO ) {
            if($state === ProgramState::APROBADO) {
                $program->state = ProgramState::INACTIVO;
            }
        }
        elseif($dataState === ProgramState::OBSERVADO ) {
            if(
                $state === ProgramState::EN_REVISION ||
                $state === ProgramState::CORREGIDO
            ) {
                $program->state = ProgramState::OBSERVADO;
                $program->observation = $programData->observation;
            }
        }
        elseif($dataState === ProgramState::RECHAZADO ) {
            if(
                $state === ProgramState::EN_REVISION ||
                $state === ProgramState::CORREGIDO
            ) {
                $program->state = ProgramState::RECHAZADO;
            }
        }
        $program->save();
        return $program->fresh();
    }

    public function changeStateUnit(int $programId, ProgramData $programData): Program {
        /** @var Program $program */
        $program = $this->programRepository->query()->findOrFail($programId);
        $state = $program->state;
        $dataState = $programData->state;
        if($dataState === ProgramState::EN_REVISION ) {
            if(
                $state === ProgramState::PENDIENTE
            ) {
                $program->state = ProgramState::EN_REVISION;
            }
        }
        elseif($dataState === ProgramState::CORREGIDO ) {
            if(
                $state === ProgramState::OBSERVADO
            ) {
                $program->state = ProgramState::CORREGIDO;
            }
        }
        $program->save();
        return $program->fresh();
    }
}
