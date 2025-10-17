<?php

namespace App\Http\Data;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    Date,
    StringType,
    IntegerType,
};

class AdmissionProcessData extends Data
{
    public function __construct(
        public readonly ?int $id,
        #[Date]
        public readonly ?Carbon $exam_date,
        #[StringType]
        public readonly ?string $detail,
        #[IntegerType]
        public readonly ?int $process_id,
        public readonly ?CarbonImmutable $created_at = null,
        public readonly ?CarbonImmutable $updated_at = null,
    ) {}

    /**
    * Rules
    */
    public static function create(): array
    {
        return [
            'exam_date' => ['required'],
            'detail' => ['sometimes'],
            'process_id' => ['required'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }
    public static function update(): array
    {
        return [
            'exam_date' => ['sometimes'],
            'detail' => ['sometimes'],
            'process_id' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }
}
