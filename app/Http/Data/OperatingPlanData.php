<?php

namespace App\Http\Data;

use App\Enums\OperatingPlan\OperatingPlanState;
use App\Enums\OperatingPlan\OperatingPlanUpdateState;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    Required,
    IntegerType,
    Exists,
    Prohibited,
    StringType
};
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;

class OperatingPlanData extends Data
{
    public function __construct(

        public readonly ?int $id,

        #[IntegerType, Exists('process_units', 'id')]
        public readonly ?int $process_unit_id,

        #[IntegerType, Exists('programs', 'id')]
        public readonly ?int $program_id,

        #[StringType]
        public readonly ?string $details,

        #[WithCast(EnumCast::class, type: OperatingPlanState::class)]
        public ?OperatingPlanState $state,

        #[WithCast(EnumCast::class, type: OperatingPlanUpdateState::class)]
        public ?OperatingPlanUpdateState $update_state,

        #[StringType]
        public readonly ?string $observation,

        public readonly ?CarbonImmutable $created_at,

        public readonly ?CarbonImmutable $updated_at,

        #[Prohibited()]
        public readonly ?ProgramData $program
    ) {}

    public static function create(): array
    {
        return [
            'id' => ['prohibited'],
            'process_unit_id' => ['required'],
            'program_id' => ['sometimes'],
            'details' => ['sometimes'],
            'state' => ['prohibited'],
            'update_state' => ['prohibited'],
            'observation' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function update(): array
    {
        return [
            'id' => ['prohibited'],
            'process_unit_id' => ['required'],
            'program_id' => ['sometimes'],
            'details' => ['sometimes'],
            'state' => ['prohibited'],
            'update_state' => ['prohibited'],
            'observation' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function changeState(): array
    {
        return [
            'id' => ['prohibited'],
            'process_unit_id' => ['prohibited'],
            'program_id' => ['prohibited'],
            'details' => ['prohibited'],
            'state' => ['required'],
            'update_state' => ['prohibited'],
            'observation' => ['sometimes'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function changeUpdateState(): array
    {
        return [
            'id' => ['prohibited'],
            'process_unit_id' => ['prohibited'],
            'program_id' => ['prohibited'],
            'details' => ['prohibited'],
            'state' => ['prohibited'],
            'update_state' => ['required'],
            'observation' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function messages(): array
    {
        return [
            'process_unit_id.required' => 'The process unit ID is required',
            'process_unit_id.exists' => 'The selected process unit does not exist',
            'program_id.required' => 'The program ID is required',
            'program_id.exists' => 'The selected program does not exist',
        ];
    }
}
