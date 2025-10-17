<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Required,
    Size,
    Regex
};

class Competencia extends Data
{
    public function __construct(
        #[Required, StringType, Size(1, 20)]
        public readonly string $codigo,

        #[Required, StringType, Size(1, 500)]
        public readonly string $descripcion
    ) {}

    public static function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'min:1',
                'max:20',
            ],
            'descripcion' => [
                'required',
                'string',
                'min:1',
                'max:500'
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            'codigo.required' => 'El código de la competencia es obligatorio',
            'codigo.min' => 'El código debe tener al menos 2 caracteres',
            'codigo.max' => 'El código no puede exceder 20 caracteres',
            'codigo.regex' => 'El código solo puede contener letras mayúsculas, números y underscores',

            'descripcion.required' => 'La descripción de la competencia es obligatoria',
            'descripcion.min' => 'La descripción debe tener al menos 10 caracteres',
            'descripcion.max' => 'La descripción no puede exceder 500 caracteres'
        ];
    }

    public static function example(): array
    {
        return [
            'codigo' => 'COMP_001',
            'descripcion' => 'Capacidad para desarrollar aplicaciones web usando frameworks modernos'
        ];
    }
}
