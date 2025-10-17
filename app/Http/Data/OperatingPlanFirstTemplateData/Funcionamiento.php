<?php

namespace App\Http\Data\OperatingPlanFirstTemplateData;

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

class Funcionamiento extends Data
{
    public function __construct(
        #[Required, StringType, Size(4, 4), Regex('/^\d{4}$/')]
        public readonly string $anio,

        #[Required, IntegerType, Min(0), Max(10000)]
        public readonly int $ingresantes,

        #[Required, IntegerType, Min(0), Max(50000)]
        public readonly int $matriculados,

        #[Required, IntegerType, Min(0), Max(10000)]
        public readonly int $egresados,

        #[Required, IntegerType, Min(0), Max(10000)]
        public readonly int $graduados
    ) {}

    public static function rules(): array
    {
        return [
            'anio' => [
                'required',
                'string',
                'size:4',     // Exactamente 4 caracteres
                'regex:/^\d{4}$/', // Solo 4 dígitos
                function ($attribute, $value, $fail) {
                    // Validar que sea un año válido (1900-2100)
                    $year = (int) $value;
                    if ($year < 1900 || $year > 2100) {
                        $fail('El año debe estar entre 1900 y 2100');
                    }

                    // Validar que no sea futuro (opcional, dependiendo de tus necesidades)
                    if ($year > (int) date('Y')) {
                        $fail('El año no puede ser futuro');
                    }
                }
            ],
            'ingresantes' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0
                'max:10000'   // Máximo 10,000 ingresantes
            ],
            'matriculados' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0
                'max:50000'   // Máximo 50,000 matriculados
            ],
            'egresados' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0
                'max:10000'   // Máximo 10,000 egresados
            ],
            'graduados' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0
                'max:10000'   // Máximo 10,000 graduados
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Año
            'anio.required' => 'El año es obligatorio',
            'anio.size' => 'El año debe tener exactamente 4 dígitos',
            'anio.regex' => 'El año debe contener solo números',
            'anio.0' => 'El año debe estar entre 1900 y 2100',
            'anio.1' => 'El año no puede ser futuro',

            // Ingresantes
            'ingresantes.required' => 'El número de ingresantes es obligatorio',
            'ingresantes.min' => 'El número de ingresantes no puede ser negativo',
            'ingresantes.max' => 'El número de ingresantes no puede exceder 10,000',

            // Matriculados
            'matriculados.required' => 'El número de matriculados es obligatorio',
            'matriculados.min' => 'El número de matriculados no puede ser negativo',
            'matriculados.max' => 'El número de matriculados no puede exceder 50,000',

            // Egresados
            'egresados.required' => 'El número de egresados es obligatorio',
            'egresados.min' => 'El número de egresados no puede ser negativo',
            'egresados.max' => 'El número de egresados no puede exceder 10,000',

            // Graduados
            'graduados.required' => 'El número de graduados es obligatorio',
            'graduados.min' => 'El número de graduados no puede ser negativo',
            'graduados.max' => 'El número de graduados no puede exceder 10,000'
        ];
    }

    public static function example(): array
    {
        return [
            'anio' => '2024',
            'ingresantes' => 1500,
            'matriculados' => 8000,
            'egresados' => 1200,
            'graduados' => 1100
        ];
    }
}
