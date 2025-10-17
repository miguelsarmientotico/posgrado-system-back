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

class RatioSemestre extends Data
{
    public function __construct(
        #[Required, StringType, Size(4, 4), Regex('/^\d{4}$/')]
        public readonly string $anio,

        #[Required, StringType, In(['1', '2'])]
        public readonly string $semestre,

        #[Required, IntegerType, Min(0), Max(50000)]
        public readonly int $numero_estudiantes,

        #[Required, IntegerType, Min(0), Max(5000)]
        public readonly int $numero_docentes,

        #[Required, Numeric, Min(0), Max(100)]
        public readonly float $ratio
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
            'semestre' => [
                'required',
                'string',
                'in:1,2' // Solo semestre 1 o 2
            ],
            'numero_estudiantes' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0 estudiantes
                'max:50000'   // Máximo 50,000 estudiantes
            ],
            'numero_docentes' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0 docentes
                'max:5000'    // Máximo 5,000 docentes
            ],
            'ratio' => [
                'required',
                'numeric',
                'min:0',      // Mínimo ratio 0
                'max:100',    // Máximo ratio 100 (100:1)
                'regex:/^\d{1,2}(\.\d{1,2})?$/' // Formato decimal válido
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

            // Semestre
            'semestre.required' => 'El semestre es obligatorio',
            'semestre.in' => 'El semestre debe ser 1 o 2',

            // Número de estudiantes
            'numero_estudiantes.required' => 'El número de estudiantes es obligatorio',
            'numero_estudiantes.min' => 'El número de estudiantes no puede ser negativo',
            'numero_estudiantes.max' => 'El número de estudiantes no puede exceder 50,000',

            // Número de docentes
            'numero_docentes.required' => 'El número de docentes es obligatorio',
            'numero_docentes.min' => 'El número de docentes no puede ser negativo',
            'numero_docentes.max' => 'El número de docentes no puede exceder 5,000',

            // Ratio
            'ratio.required' => 'El ratio es obligatorio',
            'ratio.min' => 'El ratio no puede ser negativo',
            'ratio.max' => 'El ratio no puede exceder 100',
            'ratio.regex' => 'El ratio debe tener un formato decimal válido'
        ];
    }

    public static function example(): array
    {
        return [
            'anio' => '2024',
            'semestre' => '1',
            'numero_estudiantes' => 1500,
            'numero_docentes' => 75,
            'ratio' => 20.0
        ];
    }
}
