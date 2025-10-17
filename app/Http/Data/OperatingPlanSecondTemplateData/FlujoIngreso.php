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
    ArrayType,
    Regex
};

class FlujoIngreso extends Data
{
    public function __construct(
        #[Required, StringType, Size(5, 200)]
        public readonly string $concepto,

        #[Required, IntegerType, Min(0), Max(9999)]
        public readonly int $cantidad,

        #[Required, Numeric, Min(0), Max(9999999.99)]
        public readonly float $monto_personal,

        /** @var DIngreso[] */
        #[Required, ArrayType, Min(1), Max(10)]
        public readonly array $ingresos
    ) {}

    public static function rules(): array
    {
        return [
            'concepto' => [
                'required',
                'string',
                'min:5',      // Mínimo 5 caracteres
                'max:200',    // Máximo 200 caracteres
                'regex:/^[\p{L}\p{N}\p{P}\p{S}\s]+$/u' // Texto válido con caracteres unicode
            ],
            'cantidad' => [
                'required',
                'integer',
                'min:0',      // Mínimo 0
                'max:9999'    // Máximo 9,999
            ],
            'monto_personal' => [
                'required',
                'numeric',
                'min:0',          // Mínimo 0
                'max:9999999.99', // Máximo 9,999,999.99
                'regex:/^\d{1,7}(\.\d{1,2})?$/' // Formato decimal válido
            ],
            'ingresos' => [
                'required',
                'array',
                'min:1',      // Mínimo 1 ingreso
                'max:10'      // Máximo 10 ingresos
            ],
            'ingresos.*.anio' => [
                'required',
                'string',
                'size:4',
                'regex:/^\d{4}$/',
                function ($attribute, $value, $fail) {
                    $year = (int) $value;
                    if ($year < 2000 || $year > 2100) {
                        $fail('El año debe estar entre 2000 y 2100');
                    }
                }
            ],
            'ingresos.*.semestre' => [
                'required',
                'string',
                'in:1,2'
            ],
            'ingresos.*.monto' => [
                'required',
                'numeric',
                'min:0',
                'max:9999999.99',
                'regex:/^\d{1,7}(\.\d{1,2})?$/'
            ]
        ];
    }

    public static function messages(): array
    {
        return [
            // Concepto
            'concepto.required' => 'El concepto es obligatorio',
            'concepto.min' => 'El concepto debe tener al menos 5 caracteres',
            'concepto.max' => 'El concepto no puede exceder 200 caracteres',
            'concepto.regex' => 'El concepto contiene caracteres no permitidos',

            // Cantidad
            'cantidad.required' => 'La cantidad es obligatoria',
            'cantidad.min' => 'La cantidad no puede ser negativa',
            'cantidad.max' => 'La cantidad no puede exceder 9,999',

            // Monto personal
            'monto_personal.required' => 'El monto por personal es obligatorio',
            'monto_personal.min' => 'El monto por personal no puede ser negativo',
            'monto_personal.max' => 'El monto por personal no puede exceder 9,999,999.99',
            'monto_personal.regex' => 'El monto por personal debe tener un formato decimal válido',

            // Ingresos
            'ingresos.required' => 'Los ingresos son obligatorios',
            'ingresos.min' => 'Debe haber al menos 1 ingreso',
            'ingresos.max' => 'No puede haber más de 10 ingresos',

            // Mensajes para los ingresos anidados
            'ingresos.*.anio.required' => 'El año del ingreso es obligatorio',
            'ingresos.*.semestre.required' => 'El semestre del ingreso es obligatorio',
            'ingresos.*.monto.required' => 'El monto del ingreso es obligatorio'
        ];
    }

    public static function example(): array
    {
        return [
            'concepto' => 'Matrículas de pregrado',
            'cantidad' => 1500,
            'monto_personal' => 1000.00,
            'ingresos' => [
                [
                    'anio' => '2024',
                    'semestre' => '1',
                    'monto' => 750000.00
                ],
                [
                    'anio' => '2024',
                    'semestre' => '2',
                    'monto' => 750000.00
                ]
            ]
        ];
    }
}
