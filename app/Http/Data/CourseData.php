<?php

namespace App\Http\Data;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    Required,
    StringType,
    IntegerType,
    Min,
    Max,
    Size,
    Exists
};

class CourseData extends Data
{
    public function __construct(

        public readonly ?int $id = null,

        #[StringType, Size(7)]
        public readonly ?string $code,

        #[StringType]
        public readonly ?string $name,

        #[IntegerType, Min(1), Max(50)]
        public readonly ?int $credits,

        #[IntegerType, Min(1), Max(200)]
        public readonly ?int $total_hours,

        #[IntegerType, Min(1), Max(10)]
        public readonly ?int $semester,

        #[IntegerType, Exists('programs', 'id')]
        public readonly ?int $program_id,

        public readonly ?CarbonImmutable $created_at = null,

        public readonly ?CarbonImmutable $updated_at = null,
    ) {}

    public static function create(): array
    {
        return [
            'code' => ['required'],
            'name' => ['required'],
            'credits' => ['required'],
            'total_hours' => ['required'],
            'semester' => ['required'],
            'program_id' => ['required'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function update(): array
    {
        return [
            'code' => ['sometimes'],
            'name' => ['sometimes'],
            'credits' => ['sometimes'],
            'total_hours' => ['sometimes'],
            'semester' => ['sometimes'],
            'program_id' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function messages(): array
    {
        return [
            'code.required' => 'Code is required',
            'code.size' => 'Code must be exactly 7 characters',
            'credits.min' => 'Credits must be between 1-50',
            'credits.max' => 'Credits must be between 1-50',
            'total_hours.min' => 'Total Hours must be between 1-200',
            'total_hours.max' => 'Total Hours must be between 1-200',
            'semester.min' => 'Semester must be between 1-10',
            'semester.max' => 'Semester must be between 1-10',
        ];
    }

    public static function attributes(): array
    {
        return [
            'code' => 'course code',
            'name' => 'course name',
            'credits' => 'number of credits',
            'total_hours' => 'total hours',
            'semester' => 'semester number',
            'program_id' => 'program ID',
        ];
    }
}
