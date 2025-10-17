<?php

namespace App\Http\Data;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    IntegerType,
};

class IncomingData extends Data
{
    public function __construct(
        public readonly ?int $id,

        #[StringType]
        public readonly ?string $first_name,

        #[StringType]
        public readonly ?string $paternal_last_name,

        #[StringType]
        public readonly ?string $maternal_last_name,

        #[IntegerType]
        public readonly ?int $operating_plan_id,

        public readonly ?CarbonImmutable $created_at = null,

        public readonly ?CarbonImmutable $updated_at = null,
    ) {}

    public static function create(): array
    {
        return [
            'id' => ['prohibited'],
            'first_name' => ['required'],
            'paternal_last_name' => ['required'],
            'maternal_last_name' => ['required'],
            'operating_plan_id' => ['required'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function update(): array
    {
        return [
            'id' => ['prohibited'],
            'first_name' => ['sometimes'],
            'paternal_last_name' => ['sometimes'],
            'maternal_last_name' => ['sometimes'],
            'operating_plan_id' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }
}
