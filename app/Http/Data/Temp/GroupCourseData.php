<?php

namespace App\Http\Data\Temp;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    Required,
    StringType,
    IntegerType
};

class GroupCourseData extends Data
{
    public function __construct(
        #[Required, IntegerType] // Corresponde a @IsNotEmpty() y @IsNumber()
        public int $operatingPlanCourseId, // Usamos camelCase en PHP por convención

        #[Required, StringType] // Corresponde a @IsNotEmpty() y @IsString()
        public string $group,

        #[Required, StringType] // Corresponde a @IsNotEmpty() y @IsString()
        public string $state,
    ) {}

    public static function rules(): array
    {
        return [
            'operating_plan_course_id' => ['required', 'numeric', 'exists:operating_plan_courses,id'],
            'group' => ['required', 'string', 'max:1'],
            'state' => ['required', 'string', 'in:active,inactive,pending'],
        ];
    }

    public static function messages(): array
    {
        return [
            'operating_plan_course_id.required' => 'The operating plan course ID is required',
            'operating_plan_course_id.exists' => 'The selected operating plan course does not exist',
            'group.required' => 'The group designation is required',
            'group.max' => 'The group must be a single character',
            'state.required' => 'The state is required',
            'state.in' => 'The state must be one of: active, inactive, pending',
        ];
    }
}
