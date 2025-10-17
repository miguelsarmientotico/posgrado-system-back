<?php

namespace App\Services;

use App\Http\Data\UnitData;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Collection;

class UnitService
{
    public function __construct(
        protected Unit $unitRepository
    )
    {}

    public function findAll(): Collection {
        return $this->unitRepository->all();
    }

    public function findById(int $unitId): Unit {
        return $this->unitRepository->query()->findOrFail($unitId);
    }

    public function create(UnitData $unitData): Unit {
        return $this->unitRepository->createOrRestore($unitData->toArray());
    }

    public function update(int $unitId, UnitData $unitData): Unit {
        $unit = $this->unitRepository->query()->findOrFail($unitId);
        $unit->update($unitData->toArray());
        return $unit->fresh();
    }

    public function delete(int $unitId): void {
        $unit = $this->unitRepository->query()->findOrFail($unitId);
        $unit->delete();
    }

    public function deleteMultiple(UnitData $unitData): void {
        $this->unitRepository->destroy($unitData->ids);
    }
}
