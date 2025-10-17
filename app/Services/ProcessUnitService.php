<?php

namespace App\Services;

use App\Http\Data\ProcessUnitData;
use App\Models\ProcessUnit;
use Illuminate\Database\Eloquent\Collection;

class ProcessUnitService
{
    public function __construct(
        protected ProcessUnit $processUnitRepository
    )
    {}

    public function findAll(): Collection {
        return $this->processUnitRepository->all();
    }

    public function findById(int $processUnitId): ProcessUnit {
        return $this->processUnitRepository->query()->findOrFail($processUnitId);
    }

    public function findByProcessId(int $processId): Collection {
        return $this->processUnitRepository->query()
            ->with('unit')
            ->where('process_id', $processId)
            ->get();
    }

    public function create(ProcessUnitData $processUnitData): ProcessUnit {
        $newProcessUnit = array_filter($processUnitData->toArray(), fn ($v) => $v !== null);
        return $this->processUnitRepository->createOrRestore($newProcessUnit);
    }

    public function update(int $processUnitId, ProcessUnitData $processUnitData): ProcessUnit {
        $processUnit = $this->processUnitRepository->query()->findOrFail($processUnitId);
        $processUnit->update($processUnitData->all());
        return $processUnit->fresh();
    }

    public function delete(int $processUnitId): void {
        $processUnit = $this->processUnitRepository->query()->findOrFail($processUnitId);
        $processUnit->delete();
    }

    public function findByProcessIdAndUnitId(int $processId, int $unitId): ?ProcessUnit {
        return $this->processUnitRepository->query()->where([
            ['process_id', '=', $processId],
            ['unit_id', '=', $unitId],
        ])->firstOrFail();
    }
}
