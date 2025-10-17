<?php

namespace App\Http\Data;

use Spatie\LaravelData\Data;

class ProfileData extends Data
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $avatar_url,
        public readonly ?string $role,
        public readonly ?string $unit,
    ) {}
}

