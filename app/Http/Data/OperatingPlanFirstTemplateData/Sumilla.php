<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Required,
    Size,
    Regex
};

class Sumilla extends Data
{
    public function __construct(
        #[Required, StringType, Size(5, 200)]
        public readonly string $asignatura,

        #[Required, StringType, Size(5, 1000)]
        public readonly string $sumilla
    ) {}

    public static function rules(): array
    {
        return [
            'asignatura' => [
                'required',
                'string',
                'min:5',       // Mínimo 5 caracteres
                'max:200',     // Máximo 200 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ],
            'sumilla' => [
                'required',
                'string',
                'min:5',      // Mínimo 50 caracteres (sumilla sustancial)
                'max:1000',    // Máximo 1000 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Asignatura
            'asignatura.required' => 'El nombre de la asignatura es obligatorio',
            'asignatura.min' => 'El nombre de la asignatura debe tener al menos 5 caracteres',
            'asignatura.max' => 'El nombre de la asignatura no puede exceder 200 caracteres',
            'asignatura.regex' => 'El nombre de la asignatura contiene caracteres no permitidos',

            // Sumilla
            'sumilla.required' => 'La sumilla es obligatoria',
            'sumilla.min' => 'La sumilla debe tener al menos 5 caracteres',
            'sumilla.max' => 'La sumilla no puede exceder 1000 caracteres',
            'sumilla.regex' => 'La sumilla contiene caracteres no permitidos'
        ];
    }

    public static function example(): array
    {
        return [
            'asignatura' => 'Matemáticas Avanzadas',
            'sumilla' => 'Curso que aborda conceptos fundamentales de cálculo diferencial e integral, ecuaciones diferenciales y análisis matemático. Desarrolla habilidades para resolver problemas complejos mediante métodos numéricos y analíticos, aplicables en diversas áreas de la ingeniería y ciencias.'
        ];
    }
}
