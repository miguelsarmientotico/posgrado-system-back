<?php

namespace App\Http\Data;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    Required,
    IntegerType,
    Exists,
};
use Illuminate\Validation\Rule;

class UserOperatingPlanData extends Data
{
    public function __construct(
        public readonly ?int $id,

        #[IntegerType, Exists('users', 'id')]
        public readonly ?int $user_id,

        #[IntegerType, Exists('operating_plans', 'id')]
        public readonly ?int $operating_plan_id,

        public readonly ?CarbonImmutable $created_at = null,

        public readonly ?CarbonImmutable $updated_at = null,
    ) {}

    public static function create(): array
    {
        return [
            'id' => ['prohibited'],
            'user_id' => [
                'required',
                Rule::unique('user_operating_plans')
                    ->where('operating_plan_id', request()->input('operating_plan_id'))
            ],
            'operating_plan_id' => ['required'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function update(): array
    {
        return [
            'user_id' => [
                'sometimes',
                Rule::unique('user_operating_plans')
                    ->where('operating_plan_id', request()->input('operating_plan_id'))
            ],
            'operating_plan_id' => ['sometimes'],
            'id' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function messages(): array
    {
        return [
            'user_id.required' => 'The user ID is required',
            'user_id.exists' => 'The selected user does not exist',
            'user_id.unique' => 'This user is already assigned to this operating plan',
            'operating_plan_id.required' => 'The operating plan ID is required',
            'operating_plan_id.exists' => 'The selected operating plan does not exist',
        ];
    }
}
