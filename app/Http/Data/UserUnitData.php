<?php

namespace App\Http\Data;

use Carbon\CarbonImmutable;
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    Required,
    IntegerType,
    Exists
};

class UserUnitData extends Data
{
    public function __construct(
        public readonly ?int $id,

        #[Required, IntegerType, Exists('users', 'id')]
        public readonly ?int $user_id,

        #[Required, IntegerType, Exists('units', 'id')]
        public readonly ?int $unit_id,

        public readonly ?CarbonImmutable $created_at = null,

        public readonly ?CarbonImmutable $updated_at = null,
    ) {}

    public static function create(): array
    {
        return [
            'user_id' => [
                'required',
                Rule::unique('user_units')
                    ->where('unit_id', request()->input('unit_id'))
            ],
            'unit_id' => ['required'],
            'id' => ['prohibited'],
            'created_at' => ['prohibited'],
            'updated_at' => ['prohibited'],
        ];
    }

    public static function update(): array
    {
        return [
            'user_id' => [
                'sometimes',
                Rule::unique('user_units')
                    ->where('unit_id', request()->input('unit_id'))
            ],
            'unit_id' => ['sometimes'],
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
            'unit_id.required' => 'The unit ID is required',
            'unit_id.exists' => 'The selected unit does not exist',
        ];
    }
}
