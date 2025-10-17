<?php

namespace App\Http\Data;

use Carbon\CarbonImmutable;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    IntegerType,
    Min,
    Max,
    Exists,
    Prohibited
};

class OperatingPlanCourseData extends Data
{
    public function __construct(
        public readonly ?int $id,

        #[IntegerType, Exists('operating_plans', 'id')]
        public readonly ?int $operating_plan_id,

        #[IntegerType, Exists('courses', 'id')]
        public readonly ?int $course_id,

        #[IntegerType, Min(1), Max(100)]
        public readonly ?int $in_person_hours,

        #[IntegerType, Min(1), Max(100)]
        public readonly ?int $remote_hours,

        public readonly ?CarbonImmutable $created_at = null,

        public readonly ?CarbonImmutable $updated_at = null,

        #[Prohibited()]
        public readonly ?CourseData $course,
    ) {}

    public static function create(): array
    {
        return [
            'id' => ['prohibited'],
            'operating_plan_id' => ['required'],
            'course_id' => ['required'],
            'in_person_hours' => ['required'],
            'remote_hours' => ['required'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function update(): array
    {
        return [
            'id' => ['prohibited'],
            'operating_plan_id' => ['prohibited'],
            'course_id' => ['prohibited'],
            'in_person_hours' => ['sometimes'],
            'remote_hours' => ['sometimes'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function messages(): array
    {
        return [
            'operating_plan_id.required' => 'The operating plan ID is required',
            'operating_plan_id.exists' => 'The selected operating plan does not exist',
            'course_id.required' => 'The course ID is required',
            'course_id.exists' => 'The selected course does not exist',
            'in_person_hours.required' => 'In-person hours are required',
            'in_person_hours.min' => 'In-person hours must be between 10 and 100',
            'in_person_hours.max' => 'In-person hours must be between 10 and 100',
            'remote_hours.required' => 'Remote hours are required',
            'remote_hours.min' => 'Remote hours must be between 10 and 100',
            'remote_hours.max' => 'Remote hours must be between 10 and 100',
        ];
    }
}
