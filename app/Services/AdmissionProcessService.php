<?php

namespace App\Services;

use App\Http\Data\AdmissionProcessData;
use App\Models\AdmissionProcess;
use Illuminate\Database\Eloquent\Collection;

class AdmissionProcessService
{
    public function __construct(
        protected AdmissionProcess $admissionProcessRepository
    )
    {}

    public function findAll(): Collection {
        return $this->admissionProcessRepository->all();
    }

    public function findById(int $admissionProcessId): AdmissionProcess {
        return $this->admissionProcessRepository->query()->findOrFail($admissionProcessId);
    }

    public function create(AdmissionProcessData $admissionProcessData): AdmissionProcess {
        return $this->admissionProcessRepository->createOrRestore($admissionProcessData->toArray());
    }

    public function update(int $admissionProcessId, AdmissionProcessData $admissionProcessData): AdmissionProcess {
        $admissionProcess = $this->admissionProcessRepository->query()->findOrFail($admissionProcessId);
        $admissionProcess->update($admissionProcessData->all());
        return $admissionProcess->fresh();
    }

    public function delete(int $admissionProcessId): void {
        $admissionProcess = $this->admissionProcessRepository->query()->findOrFail($admissionProcessId);
        $admissionProcess->delete();
    }
}
