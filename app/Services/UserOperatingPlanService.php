<?php

namespace App\Services;

use App\Http\Data\UserOperatingPlanData;
use App\Models\UserOperatingPlan;
use Illuminate\Database\Eloquent\Collection;

class UserOperatingPlanService
{
    public function __construct(
        protected UserOperatingPlan $userOperatingPlanRepository
    )
    {}

    public function findAll(): Collection {
        return $this->userOperatingPlanRepository->all();
    }

    public function findById(int $userOperatingPlanId): UserOperatingPlan {
        return $this->userOperatingPlanRepository->query()->findOrFail($userOperatingPlanId);
    }

    public function create(UserOperatingPlanData $userOperatingPlanData): UserOperatingPlan {
        return $this->userOperatingPlanRepository->createOrRestore($userOperatingPlanData->toArray());
    }

    public function update(int $userOperatingPlanId, UserOperatingPlanData $userOperatingPlanData): UserOperatingPlan {
        $userOperatingPlan = $this->userOperatingPlanRepository->query()->findOrFail($userOperatingPlanId);
        $userOperatingPlan->update($userOperatingPlanData->all());
        return $userOperatingPlan->fresh();
    }

    public function delete(int $userOperatingPlanId): void {
        $userOperatingPlan = $this->userOperatingPlanRepository->query()->findOrFail($userOperatingPlanId);
        $userOperatingPlan->delete();
    }
}
