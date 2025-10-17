<?php

namespace App\Http\Data\OperatingPlanSecondTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Numeric,
    IntegerType,
    Required,
    Size,
    Min,
    Max,
    Regex,
    In
};

class EstudianteSemestre extends Data
{
    public function __construct(
        #[Required, StringType, Size(4, 4), Regex('/^\d{4}$/')]
        public readonly string $anio,

        #[Required, Numeric, Min(0), Max(100)]
        public readonly float $porcentaje,

        #[Required, StringType, In(['1', '2'])]
        public readonly string $semestre,

        #[Required, IntegerType, Min(0), Max(50000)]
        public readonly int $estudiantes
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
                    // Validar que sea un año válido (2000-2100)
                    $year = (int) $value;
                    if ($year < 2000 || $year > 2100) {
                        $fail('El año debe estar entre 2000 y 2100');
                    }

                    // Validar que no sea futuro (opcional)
                    if ($year > (int) date('Y')) {
                        $fail('El año no puede ser futuro');
                    }
                }
            ],
            'porcentaje' => [
                'required',
                'numeric',
                'min:0',      // Mínimo 0%
                'max:100',    // Máximo 100%
                'regex:/^\d{1,3}(\.\d{1,2})?$/' // Formato decimal válido
            ],
            'semestre' => [
                'required',
                'string',
                'in:1,2' // Solo semestre 1 o 2
            ],
            'estudiantes' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0 estudiantes
                'max:50000'   // Máximo 50,000 estudiantes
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
            'anio.0' => 'El año debe estar entre 2000 y 2100',
            'anio.1' => 'El año no puede ser futuro',

            // Porcentaje
            'porcentaje.required' => 'El porcentaje es obligatorio',
            'porcentaje.min' => 'El porcentaje no puede ser negativo',
            'porcentaje.max' => 'El porcentaje no puede exceder 100%',
            'porcentaje.regex' => 'El porcentaje debe tener un formato decimal válido',

            // Semestre
            'semestre.required' => 'El semestre es obligatorio',
            'semestre.in' => 'El semestre debe ser 1 o 2',

            // Estudiantes
            'estudiantes.required' => 'El número de estudiantes es obligatorio',
            'estudiantes.min' => 'El número de estudiantes no puede ser negativo',
            'estudiantes.max' => 'El número de estudiantes no puede exceder 50,000'
        ];
    }

    public static function example(): array
    {
        return [
            'anio' => '2024',
            'porcentaje' => 75.5,
            'semestre' => '1',
            'estudiantes' => 1500
        ];
    }
}
