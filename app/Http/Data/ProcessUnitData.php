<?php

namespace App\Http\Data;

use App\Enums\ProcessUnit\ProcessUnitState;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    Required,
    IntegerType,
    Exists,
    Prohibited,
    StringType,
};
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;

class ProcessUnitData extends Data
{
    public function __construct(

        public readonly ?int $id,

        #[IntegerType, Exists('processes', 'id')]
        public readonly ?int $process_id,

        #[IntegerType, Exists('units', 'id')]
        public ?int $unit_id,

        #[WithCast(EnumCast::class, type: ProcessUnitState::class)]
        public readonly ?ProcessUnitState $state,

        #[StringType]
        public readonly ?string $observation,

        public readonly ?CarbonImmutable $created_at,

        public readonly ?CarbonImmutable $updated_at,

        #[Prohibited()]
        public readonly ?UnitData $unit
    ) {}

    public static function createMe(): array
    {
        return [
            'id' => ['prohibited'],
            'process_id' => ['required'],
            'unit_id' => ['prohibited'],
            'state' => ['prohibited'],
            'observation' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function create(): array
    {
        return [
            'id' => ['prohibited'],
            'process_id' => [
                'required',
                Rule::unique('process_units')
                    ->where('unit_id', request()->input('unit_id')),
            ],
            'unit_id' => ['required'],
            'state' => ['prohibited'],
            'observation' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function changeState(): array
    {
        return [
            'id' => ['prohibited'],
            'process_id' => ['prohibited'],
            'unit_id' => ['prohibited'],
            'state' => ['required'],
            'observation' => ['sometimes'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function messages(): array
    {
        return [
            'process_id.required' => 'The process ID is required',
            'process_id.exists' => 'The selected process does not exist',
            'process_id.unique' => 'This process-unit combination already exists',
            'unit_id.required' => 'The unit ID is required',
            'unit_id.exists' => 'The selected unit does not exist',
        ];
    }
}
