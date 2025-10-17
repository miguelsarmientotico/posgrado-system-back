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
    Regex,
    In
};

class Necesidad extends Data
{
    public function __construct(
        #[Required, StringType, Size(4, 4), Regex('/^\d{4}$/')]
        public readonly string $anio,

        #[Required, StringType, In(['1', '2'])]
        public readonly string $semestre,

        #[Required, IntegerType, Min(0), Max(9999)]
        public readonly int $cantidad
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
            'cantidad' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0
                'max:9999'    // Máximo 9,999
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

            // Cantidad
            'cantidad.required' => 'La cantidad es obligatoria',
            'cantidad.min' => 'La cantidad no puede ser negativa',
            'cantidad.max' => 'La cantidad no puede exceder 9,999'
        ];
    }

    public static function example(): array
    {
        return [
            'anio' => '2024',
            'semestre' => '1',
            'cantidad' => 150
        ];
    }
}
