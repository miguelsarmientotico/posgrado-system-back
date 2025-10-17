<?php

namespace App\Services;

use App\Http\Data\IncomingData;
use App\Models\Incoming;
use Illuminate\Database\Eloquent\Collection;

class IncomingService
{
    public function __construct(
        protected Incoming $incomingRepository
    )
    {}

    public function findAll(): Collection {
        return $this->incomingRepository->all();
    }

    public function findById(int $incomingId): Incoming {
        return $this->incomingRepository->query()->findOrFail($incomingId);
    }

    public function create(IncomingData $incomingData): Incoming {
        return $this->incomingRepository->createOrRestore($incomingData->toArray());
    }

    public function update(int $incomingId, IncomingData $incomingData): Incoming {
        $incoming = $this->incomingRepository->query()->findOrFail($incomingId);
        $incoming->update($incomingData->all());
        return $incoming->fresh();
    }

    public function delete(int $incomingId): void {
        $incoming = $this->incomingRepository->query()->findOrFail($incomingId);
        $incoming->delete();
    }
}
