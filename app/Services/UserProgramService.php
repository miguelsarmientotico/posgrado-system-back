<?php

namespace App\Services;

use App\Http\Data\UserProgramData;
use App\Models\UserProgram;
use Illuminate\Database\Eloquent\Collection;

class UserProgramService
{
    public function __construct(
        protected UserProgram $userProgramRepository
    )
    {}

    public function findAll(): Collection {
        return $this->userProgramRepository->all();
    }

    public function findById(int $userProgramId): UserProgram {
        return $this->userProgramRepository->query()->findOrFail($userProgramId);
    }

    public function create(UserProgramData $userProgramData): UserProgram {
        return $this->userProgramRepository->createOrRestore($userProgramData->toArray());
    }

    public function update(int $userProgramId, UserProgramData $userProgramData): UserProgram {
        $userProgram = $this->userProgramRepository->query()->findOrFail($userProgramId);
        $userProgram->update($userProgramData->all());
        return $userProgram->fresh();
    }

    public function delete(int $userProgramId): void {
        $userProgram = $this->userProgramRepository->query()->findOrFail($userProgramId);
        $userProgram->delete();
    }
}
