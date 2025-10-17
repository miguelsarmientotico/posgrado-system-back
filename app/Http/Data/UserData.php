<?php

namespace App\Http\Data;

use App\Enums\User\Role;
use App\Http\Data\Transformers\ToLowerCastAndTransformer;
use App\Http\Data\Transformers\ToUpperCastAndTransformer;
use Spatie\LaravelData\Attributes\Hidden;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    ArrayType,
    Email,
    IntegerType,
    Exists,
    StringType
};
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\WithCastAndTransformer;
use Spatie\LaravelData\Casts\EnumCast;

class UserData extends Data
{
    public function __construct(
        public readonly ?int $id = null,

        #[StringType]
        #[WithCastAndTransformer(ToUpperCastAndTransformer::class)]
        public readonly ?string $name,

        #[StringType, Email]
        #[WithCastAndTransformer(ToLowerCastAndTransformer::class)]
        public readonly ?string $email,

        #[WithCast(EnumCast::class, type: Role::class)]
        public readonly ?Role $role,

        #[IntegerType]
        #[Exists('units', 'id')]
        public readonly ?int $unit_id,

        #[ArrayType()]
        #[Exists('users', 'id')]
        #[Hidden]
        public readonly ?array $ids,
    ) {}

    public static function createFromSuperadmin(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required'],
            'role' => ['required'],
            'ids' => ['prohibited'],
        ];
    }

    public static function createFromEscuelaAdmin(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required'],
            'role' => ['required'],
            'unit' => ['sometimes'],
            'ids' => ['prohibited'],
        ];
    }

    public static function createFromEscuelaUser(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required'],
            'role' => ['required'],
            'unit' => ['required'],
            'ids' => ['prohibited'],
        ];
    }

    public static function createFromUnidadAdmin(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required'],
            'ids' => ['prohibited'],
        ];
    }

    public static function deleteMultiple(): array
    {
        return [
            'name' => ['prohibited'],
            'email' => ['prohibited'],
            'role' => ['prohibited'],
            'unit' => ['prohibited'],
            'ids' => ['required'],
        ];
    }

    public static function rules(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required'],
            'ids' => ['prohibited'],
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
