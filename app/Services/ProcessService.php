<?php

namespace App\Services;

use App\Http\Data\ProcessData;
use App\Models\Process;
use Illuminate\Database\Eloquent\Collection;

class ProcessService
{
    public function __construct(
        protected Process $processRepository
    )
    {}

    public function findAll(): Collection {
        return $this->processRepository->all();
    }

    public function findById(int $processId): Process {
        return $this->processRepository->query()->findOrFail($processId);
    }

    public function create(ProcessData $processData): Process {
        $newProcess = array_filter($processData->toArray(), fn ($v) => $v !== null);
        return $this->processRepository->createOrRestore($newProcess);
    }

    public function update(int $processId, ProcessData $processData): Process {
        $process = $this->processRepository->query()->findOrFail($processId);
        $newProcess = array_filter($processData->toArray(), fn ($v) => $v !== null);
        $process->update($newProcess);
        return $process->fresh();
    }

    public function delete(int $processId): void {
        $process = $this->processRepository->query()->findOrFail($processId);
        $process->delete();
    }
}
