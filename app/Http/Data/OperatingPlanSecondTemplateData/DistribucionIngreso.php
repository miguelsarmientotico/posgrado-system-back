<?php

namespace App\Http\Data\OperatingPlanSecondTemplateData;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\Validation\{
    StringType,
    Numeric,
    Required,
    Size,
    Min,
    Max,
    ArrayType
};

class DistribucionIngreso extends Data
{
    public function __construct(
        #[Required, StringType, Size(5, 200)]
        public readonly string $concepto,

        #[Required, Numeric, Min(0), Max(100)]
        public readonly float $porcentaje,

        #[Required, Numeric, Min(0), Max(9999999)]
        public readonly int $cantidad,

        /** @var DIngreso[] */
        #[Required, ArrayType]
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
            'porcentaje' => [
                'required',
                'numeric',
                'min:0',      // Mínimo 0%
                'max:100',    // Máximo 100%
                'regex:/^\d{1,3}(\.\d{1,2})?$/' // Formato decimal válido
            ],
            'cantidad' => [
                'required',
                'numeric',
                'min:0',      // Mínimo 0
                'max:9999999' // Máximo 9,999,999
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

            // Porcentaje
            'porcentaje.required' => 'El porcentaje es obligatorio',
            'porcentaje.min' => 'El porcentaje no puede ser negativo',
            'porcentaje.max' => 'El porcentaje no puede exceder 100%',
            'porcentaje.regex' => 'El porcentaje debe tener un formato decimal válido',

            // Cantidad
            'cantidad.required' => 'La cantidad es obligatoria',
            'cantidad.min' => 'La cantidad no puede ser negativa',
            'cantidad.max' => 'La cantidad no puede exceder 9,999,999',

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
            'porcentaje' => 65.5,
            'cantidad' => 1500000,
            'ingresos' => [
                DIngreso::example(),
                [
                    'anio' => '2023',
                    'semestre' => '2',
                    'monto' => 1450000.75
                ]
            ]
        ];
    }
}
