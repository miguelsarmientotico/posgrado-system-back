<?php

namespace App\Http\Data;

use App\Http\Data\Transformers\ToUpperCastAndTransformer;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Attributes\Hidden;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Exists;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\WithCastAndTransformer;

class UnitData extends Data
{
    public function __construct(
        public readonly ?int $id,
        #[StringType, Max(255)]
        #[WithCastAndTransformer(ToUpperCastAndTransformer::class)]
        public readonly ?string $name,
        public readonly ?CarbonImmutable $created_at,
        public readonly ?CarbonImmutable $updated_at,
        #[ArrayType()]
        #[Exists('units', 'id')]
        #[Hidden]
        public readonly ?array $ids,
    ) {}

    public static function create(): array
    {
        return [
            'id' => ['prohibited'],
            'name' => ['required'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
            'ids' => ['prohibited'],
        ];
    }

    public static function update(): array
    {
        return [
            'id' => ['prohibited'],
            'name' => ['required'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
            'ids' => ['prohibited'],
        ];
    }

    public static function deleteMultiple(): array
    {
        return [
            'name' => ['prohibited'],
            'id' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
            'deleted_at' => ['prohibited'],
            'ids' => ['required'],
        ];
    }

}
