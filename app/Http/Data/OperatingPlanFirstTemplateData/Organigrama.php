<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    ArrayType,
};
class Organigrama extends Data
{
    public function __construct(
        #[StringType]
        public readonly string $nivel1,

        #[ArrayType]
        public readonly array $nivel2
    ) {}

    public static function rules(): array
    {
        return [
            'nivel1' => ['string'],
            'nivel2' => ['array'],
            'nivel2.*' => ['string'],
        ];
    }
}
