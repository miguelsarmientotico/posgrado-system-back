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

class Requerimiento extends Data
{
    public function __construct(
        #[Required, StringType, Size(5, 200)]
        public readonly string $concepto,

        #[Required, IntegerType, Min(0), Max(9999)]
        public readonly int $cantidad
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
            'cantidad.max' => 'La cantidad no puede exceder 9,999'
        ];
    }

    public static function example(): array
    {
        return [
            'concepto' => 'Computadoras para laboratorio de informática',
            'cantidad' => 25
        ];
    }
}
