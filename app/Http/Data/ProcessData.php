<?php

namespace App\Http\Data;

use App\Enums\Process\ProcessState;
use App\Http\Data\Casts\EndOfDayCast;
use App\Http\Data\Transformers\EndOfDayTramsform;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    After,
    AfterOrEqual,
    Required,
    StringType,
    IntegerType,
    Date,
    Min,
    Max
};
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Casts\EnumCast;

class ProcessData extends Data
{
    public function __construct(

        public readonly ?int $id,

        #[StringType, Max(255)]
        public readonly ?string $phase,

        #[StringType, Min(4), Max(4)]
        public readonly ?string $year,

        #[Date]
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s.v\Z')]
        public readonly ?Carbon $opening_date,

        #[Date, After('opening_date')]
        #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d\TH:i:s.v\Z')]
        #[WithTransformer(EndOfDayTramsform::class)]
        public readonly ?Carbon $closing_date,

        #[StringType]
        public readonly ?string $details,

        #[WithCast(EnumCast::class, type: ProcessState::class)]
        public readonly ?ProcessState $state,

        public readonly ?CarbonImmutable $created_at = null,

        public readonly ?CarbonImmutable $updated_at = null,
    ) {}

    public static function create(): array
    {
        return [
            'id' => ['prohibited'],
            'phase' => ['required'],
            'year' => ['required'],
            'opening_date' => ['required'],
            'closing_date' => ['required'],
            'details' => ['sometimes'],
            'state' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function update(): array
    {
        return [
            'id' => ['prohibited'],
            'phase' => ['sometimes'],
            'year' => ['sometimes'],
            'opening_date' => ['sometimes'],
            'closing_date' => ['sometimes'],
            'details' => ['sometimes'],
            'state' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function messages(): array
    {
        return [
            'phase.required' => 'The phase name is required',
            'year.min' => 'Year must be a 4-digit number between 2020-2100',
            'year.max' => 'Year must be a 4-digit number between 2020-2100',
            'opening_date.required' => 'Opening date is required',
            'opening_date.after_or_equal' => 'Opening date must be today or in the future',
            'closing_date.required' => 'Closing date is required',
            'closing_date.after' => 'Closing date must be after opening date',
        ];
    }
}
