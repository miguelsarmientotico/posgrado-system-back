<?php

namespace App\Http\Data;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    Required,
    IntegerType,
    Exists
};

class UserProgramData extends Data
{
    public function __construct(
        public readonly ?int $id,

        #[Required, IntegerType, Exists('users', 'id')]
        public readonly int $user_id,

        #[Required, IntegerType, Exists('programs', 'id')]
        public readonly int $program_id,

        public readonly ?CarbonImmutable $created_at = null,

        public readonly ?CarbonImmutable $updated_at = null,
    ) {}

    public static function create(): array
    {
        return [
            'user_id' => [
                'required',
                Rule::unique('user_programs')
                    ->where('program_id', request()->input('program_id'))
            ],
            'program_id' => ['required'],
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
                Rule::unique('user_programs')
                    ->where('program_id', request()->input('program_id'))
            ],
            'program_id' => ['sometimes'],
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
            'program_id.required' => 'The program ID is required',
            'program_id.exists' => 'The selected program does not exist',
        ];
    }
}
