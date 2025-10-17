<?php

namespace App\Services;

use App\Http\Data\UserUnitData;
use App\Models\UserUnit;
use Illuminate\Database\Eloquent\Collection;

class UserUnitService
{
    public function __construct(
        protected UserUnit $userUnitRepository
    )
    {}

    public function findAll(): Collection {
        return $this->userUnitRepository->all();
    }

    public function findById(int $userUnitId): UserUnit {
        return $this->userUnitRepository->query()->findOrFail($userUnitId);
    }

    public function create(UserUnitData $userUnitData): UserUnit {
        return $this->userUnitRepository->createOrRestore($userUnitData->toArray());
    }

    public function update(int $userUnitId, UserUnitData $userUnitData): UserUnit {
        $userUnit = $this->userUnitRepository->query()->findOrFail($userUnitId);
        $userUnit->update($userUnitData->all());
        return $userUnit->fresh();
    }

    public function delete(int $userUnitId): void {
        $userUnit = $this->userUnitRepository->query()->findOrFail($userUnitId);
        $userUnit->delete();
    }
}
