<?php

namespace App\Http\Data\OperatingPlanSecondTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    IntegerType,
    Numeric,
    Required,
    Size,
    Min,
    Max,
    Regex
};

class Caja extends Data
{
    public function __construct(
        #[Required, StringType, Size(4, 4), Regex('/^\d{4}$/')]
        public readonly string $anio,

        #[Required, IntegerType, Min(1), Max(2)]
        public readonly int $semestre,

        #[Required, Numeric, Min(0), Max(9999999.99)]
        public readonly float $ingreso,

        #[Required, Numeric, Min(0), Max(9999999.99)]
        public readonly float $egreso,

        #[Required, Numeric, Min(-9999999.99), Max(9999999.99)]
        public readonly float $flujo_caja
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

                    // Validar que no sea futuro (opcional, dependiendo de tus necesidades)
                    if ($year > (int) date('Y')) {
                        $fail('El año no puede ser futuro');
                    }
                }
            ],
            'semestre' => [
                'required',
                'integer',
                'min:1',      // Semestre 1
                'max:2'       // Semestre 2
            ],
            'ingreso' => [
                'required',
                'numeric',
                'min:0',          // Mínimo 0
                'max:9999999.99', // Máximo 9,999,999.99
                'regex:/^\d{1,7}(\.\d{1,2})?$/' // Formato decimal válido
            ],
            'egreso' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999.99',
                'regex:/^\d{1,7}(\.\d{1,2})?$/'
            ],
            'flujo_caja' => [
                'required',
                'numeric',
                'min:-9999999.99', // Puede ser negativo
                'max:9999999.99',
                'regex:/^-?\d{1,7}(\.\d{1,2})?$/' // Formato decimal con signo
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
            'semestre.min' => 'El semestre debe ser 1 o 2',
            'semestre.max' => 'El semestre debe ser 1 o 2',

            // Ingreso
            'ingreso.required' => 'El ingreso es obligatorio',
            'ingreso.min' => 'El ingreso no puede ser negativo',
            'ingreso.max' => 'El ingreso no puede exceder 9,999,999.99',
            'ingreso.regex' => 'El ingreso debe tener un formato decimal válido (ej: 1500.50)',

            // Egreso
            'egreso.required' => 'El egreso es obligatorio',
            'egreso.min' => 'El egreso no puede ser negativo',
            'egreso.max' => 'El egreso no puede exceder 9,999,999.99',
            'egreso.regex' => 'El egreso debe tener un formato decimal válido',

            // Flujo de caja
            'flujo_caja.required' => 'El flujo de caja es obligatorio',
            'flujo_caja.min' => 'El flujo de caja no puede ser menor a -9,999,999.99',
            'flujo_caja.max' => 'El flujo de caja no puede exceder 9,999,999.99',
            'flujo_caja.regex' => 'El flujo de caja debe tener un formato decimal válido'
        ];
    }

    public static function example(): array
    {
        return [
            'anio' => '2024',
            'semestre' => 1,
            'ingreso' => 150000.50,
            'egreso' => 120000.75,
            'flujo_caja' => 29999.75
        ];
    }
}
