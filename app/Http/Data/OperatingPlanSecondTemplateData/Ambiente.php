<?php

namespace App\Http\Data\OperatingPlanSecondTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Required,
    Size,
    Regex
};

class Ambiente extends Data
{
    public function __construct(
        #[Required, StringType, Size(1, 20)]
        public readonly string $codigo,

        #[Required, StringType, Size(1, 200)]
        public readonly string $programa,

        #[Required, StringType, Size(1, 100)]
        public readonly string $facultad,

        #[Required, StringType, Size(1, 100)]
        public readonly string $local
    ) {}

    public static function rules(): array
    {
        return [
            'codigo' => [
                'required',
                'string',
                'min:1',      // Mínimo 2 caracteres
                'max:20',     // Máximo 20 caracteres
            ],
            'programa' => [
                'required',
                'string',
                'min:1',      // Mínimo 5 caracteres
                'max:200'     // Máximo 200 caracteres
            ],
            'facultad' => [
                'required',
                'string',
                'min:1',      // Mínimo 3 caracteres
                'max:100'     // Máximo 100 caracteres
            ],
            'local' => [
                'required',
                'string',
                'min:1',      // Mínimo 3 caracteres
                'max:100'     // Máximo 100 caracteres
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Código
            'codigo.required' => 'El código del ambiente es obligatorio',
            'codigo.min' => 'El código debe tener al menos 2 caracteres',
            'codigo.max' => 'El código no puede exceder 20 caracteres',

            // Programa
            'programa.required' => 'El nombre del programa es obligatorio',
            'programa.min' => 'El programa debe tener al menos 5 caracteres',
            'programa.max' => 'El programa no puede exceder 200 caracteres',

            // Facultad
            'facultad.required' => 'La facultad es obligatoria',
            'facultad.min' => 'La facultad debe tener al menos 3 caracteres',
            'facultad.max' => 'La facultad no puede exceder 100 caracteres',

            // Local
            'local.required' => 'El local es obligatorio',
            'local.min' => 'El local debe tener al menos 3 caracteres',
            'local.max' => 'El local no puede exceder 100 caracteres'
        ];
    }

    public static function example(): array
    {
        return [
            'codigo' => 'AUD-101',
            'programa' => 'Ingeniería de Sistemas',
            'facultad' => 'Facultad de Ingeniería',
            'local' => 'Campus Principal - Edificio A'
        ];
    }
}
