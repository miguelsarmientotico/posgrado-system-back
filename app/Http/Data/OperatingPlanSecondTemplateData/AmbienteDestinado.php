<?php

namespace App\Http\Data\OperatingPlanSecondTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    IntegerType,
    Required,
    Size,
    Min,
    Max,
    Regex
};

class AmbienteDestinado extends Data
{
    public function __construct(
        #[Required, StringType, Size(1, 100)]
        public readonly string $ambiente,

        #[Required, StringType, Size(1, 100)]
        public readonly string $facultad,

        #[Required, StringType, Size(1, 50)]
        public readonly string $pabellon,

        #[Required, StringType, Size(1, 20)]
        public readonly string $codigo,

        #[Required, IntegerType, Min(1), Max(500)]
        public readonly int $aforo
    ) {}

    public static function rules(): array
    {
        return [
            'ambiente' => [
                'required',
                'string',
                'min:1',      // Mínimo 5 caracteres
                'max:100',    // Máximo 100 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ],
            'facultad' => [
                'required',
                'string',
                'min:1',      // Mínimo 3 caracteres
                'max:100',    // Máximo 100 caracteres
                'regex:/^[\p{L}\s]+$/u' // Solo letras y espacios
            ],
            'pabellon' => [
                'required',
                'string',
                'min:1',      // Mínimo 3 caracteres
                'max:50',     // Máximo 50 caracteres
                'regex:/^[\p{L}\p{N}\s\-]+$/u' // Letras, números, espacios y guiones
            ],
            'codigo' => [
                'required',
                'string',
                'min:1',      // Mínimo 2 caracteres
                'max:20',     // Máximo 20 caracteres
            ],
            'aforo' => [
                'required',
                'integer',
                'min:1',      // Mínimo 1 persona
                'max:500'     // Máximo 500 personas
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Ambiente
            'ambiente.required' => 'El nombre del ambiente es obligatorio',
            'ambiente.min' => 'El ambiente debe tener al menos 5 caracteres',
            'ambiente.max' => 'El ambiente no puede exceder 100 caracteres',

            // Facultad
            'facultad.required' => 'La facultad es obligatoria',
            'facultad.min' => 'La facultad debe tener al menos 3 caracteres',
            'facultad.max' => 'La facultad no puede exceder 100 caracteres',

            // Pabellón
            'pabellon.required' => 'El pabellón es obligatorio',
            'pabellon.min' => 'El pabellón debe tener al menos 3 caracteres',
            'pabellon.max' => 'El pabellón no puede exceder 50 caracteres',

            // Código
            'codigo.required' => 'El código del ambiente es obligatorio',
            'codigo.min' => 'El código debe tener al menos 2 caracteres',
            'codigo.max' => 'El código no puede exceder 20 caracteres',

            // Aforo
            'aforo.required' => 'El aforo es obligatorio',
            'aforo.min' => 'El aforo no puede ser menor a 1 persona',
            'aforo.max' => 'El aforo no puede exceder 500 personas'
        ];
    }

    public static function example(): array
    {
        return [
            'ambiente' => 'Aula de Ciencias Básicas',
            'facultad' => 'Facultad de Ingeniería',
            'pabellon' => 'Pabellón A - Primer Piso',
            'codigo' => 'AUD-101',
            'aforo' => 40
        ];
    }
}
