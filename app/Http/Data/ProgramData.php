<?php

namespace App\Http\Data;

use App\Enums\Program\GradeType;
use App\Enums\Program\ProgramState;
use App\Enums\Program\ProgramType;
use App\Http\Data\Transformers\ToUpperCastAndTransformer;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\Hidden;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    ArrayType,
    Exists,
    StringType,
    IntegerType,
    Max,
    Min,
    Size,
};
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithCastAndTransformer;
use Spatie\LaravelData\Casts\EnumCast;

class ProgramData extends Data
{
    public function __construct(
        public readonly ?int $id,
        #[StringType, Min(2), Max(4)]
        public readonly ?string $code,

        #[StringType, Size(4)]
        public readonly ?string $plan_year,

        #[StringType]
        #[WithCastAndTransformer(ToUpperCastAndTransformer::class)]
        public readonly ?string $name,

        #[StringType]
        #[WithCastAndTransformer(ToUpperCastAndTransformer::class)]
        public readonly ?string $grade_name,

        #[WithCast(EnumCast::class, type: GradeType::class)]
        public ?GradeType $grade_type,

        #[WithCast(EnumCast::class, type: ProgramType::class)]
        public readonly ?ProgramType $type,

        #[WithCast(EnumCast::class, type: ProgramState::class)]
        public readonly ?ProgramState $state,

        #[StringType]
        public readonly ?string $file_path,

        #[StringType]
        public readonly ?string $observation,

        #[IntegerType]
        public ?int $unit_id,

        public readonly ?CarbonImmutable $created_at = null,

        public readonly ?CarbonImmutable $updated_at = null,

        #[ArrayType()]
        #[Exists('programs', 'id')]
        #[Hidden]
        public readonly ?array $ids,
    ) {}

    public static function findByUnitId(): array
    {
        return [
            'id' => ['prohibited'],
            'unit_id' => ['sometimes'],
            'code' => ['prohibited'],
            'plan_year' => ['prohibited'],
            'name' => ['prohibited'],
            'grade_name' => ['prohibited'],
            'grade_type' => ['prohibited'],
            'type' => ['prohibited'],
            'state' => ['prohibited'],
            'file_path' => ['prohibited'],
            'observation' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
            'ids' => ['prohibited'],
        ];
    }

    public static function create(): array
    {
        return [
            'id' => ['prohibited'],
            'unit_id' => ['required'],
            'code' => ['required'],
            'plan_year' => ['required'],
            'name' => ['required'],
            'grade_name' => ['sometimes'],
            'grade_type' => ['required'],
            'type' => ['required'],
            'state' => ['prohibited'],
            'file_path' => ['prohibited'],
            'observation' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
            'ids' => ['prohibited'],
        ];
    }

    public static function update(): array
    {
        return [
            'id' => ['prohibited'],
            'unit_id' => ['prohibited'],
            'code' => ['sometimes'],
            'plan_year' => ['sometimes'],
            'name' => ['sometimes'],
            'grade_name' => ['sometimes'],
            'grade_type' => ['sometimes'],
            'type' => ['sometimes'],
            'state' => ['prohibited'],
            'file_path' => ['prohibited'],
            'observation' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
            'ids' => ['prohibited'],
        ];
    }

    public static function changeState(): array
    {
        return [
            'id' => ['prohibited'],
            'unit_id' => ['prohibited'],
            'code' => ['prohibited'],
            'plan_year' => ['prohibited'],
            'name' => ['prohibited'],
            'grade_name' => ['prohibited'],
            'grade_type' => ['prohibited'],
            'type' => ['prohibited'],
            'state' => ['required'],
            'file_path' => ['prohibited'],
            'observation' => ['sometimes'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
            'ids' => ['prohibited'],
        ];
    }
    public static function uploadState(): array
    {
        return [
            'id' => ['prohibited'],
            'unit_id' => ['prohibited'],
            'code' => ['prohibited'],
            'plan_year' => ['prohibited'],
            'name' => ['prohibited'],
            'grade_name' => ['prohibited'],
            'grade_type' => ['prohibited'],
            'type' => ['prohibited'],
            'state' => ['prohibited'],
            'file_path' => ['required'],
            'observation' => ['sometimes'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
            'ids' => ['prohibited'],
        ];
    }

}
